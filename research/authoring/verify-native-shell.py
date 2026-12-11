#!/usr/bin/env python3
"""Focused native shared-shell acceptance in a disposable WordPress instance.

This script is prepared for a later integration run. It launches the official
Playground CLI and makes HTTP requests from the same process namespace. It never
opens a browser or writes to the Site checkout. All mutations target the fresh
CLI instance and are restored before anonymous frontend artifacts are exported.
"""
from argparse import ArgumentParser
from contextlib import contextmanager
from html import unescape
from html.parser import HTMLParser
from pathlib import Path
from tempfile import TemporaryDirectory
from zipfile import ZipFile
import hashlib
import http.cookiejar
import json
import queue
import re
import subprocess
import threading
import time
import urllib.error
import urllib.parse
import urllib.request


RESEARCH = Path("/workspace/scratch/5eee400842cb/research")
DEFAULT_BUNDLE = Path("/workspace/sites/polish-abroad-concept/dist/demo/wordpress-playground.zip")
CLI = RESEARCH / "playground-test-runtime/node_modules/.bin/wp-playground-cli"
THEME = "polish-abroad-demo"


class Response:
    def __init__(self, response):
        self.status_code = response.code
        self.url = response.url
        self.headers = response.headers
        self.data = response.read()
        self.text = self.data.decode("utf-8", "replace")

    def json(self):
        try:
            return json.loads(self.text)
        except json.JSONDecodeError as error:
            raise RuntimeError(
                f"HTTP {self.status_code} was not JSON at {self.url}: {self.text[:240]}"
            ) from error


class HttpSession:
    def __init__(self):
        self.cookies = http.cookiejar.CookieJar()
        self.opener = urllib.request.build_opener(
            urllib.request.ProxyHandler({}),
            urllib.request.HTTPCookieProcessor(self.cookies),
        )

    def request(self, method, url, *, params=None, headers=None, data=None, payload=None):
        if params:
            url += ("&" if "?" in url else "?") + urllib.parse.urlencode(params)
        request_headers = dict(headers or {})
        body = None
        if data is not None:
            body = urllib.parse.urlencode(data).encode()
            request_headers["Content-Type"] = "application/x-www-form-urlencoded"
        if payload is not None:
            body = json.dumps(payload, ensure_ascii=False).encode()
            request_headers["Content-Type"] = "application/json"
        request = urllib.request.Request(url, data=body, headers=request_headers, method=method)
        try:
            with self.opener.open(request, timeout=45) as response:
                return Response(response)
        except urllib.error.HTTPError as response:
            return Response(response)

    def get(self, url, **kwargs):
        return self.request("GET", url, **kwargs)

    def post(self, url, **kwargs):
        return self.request("POST", url, **kwargs)


class Node:
    def __init__(self, tag, attributes=(), parent=None):
        self.tag = tag
        self.attrs = dict(attributes)
        self.parent = parent
        self.children = []

    def walk(self):
        yield self
        for child in self.children:
            if isinstance(child, Node):
                yield from child.walk()

    def has_class(self, name):
        return name in self.attrs.get("class", "").split()

    def text(self):
        if self.tag in {"script", "style"}:
            return ""
        return " ".join(
            child.text() if isinstance(child, Node) else " ".join(child.split())
            for child in self.children
        ).strip()


class Document(HTMLParser):
    VOID = {"area", "base", "br", "col", "embed", "hr", "img", "input",
            "link", "meta", "param", "source", "track", "wbr"}

    def __init__(self, markup):
        super().__init__(convert_charrefs=True)
        self.root = Node("document")
        self.stack = [self.root]
        self.feed(markup)

    def handle_starttag(self, tag, attrs):
        node = Node(tag, attrs, self.stack[-1])
        self.stack[-1].children.append(node)
        if tag not in self.VOID:
            self.stack.append(node)

    def handle_startendtag(self, tag, attrs):
        self.handle_starttag(tag, attrs)
        if tag not in self.VOID:
            self.handle_endtag(tag)

    def handle_endtag(self, tag):
        for position in range(len(self.stack) - 1, 0, -1):
            if self.stack[position].tag == tag:
                self.stack = self.stack[:position]
                break

    def handle_data(self, value):
        self.stack[-1].children.append(value)


def header_node(markup):
    headers = [node for node in Document(markup).root.walk()
               if node.tag == "header" and node.has_class("site-header")]
    if len(headers) != 1:
        raise AssertionError(f"Expected one outer header.site-header; found {len(headers)}")
    return headers[0]


