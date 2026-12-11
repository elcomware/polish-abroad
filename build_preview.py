#!/usr/bin/env python3
"""Build static review routes from a verified anonymous WordPress HTML export.

Canonical editable content lives in dist/assets/site-content.json. This script
does not regenerate it or maintain a separate navigation renderer. It projects
clean native frontend markup into the public static review host.
"""
from pathlib import Path
from argparse import ArgumentParser
from html import escape, unescape
from html.parser import HTMLParser
from urllib.parse import urlsplit, urlunsplit, parse_qsl, urlencode
import hashlib
import json
import re
import shutil


def sha(path):
    return hashlib.sha256(path.read_bytes()).hexdigest()


class Tag(HTMLParser):
    def handle_starttag(self, tag, attrs):
        self.tag, self.attrs = tag, dict(attrs)


def compile_preview(root, export_path, cache_dir):
    dist = root / 'dist'
    data = json.loads(export_path.read_text())
    if data.get('source_bundle_sha256') != sha(dist/'demo/wordpress-playground.zip'):
        raise ValueError('Native export does not match the currently packaged WordPress bundle')
    pages = data['pages']
    if len(pages) != 24:
        raise ValueError(f'Expected 24 verified native routes, received {len(pages)}')
    url_map = data.get('url_map', data.get('maps', {}).get('urls', {}))
    asset_map = data.get('asset_map', data.get('maps', {}).get('assets', {}))
    native_root = data['native_root'].rstrip('/')
    asset_base = data['native_asset_base']
    static_base = data.get('static_asset_base', '/assets/')
    mappings = {**url_map, **asset_map}
    if data.get('review_url'):
        mappings[data['review_url']] = data.get('static_review_url', '/review/')
    for item in data.get('captured_stylesheets', []):
        src = cache_dir / Path(item['local_path']).name
        if sha(src) != item['sha256']:
            raise ValueError(f'Changed stylesheet export: {src.name}')
        shutil.copyfile(src, dist / item['static_url'].lstrip('/'))

    def map_url(raw):
        value = unescape(raw)
        if not value.startswith(('http:', 'https:')):
            return value
        parts = urlsplit(value)
        no_fragment = urlunsplit(parts._replace(fragment=''))
        plain = urlunsplit(parts._replace(query=urlencode([(k,v) for k,v in parse_qsl(parts.query) if k != 'ver']), fragment=''))
        target = mappings.get(no_fragment) or mappings.get(plain)
        if target is None and plain.startswith(asset_base):
            target = static_base + plain[len(asset_base):]
        if target is None and (value == native_root or value.startswith(native_root + '/')):
            candidate = value[len(native_root):] or '/'
            if candidate.startswith(('/review/', '/demo/')):
                return candidate
            raise ValueError(f'Unmapped native frontend URL: {value}')
        if target is None:
            return value
        return target + ('#' + parts.fragment if parts.fragment else '')

    def link_tag(match):
        parser = Tag(convert_charrefs=True)
        parser.feed(match.group())
        return match.group() if 'stylesheet' in parser.attrs.get('rel', '').split() else ''

    def url_attr(match):
        return match[1] + match[2] + escape(map_url(match[3]), quote=True) + match[2]

    output = []
    for page in pages:
        markup = page['html']
        if 'logged-in' in markup or 'id="wpadminbar"' in markup:
            raise ValueError('Export contains an authenticated frontend')
        markup = re.sub(r'<script\b[^>]*>.*?</script\s*>', '', markup, flags=re.I|re.S)
        markup = re.sub(r'/\*#\s*sourceURL=http://127\.0\.0\.1:[0-9]+/.*?\*/', '', markup)
        markup = re.sub(r'<link\b[^>]*>', link_tag, markup, flags=re.I)
        markup = re.sub(r'((?:href|src|poster)\s*=\s*)([\"\x27])(.*?)\2', url_attr, markup, flags=re.I|re.S)
        # No resized photo variants are seeded; remove redundant native responsive
        # candidates so original complete photographs remain the single source.
        markup = re.sub(r'\s(?:srcset|sizes)\s*=\s*([\"\x27]).*?\1', '', markup, flags=re.I|re.S)
        markup = re.sub(r'<meta\b[^>]*name=[\"\x27]robots[\"\x27][^>]*>', '', markup, flags=re.I)
        markup = markup.replace('</head>', '<meta name="robots" content="noindex,nofollow">\n</head>')
        scripts = ['elcomware-navigation.js', 'elcomware-back-to-top.js', 'demo-forms.js']
        if page['key'] == 'school':
            scripts.append('alderbridge-desk.js')
        markup = markup.replace('</body>', '\n'.join(f'<script src="/assets/{name}" defer></script>' for name in scripts) + '\n</body>')
        if native_root in markup:
            raise ValueError('Unmapped local runtime URL remains in page ' + page['source_path'])
        target = dist / page['source_path'].lstrip('/') / 'index.html'
        target.parent.mkdir(parents=True, exist_ok=True)
        target.write_text(markup)
        output.append({'route':page['source_path'], 'key':page['key'], 'language':page['lang'], 'sha256':sha(target)})
    (dist / 'robots.txt').write_text('User-agent: *\nDisallow: /\n')
    receipt = {'routes':len(output), 'export_sha256':sha(export_path), 'native_bundle_sha256':sha(dist/'demo/wordpress-playground.zip'), 'pages':output}
    (dist/'assets/preview-build.json').write_text(json.dumps(receipt, ensure_ascii=False, indent=2)+'\n')
    print(json.dumps({'compiled_routes':len(output), 'native_bundle_sha256':receipt['native_bundle_sha256']}))


if __name__ == '__main__':
    parser = ArgumentParser()
    parser.add_argument('--root', type=Path, default=Path(__file__).resolve().parent)
    parser.add_argument('--export', type=Path)
    parser.add_argument('--cache', type=Path)
    args = parser.parse_args()
    compile_preview(args.root, args.export or args.root/'wordpress/preview-export.json', args.cache or args.root/'wordpress/preview-css')