def footer_node(markup):
    footers = [node for node in Document(markup).root.walk() if node.tag == "footer"]
    preferred = [node for node in footers if node.has_class("site-footer")]
    candidates = preferred or footers
    if len(candidates) != 1:
        raise AssertionError(f"Expected one frontend footer; found {len(candidates)}")
    return candidates[0]


def menu_node(header):
    menus = [node for node in header.walk()
             if node.tag == "nav" and "data-elco-menu" in node.attrs]
    if len(menus) != 1:
        raise AssertionError(f"Expected one retained navigation tree; found {len(menus)}")
    return menus[0]


def logo_source(header):
    for node in header.walk():
        if node.tag != "img":
            continue
        ancestor = node.parent
        inside_logo = node.has_class("custom-logo")
        while ancestor is not None and not inside_logo:
            inside_logo = ancestor.has_class("wp-block-site-logo")
            ancestor = ancestor.parent
        if inside_logo and node.attrs.get("src"):
            return unescape(node.attrs["src"])
    raise AssertionError("No image rendered by the native Site Logo block")


def hrefs(node):
    return [unescape(item.attrs["href"]) for item in node.walk()
            if item.tag == "a" and item.attrs.get("href")]


def page_url(value, base, *, include_fragment=False):
    parsed = urllib.parse.urlsplit(urllib.parse.urljoin(base + "/", unescape(value)))
    return (
        parsed.scheme, parsed.netloc, parsed.path.rstrip("/") or "/", parsed.query,
        parsed.fragment if include_fragment else "",
    )


MEGA_BLOCK = re.compile(
    r"(<!--\s+wp:elcomware/mega-navigation\b)(.*?)(\s*/-->)", re.DOTALL
)


def mega_attributes(content):
    matches = list(MEGA_BLOCK.finditer(content))
    if len(matches) != 1:
        raise AssertionError(f"Expected one editable Mega Navigation block; found {len(matches)}")
    return matches[0], json.loads(matches[0].group(2).strip() or "{}")


def menu_entries(entries):
    for item in entries:
        yield item
        yield from menu_entries(item.get("links", []))


def capture_frontend_stylesheets(pages, manifest, session, base, cache_directory):
    """Cache same-origin frontend CSS while the disposable runtime is alive."""
    asset_map = dict(manifest.get("asset_map", manifest.get("assets", {})))
    origin = urllib.parse.urlsplit(base)
    native_asset_base = manifest["native_asset_base"]
    static_asset_base = manifest.get("static_asset_base", "/assets/")
    captured, skipped, links = [], [], {}
    cache_directory.mkdir(parents=True, exist_ok=True)

    def without_version(url):
        parsed = urllib.parse.urlsplit(url)
        query = urllib.parse.urlencode(
            [(key, value) for key, value in urllib.parse.parse_qsl(parsed.query, keep_blank_values=True)
             if key != "ver"]
        )
        return urllib.parse.urlunsplit((parsed.scheme, parsed.netloc, parsed.path, query, ""))

    known = {without_version(url): target for url, target in asset_map.items()}
    for page in pages:
        for node in Document(page["html"]).root.walk():
            if node.tag != "link" or "stylesheet" not in node.attrs.get("rel", "").lower().split():
                continue
            href = node.attrs.get("href")
            if href:
                url = urllib.parse.urljoin(page["native_url"], unescape(href))
                links.setdefault(url, page["native_url"])
    for url in sorted(links):
        parsed = urllib.parse.urlsplit(url)
        canonical = without_version(url)
        if (parsed.scheme, parsed.hostname, parsed.port) != (origin.scheme, origin.hostname, origin.port):
            skipped.append({"native_url": url, "reason": "external origin; not fetched"})
            continue
        path = urllib.parse.unquote(parsed.path).lower()
        if ("/wp-admin/" in path or re.search(r"(?:^|[/_-])(?:block-)?editor(?:[/_.-]|$)", path)
                or not path.endswith(".css")):
            skipped.append({"native_url": url, "reason": "not a frontend CSS file; not fetched"})
            continue
        target = asset_map.get(url) or known.get(canonical)
        # Theme assets already have a prefix mapping and exist in the static checkout.
        if not target and canonical.startswith(native_asset_base):
            target = static_asset_base + canonical[len(native_asset_base):]
        if target:
            asset_map[url] = target
            known[canonical] = target
            continue
        response = session.get(url)
        if response.status_code != 200:
            raise RuntimeError(f"Frontend stylesheet export failed: HTTP {response.status_code} at {url}")
        content_type = response.headers.get("Content-Type", "")
        if not content_type.lower().startswith("text/css"):
            raise RuntimeError(f"Frontend stylesheet returned {content_type!r}, not CSS: {url}")
        digest = hashlib.sha256(response.data).hexdigest()
        stem = "-".join(Path(parsed.path).parts[-3:])
        stem = re.sub(r"\.css$", "", stem, flags=re.IGNORECASE)
        stem = re.sub(r"[^a-zA-Z0-9]+", "-", stem).strip("-").lower()[-70:] or "stylesheet"
        filename = f"native-{stem}-{digest[:12]}.css"
        local_path = cache_directory / filename
        local_path.write_bytes(response.data)
        target = "/assets/" + filename
        asset_map[url] = target
        asset_map[canonical] = target
        known[canonical] = target
        captured.append({
            "native_url": url,
            "canonical_native_url": canonical,
            "static_url": target,
            "local_path": str(local_path),
            "bytes": len(response.data),
            "sha256": digest,
            "content_type": content_type,
        })
    return asset_map, captured, skipped, len(links)


def make_fixture(source_bundle, destination):
    """Append a metadata writer only; all installed ZIP resource bytes stay exact."""
    php = """<?php
require_once '/wordpress/wp-load.php';
if (!defined('PA_DEMO_SANDBOX') || PA_DEMO_SANDBOX !== true) {
    throw new RuntimeException('Disposable demo marker required for export fixture.');
}
if (!function_exists('pa_demo_export_manifest')) {
    throw new RuntimeException('The native shell export manifest function is missing.');
}
$manifest = pa_demo_export_manifest();
$json = wp_json_encode($manifest, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE);
if (!is_string($json) || file_put_contents('/wordpress/pa-shell-export-manifest.json', $json) === false) {
    throw new RuntimeException('Could not write disposable native shell metadata fixture.');
}
"""
    package_hashes = {}
    with ZipFile(source_bundle) as source, ZipFile(destination, "w") as target:
        blueprint = json.loads(source.read("blueprint.json"))
        blueprint["steps"].append({"step": "runPHP", "code": php})
        for member in source.infolist():
            original = source.read(member.filename)
            output = (
                (json.dumps(blueprint, ensure_ascii=False, indent=2) + "\n").encode()
                if member.filename == "blueprint.json" else original
            )
            target.writestr(member, output)
            if member.filename.endswith(".zip"):
                package_hashes[member.filename] = hashlib.sha256(original).hexdigest()
    with ZipFile(destination) as fixture:
        for name, digest in package_hashes.items():
            if hashlib.sha256(fixture.read(name)).hexdigest() != digest:
                raise AssertionError("A package changed while constructing the metadata fixture: " + name)
    return package_hashes


def run(args):
    bundle = args.bundle.resolve()
    base = f"http://127.0.0.1:{args.port}"
    original_digest = hashlib.sha256(bundle.read_bytes()).hexdigest()
    proof = {
        "scope": "Focused native shell ownership, navigation, logo, language and unchanged role boundaries.",
        "bundle": str(bundle),
        "bundle_sha256": original_digest,
        "wordpress_requested": "7.2",
        "php_requested": "8.3",
        "checks": [],
        "restorations": [],
        "routes": [],
    }
    process = None
    admin = None
    auth_headers = None
    outstanding = []
    failure = None
    fixture_directory = TemporaryDirectory(prefix="pa-native-shell-", dir=RESEARCH)

    def check(condition, name, detail=None):
        item = {"check": name, "passed": bool(condition)}
        if detail is not None:
            item["detail"] = detail
        proof["checks"].append(item)
        if not condition:
            raise AssertionError(name + (": " + str(detail) if detail is not None else ""))

    def stage(message):
        print("Native shell QA: " + message, flush=True)

    def self_url(item):
        links = item.get("_links", {}).get("self", [])
        if not links or not links[0].get("href"):
            raise AssertionError("Native REST object supplied no self endpoint")
        result = links[0]["href"]
        parsed = urllib.parse.urlsplit(result)
        if parsed.hostname not in {"127.0.0.1", "localhost"} or parsed.port != args.port:
            raise AssertionError("REST self endpoint does not belong to this disposable instance")
        return result

    def restore(change):
        response = admin.post(change["url"], headers=auth_headers, payload=change["restore"])
        record = {"change": change["label"], "status": response.status_code}
        proof["restorations"].append(record)
        if response.status_code == 200:
            outstanding.remove(change)
        else:
            raise AssertionError("Restoration failed for " + change["label"] + ": " + str(response.status_code))

    @contextmanager
    def altered(url, patch, original, label):
        change = {"url": url, "restore": original, "label": label}
        outstanding.append(change)
        response = admin.post(url, headers=auth_headers, payload=patch)
        check(response.status_code == 200, "Native save: " + label, response.status_code)
        try:
            yield response
        finally:
            restore(change)

    def frontend(url):
        response = anonymous.get(url)
        check(response.status_code == 200, "Frontend request after saved change", urllib.parse.urlsplit(url).path)
        return response.text

    def nonce_for(session, user_login, post_id):
        candidates = []
        for endpoint in ["/wp-admin/site-editor.php", f"/wp-admin/post.php?post={post_id}&action=edit"]:
            response = session.get(base + endpoint)
            if response.status_code != 200:
                continue
            for pattern in [
                r'createNonceMiddleware\(\s*["\x27]([a-z0-9]+)["\x27]\s*\)',
                r'wpApiSettings\s*=\s*\{[^;]*?"nonce"\s*:\s*"([a-z0-9]+)"',
            ]:
                candidates.extend(re.findall(pattern, response.text))
        for candidate in dict.fromkeys(candidates):
            response = session.get(
                base + "/wp-json/wp/v2/users/me",
                params={"context": "edit"}, headers={"X-WP-Nonce": candidate},
            )
            if response.status_code == 200:
                check(True, "Native cookie and REST nonce verified for " + user_login)
                return {"X-WP-Nonce": candidate}
        raise AssertionError("No working native REST nonce for " + user_login)

    def login(user_login, password):
        session = HttpSession()
        screen = session.get(base + "/wp-login.php")
        check(screen.status_code == 200, "Native login screen for " + user_login)
        response = session.post(
            base + "/wp-login.php",
            data={"log": user_login, "pwd": password, "wp-submit": "Log In",
                  "redirect_to": base + "/wp-admin/", "testcookie": "1"},
        )
        check("/wp-admin/" in response.url and 'id="login_error"' not in response.text,
              "Native password login for " + user_login)
        return session

    try:
        stage("starting the disposable exact-package fixture")
        fixture = Path(fixture_directory.name) / "shell-fixture.zip"
        proof["installed_package_sha256"] = make_fixture(bundle, fixture)
        proof["fixture_bundle_sha256"] = hashlib.sha256(fixture.read_bytes()).hexdigest()
        proof["fixture_boundary"] = (
            "Only a final runPHP step writes read-only export metadata into the disposable instance. "
            "Installed package resource bytes are identical to the original bundle."
        )
        messages = queue.Queue()
        startup_tail = []
        process = subprocess.Popen(
            [str(CLI), "server", "--blueprint", str(fixture), "--php", "8.3", "--wp", "7.2",
             "--port", str(args.port), "--workers", "6", "--verbosity", "normal"],
            stdout=subprocess.PIPE, stderr=subprocess.STDOUT, text=True, bufsize=1,
        )

        def read_output():
            for line in process.stdout:
                messages.put(line)

        threading.Thread(target=read_output, daemon=True).start()
        ready = False
        deadline = time.monotonic() + args.startup_timeout
        while time.monotonic() < deadline:
            try:
                line = messages.get(timeout=5)
            except queue.Empty:
                if process.poll() is not None:
                    raise RuntimeError("Playground exited before readiness: " + "".join(startup_tail))
                continue
            startup_tail = (startup_tail + [line])[-12:]
            if "Ready!" in line:
                ready = True
                print("Native WordPress ready; verifying saved template parts and navigation.", flush=True)
                break
            if "Fatal error" in line or line.startswith("Error:"):
                raise RuntimeError(line.strip())
        if not ready:
            raise TimeoutError("WordPress startup did not finish: " + "".join(startup_tail))

        anonymous = HttpSession()
        response = anonymous.get(base + "/pa-shell-export-manifest.json")
        check(response.status_code == 200, "Read-only native export manifest available", response.status_code)
        manifest = response.json()
        rows = manifest.get("pages", [])
        check(len(rows) == 24, "Export manifest identifies the 24 reviewed content records", len(rows))
        for row in rows:
            if not all(isinstance(row.get(field), str) for field in ("key", "lang", "source_path", "native_url")):
                raise AssertionError("Each manifest page requires key, lang, source_path and native_url strings")
        by_record = {(row["key"], row["lang"]): row for row in rows}
        home_en = by_record[("home", "en")]["native_url"]
        home_pl = by_record[("home", "pl")]["native_url"]
        school_en = by_record[("school", "en")]["native_url"]

        stage("checking the four bilingual Home/School routes")
        for key, language in [("home", "en"), ("home", "pl"), ("school", "en"), ("school", "pl")]:
            url = by_record[(key, language)]["native_url"]
            response = anonymous.get(url)
            check(response.status_code == 200, f"Public {language} {key} route", response.status_code)
            root = Document(response.text).root
            html_node = next(node for node in root.walk() if node.tag == "html")
            expected_locale = "pl-PL" if language == "pl" else "en-GB"
            check(html_node.attrs.get("lang", "").lower() == expected_locale.lower(),
                  f"Correct HTML language on {language} {key}", html_node.attrs.get("lang"))
            header = header_node(response.text)
            menu_node(header)
            check(True, f"One shared retained navigation tree on {language} {key}")
            logo_source(header)
            check(True, f"Native Site Logo image on {language} {key}")
            peer_language = "pl" if language == "en" else "en"
            peer_url = by_record[(key, peer_language)]["native_url"]
            switches = [
                node for node in header.walk()
                if node.tag == "a" and node.attrs.get("hreflang", "").lower().startswith(peer_language)
                and page_url(node.attrs.get("href", ""), base) == page_url(peer_url, base)
            ]
            check(len(switches) == 1, f"One exact language counterpart on {language} {key}", peer_url)
            proof["routes"].append({"key": key, "lang": language, "url": url, "status": response.status_code})

        stage("checking named accounts and existing role boundaries")
        admin = login("pa_admin", "Demo-PA-Admin-2026!")
        editor = login("pa_editor", "Demo-PA-Editor-2026!")
        public_pages_response = anonymous.get(base + "/wp-json/wp/v2/pages", params={"per_page": 100})
        check(public_pages_response.status_code == 200, "Public native page inventory")
        public_pages = public_pages_response.json()
        school = next(
            record for record in public_pages
            if page_url(record["link"], base) == page_url(school_en, base)
        )
        auth_headers = nonce_for(admin, "pa_admin", school["id"])
        editor_headers = nonce_for(editor, "pa_editor", school["id"])
        check(admin.get(base + "/wp-admin/options-general.php").status_code == 200,
              "Administrator retains settings access")
        for path in ["/wp-admin/options-general.php", "/wp-admin/plugins.php", "/wp-admin/user-new.php"]:
            status = editor.get(base + path).status_code
            check(status == 403, "Editor remains denied " + path, status)
        for path in ["/wp-admin/edit.php?post_type=page", "/wp-admin/edit.php?post_type=pa_event"]:
            status = editor.get(base + path).status_code
            check(status == 200, "Editor retains content access " + path, status)
        for language in ("en", "pl"):
            home_url = by_record[("home", language)]["native_url"]
            home_record = next(record for record in public_pages
                               if page_url(record["link"], base) == page_url(home_url, base))
            home_response = admin.get(self_url(home_record), params={"context": "edit"}, headers=auth_headers)
            check(home_response.status_code == 200, "Read stored " + language + " Home block content")
            home_raw = home_response.json()["content"]["raw"]
            icons = list(re.finditer(
                r'<span\b[^>]*\bclass=["\x27][^"\x27]*\bcard-icon\b[^"\x27]*["\x27][^>]*>.*?</span>',
                home_raw, re.DOTALL,
            ))
            html_blocks = list(re.finditer(
                r'<!--\s+wp:html(?:\s+\{.*?\})?\s+-->.*?<!--\s+/wp:html\s+-->',
                home_raw, re.DOTALL,
            ))
            wrapped = [any(block.start() <= icon.start() and icon.end() <= block.end()
                           for block in html_blocks) for icon in icons]
            check(len(icons) == 3 and all(wrapped),
                  "Stored " + language + " Home icons have explicit native HTML child blocks",
                  {"icons": len(icons), "wrapped": sum(wrapped)})
        stage("reading native parts and proving Editor write denial")
        parts_response = admin.get(
            base + "/wp-json/wp/v2/template-parts",
            params={"context": "edit", "theme": THEME, "per_page": 100}, headers=auth_headers,
        )
        check(parts_response.status_code == 200, "Administrator can read native editable template parts")
        parts = {
            item["slug"]: item for item in parts_response.json()
            if item.get("theme") == THEME or str(item.get("id", "")).startswith(THEME + "//")
        }
        required_parts = {"review-band-en", "review-band-pl", "header-en", "header-pl", "footer-en", "footer-pl"}
        check(required_parts <= parts.keys(), "Both languages have native review-band, header and footer parts",
              sorted(parts))
        header_part = parts["header-en"]
        header_url = self_url(header_part)
        original_header = header_part["content"]["raw"]
        # Core intentionally permits edit_posts users to READ templates since 6.6.
        # A save uses edit_theme_options instead; probe that authorization boundary
        # with unchanged content, through the actual native REST self endpoint.
        # Sources: developer.wordpress.org/reference/classes/wp_rest_templates_controller/
        # get_items_permissions_check/ and update_item_permissions_check/.
        denied = editor.post(header_url, headers=editor_headers, payload={"content": original_header})
        denial = {"status": denied.status_code, "method": "POST", "unchanged_content": True}
        try:
            denial["code"] = denied.json().get("code")
        except (ValueError, AttributeError):
            denial["response_preview"] = denied.text[:160]
        if 200 <= denied.status_code < 300:
            outstanding.append({"url": header_url, "restore": {"content": original_header},
                                "label": "unexpected Editor template-part write"})
            identity = editor.get(base + "/wp-json/wp/v2/users/me", params={"context": "edit"},
                                  headers=editor_headers)
            if identity.status_code == 200:
                identity_data = identity.json()
                capabilities = identity_data.get("capabilities", {})
                denial["diagnostic_roles"] = identity_data.get("roles", [])
                denial["diagnostic_capabilities"] = {
                    name: capabilities.get(name, False)
                    for name in ("edit_posts", "edit_pages", "edit_theme_options", "manage_options")
                }
        proof["editor_template_write"] = denial
        check(denied.status_code == 403 and denial.get("code") == "rest_cannot_manage_templates",
              "Editor cannot write shared template parts", denial)
        match, attributes = mega_attributes(original_header)
        check(len(attributes.get("menu", [])) == 4, "Native header owns the four-item editable menu")
        school_bindings = [
            item for item in menu_entries(attributes["menu"])
            if str(item.get("postId", "")) == str(school["id"])
        ]
        check(len(school_bindings) >= 2, "School menu destinations retain native page IDs")
        check(any(item.get("paAnchor") == "parents" for item in school_bindings),
              "Parent-information anchor retains the original saved school page ID")
        baseline_nav = menu_node(header_node(frontend(home_en)))
        check(any(page_url(href, base, include_fragment=True) ==
                  page_url(school_en + "#parents", base, include_fragment=True)
                  for href in hrefs(baseline_nav)),
              "Native family-information link resolves the school URL and parents fragment")

        stage("checking saved header/footer changes and restoration")
        marker = "Community — native shell verification"
        edited_attributes = json.loads(json.dumps(attributes))
        edited_attributes["menu"][0]["label"] = marker
        changed_header = (
            original_header[:match.start()]
            + match.group(1) + " " + json.dumps(edited_attributes, ensure_ascii=False, separators=(",", ":"))
            + match.group(3) + original_header[match.end():]
        )
        with altered(header_url, {"content": changed_header}, {"content": original_header}, "English header menu label"):
            reread = admin.get(header_url, params={"context": "edit"}, headers=auth_headers)
            check(reread.status_code == 200 and marker in reread.json()["content"]["raw"],
                  "Header edit persists in native template-part storage")
            check(marker in menu_node(header_node(frontend(home_en))).text(),
                  "Saved header menu edit appears on an anonymous frontend request")
            check(marker not in menu_node(header_node(frontend(home_pl))).text(),
                  "English header edit does not replace the Polish header")
        check(marker not in menu_node(header_node(frontend(home_en))).text(), "Header edit restored")

        footer_part = parts["footer-en"]
        footer_url = self_url(footer_part)
        original_footer = footer_part["content"]["raw"]
        footer_marker = "Native footer copy verified in the Site Editor data."
        changed_footer = original_footer + "\n<!-- wp:paragraph --><p>" + footer_marker + "</p><!-- /wp:paragraph -->"
        with altered(footer_url, {"content": changed_footer}, {"content": original_footer}, "English footer copy"):
            reread = admin.get(footer_url, params={"context": "edit"}, headers=auth_headers)
            check(reread.status_code == 200 and footer_marker in reread.json()["content"]["raw"],
                  "Footer copy persists in native template-part storage")
            check(footer_marker in footer_node(frontend(home_en)).text(),
                  "Saved footer copy appears on an anonymous frontend request")
        check(footer_marker not in footer_node(frontend(home_en)).text(), "Footer copy restored")

        stage("checking native logo selection and restoration")
        settings_url = base + "/wp-json/wp/v2/settings"
        settings_response = admin.get(settings_url, headers=auth_headers)
        check(settings_response.status_code == 200, "Native site settings are editable by Administrator")
        original_logo_id = settings_response.json().get("site_logo")
        check(isinstance(original_logo_id, int) and original_logo_id > 0,
              "Native site_logo setting identifies the seeded Media Library logo", original_logo_id)
        media_response = admin.get(
            base + "/wp-json/wp/v2/media", params={"per_page": 100, "context": "edit"}, headers=auth_headers,
        )
        check(media_response.status_code == 200, "Administrator can read seeded Media Library images")
        media = media_response.json()
        logo_media = next(record for record in media if record["id"] == original_logo_id)
        alternative = next(
            record for record in media
            if record["id"] != original_logo_id and record.get("mime_type") == "image/jpeg"
            and any(name in urllib.parse.urlsplit(record["source_url"]).path
                    for name in ("community-achievement", "school-creative-work"))
        )
        with altered(settings_url, {"site_logo": alternative["id"]}, {"site_logo": original_logo_id}, "native Site Logo selection"):
            reread = admin.get(settings_url, headers=auth_headers)
            check(reread.status_code == 200 and reread.json().get("site_logo") == alternative["id"],
                  "Site Logo selection persists through the native settings API")
            actual_source = logo_source(header_node(frontend(home_en)))
            check(page_url(actual_source, base) == page_url(alternative["source_url"], base),
                  "Native Site Logo setting changes the rendered header image", actual_source)
        restored_source = logo_source(header_node(frontend(home_en)))
        check(page_url(restored_source, base) == page_url(logo_media["source_url"], base),
              "Original organisation logo restored", restored_source)

        stage("checking page-ID slug following and publication filtering")
        school_url = self_url(school)
        detail = admin.get(school_url, params={"context": "edit"}, headers=auth_headers)
        check(detail.status_code == 200, "Administrator reads bound school page")
        original_school = detail.json()
        changed_slug = original_school["slug"] + "-shell-check"
        with altered(school_url, {"slug": changed_slug}, {"slug": original_school["slug"]}, "bound school page slug") as saved:
            changed_url = saved.json()["link"]
            check(page_url(changed_url, base) != page_url(school_en, base), "Native school permalink changed")
            targets = hrefs(menu_node(header_node(frontend(home_en))))
            check(any(page_url(href, base, include_fragment=True) ==
                      page_url(changed_url, base, include_fragment=True) for href in targets),
                  "Page-ID menu link follows the edited school permalink")
            check(any(page_url(href, base, include_fragment=True) ==
                      page_url(changed_url + "#parents", base, include_fragment=True) for href in targets),
                  "Page-ID parent-information link follows the permalink and keeps its fragment")
            check(all(page_url(href, base) != page_url(school_en, base) for href in targets),
                  "Retained navigation contains no stale school permalink")
        restored_targets = hrefs(menu_node(header_node(frontend(home_en))))
        check(any(page_url(href, base) == page_url(school_en, base) for href in restored_targets),
              "Original school menu permalink restored")

        with altered(school_url, {"status": "draft"}, {"status": original_school["status"]}, "bound school publication status"):
            targets = hrefs(menu_node(header_node(frontend(home_en))))
            check(all(page_url(href, base) != page_url(school_en, base) for href in targets),
                  "Unpublished school target is excluded from retained navigation, including its anchor link")
        check(any(page_url(href, base) == page_url(school_en, base)
                  for href in hrefs(menu_node(header_node(frontend(home_en))))),
              "Published school links restored")

        check(not outstanding, "All isolated mutations restored before frontend export")
        if not isinstance(manifest.get("native_asset_base"), str):
            raise AssertionError("Export manifest must supply native_asset_base")
        if "assets" not in manifest or "maps" not in manifest:
            raise AssertionError("Export manifest must supply assets and maps")
        stage("exporting 24 restored anonymous pages and frontend CSS")
        export_session = HttpSession()
        exported_pages = []
        for row in rows:
            response = export_session.get(row["native_url"])
            if response.status_code != 200:
                raise RuntimeError("Anonymous artifact export failed: " + row["native_url"]
                                   + " returned " + str(response.status_code))
            if re.search(r'\bid=["\x27]wpadminbar["\x27]', response.text):
                raise AssertionError("An admin toolbar appeared in the anonymous export")
            exported_pages.append({**row, "html": response.text})
        if any(cookie.name.startswith("wordpress_logged_in_") for cookie in export_session.cookies):
            raise AssertionError("The export session acquired an authenticated WordPress cookie")
        asset_map, captured_stylesheets, skipped_stylesheets, stylesheet_count = capture_frontend_stylesheets(
            exported_pages, manifest, export_session, base, args.asset_cache,
        )
        export = {
            **manifest,
            "pages": exported_pages,
            "asset_map": asset_map,
            "assets": asset_map,
            "maps": {**manifest.get("maps", {}), "assets": asset_map},
            "captured_stylesheets": captured_stylesheets,
            "skipped_stylesheets": skipped_stylesheets,
            "source_bundle_sha256": original_digest,
            "fixture_bundle_sha256": proof["fixture_bundle_sha256"],
            "export_session": "anonymous_after_all_mutation_restorations",
        }
        pending_export = args.export.with_suffix(args.export.suffix + ".tmp")
        pending_export.write_text(json.dumps(export, ensure_ascii=False, indent=2) + "\n")
        pending_export.replace(args.export)
        proof["frontend_artifact"] = {
            "file": str(args.export), "pages": len(exported_pages),
            "bytes": args.export.stat().st_size,
            "sha256": hashlib.sha256(args.export.read_bytes()).hexdigest(),
            "unique_stylesheet_links": stylesheet_count,
            "captured_stylesheets": len(captured_stylesheets),
            "stylesheet_cache": str(args.asset_cache),
            "boundary": "24 restored anonymous frontend documents exported as artifacts, not 24 additional behavioral tests.",
        }
        check(hashlib.sha256(bundle.read_bytes()).hexdigest() == original_digest,
              "Original Site bundle remained unchanged throughout the focused run")
    except BaseException as error:
        failure = error
        proof["error"] = type(error).__name__ + ": " + str(error)
    finally:
        for change in list(reversed(outstanding)):
            try:
                restore(change)
            except Exception as error:
                proof.setdefault("restoration_errors", []).append(change["label"] + ": " + str(error))
                if failure is None:
                    failure = error
                    proof["error"] = str(error)
        if process is not None:
            process.terminate()
            try:
                process.wait(timeout=10)
            except subprocess.TimeoutExpired:
                process.kill()
                process.wait(timeout=5)
        fixture_directory.cleanup()
        proof["status"] = "FAIL" if failure is not None else "PASS"
        proof["boundary"] = (
            "Native HTTP/cookie/REST checks establish saved shell ownership and isolated mutation persistence. "
            "No browser layout, dropdown keyboard interaction, computed styling, accessibility certification, "
            "production hosting or mail delivery is inferred."
        )
        args.receipt.write_text(json.dumps(proof, ensure_ascii=False, indent=2) + "\n")
    print(json.dumps({
        "status": proof["status"],
        "checks_passed": sum(item["passed"] for item in proof["checks"]),
        "checks_total": len(proof["checks"]),
        "routes": len(proof["routes"]),
        "exported_pages": proof.get("frontend_artifact", {}).get("pages", 0),
        "bundle_sha256": original_digest,
        **({"error": proof["error"]} if "error" in proof else {}),
    }), flush=True)
    return 1 if failure is not None else 0


if __name__ == "__main__":
    parser = ArgumentParser(description=__doc__)
    parser.add_argument("--bundle", type=Path, default=DEFAULT_BUNDLE)
    parser.add_argument("--receipt", type=Path, default=RESEARCH / "native-shell-wordpress-receipt.json")
    parser.add_argument("--export", type=Path, default=RESEARCH / "native-rendered-pages.json")
    parser.add_argument("--asset-cache", type=Path, default=RESEARCH / "native-static-assets")
    parser.add_argument("--port", type=int, default=9451)
    parser.add_argument("--startup-timeout", type=int, default=220)
    raise SystemExit(run(parser.parse_args()))
