#!/usr/bin/env python3
"""Build and verify the combined catalogue from the preserved source manifests.

This reads local files only. It does not download, alter, or re-encode images.
"""
from __future__ import annotations

import csv
import hashlib
import json
from collections import Counter, defaultdict
from pathlib import Path

ROOT = Path(__file__).resolve().parents[1]
ARCHIVE = ROOT / "photo-library"
DATE = "2026-12-11"


def read(folder):
    return json.loads((ARCHIVE / folder / "SOURCES.json").read_text())


def unique(values):
    return list(dict.fromkeys(str(v) for v in values if v))


def main():
    from PIL import Image

    records = {}

    def add(collection, file, record, kind, version, pages, urls, title="", notes=""):
        relative = str(Path(collection) / file)
        if relative not in records:
            records[relative] = {
                "file": relative,
                "collection": collection,
                "content_type": kind,
                "asset_version": version,
                "title": title,
                "width": record["width"],
                "height": record["height"],
                "bytes": record["bytes"],
                "sha256": record["sha256"],
                "source_pages": [],
                "source_image_urls": [],
                "source_record_count": 0,
                "notes": [],
            }
        row = records[relative]
        assert row["sha256"] == record["sha256"], relative
        assert row["bytes"] == record["bytes"], relative
        row["source_pages"] = unique(row["source_pages"] + pages)
        row["source_image_urls"] = unique(row["source_image_urls"] + urls)
        row["source_record_count"] += 1
        if notes and notes not in row["notes"]:
            row["notes"].append(notes)

    official = read("official-website")
    for r in official["images"]:
        pages = [p["url"] for p in r.get("source_pages", [])]
        pages.append(r.get("attachment_page_url"))
        add("official-website", r["local_file"], r,
            "photograph" if r["classification"] == "photograph" else "graphic",
            "Published website image; original downloaded bytes",
            pages, [r.get("original_url"), r.get("download_url")], r.get("source_title", ""))

    school = read("saturday-school")
    for r in school["items"]:
        if r.get("status") != "downloaded":
            continue
        pages = [r.get("source_page_url"), r.get("attachment_page_url")]
        pages += [p.get("url") if isinstance(p, dict) else p for p in r.get("additional_source_pages", [])]
        credit = r.get("photographer_credit")
        add("saturday-school", r["file"], r,
            "photograph" if r["classification"] == "photograph" else "graphic",
            "Published website image; original downloaded bytes",
            pages, [r.get("image_url"), r.get("downloaded_url")], r.get("source_page_title", ""),
            "Photographer credit: " + str(credit) if credit else "")

    partners = read("partner-sources")
    for r in partners["assets"]:
        add("partner-sources", r["archive_path"], r, "photograph", r["asset_version"],
            [r["source_page"]], [r.get("source_media_url")], r["source_title"], r.get("description", ""))

    facebook = read("facebook")
    for r in facebook["images"]:
        add("facebook", r["local_file"], r, r["kind"], r["version"],
            [r["source_page"]], [r.get("download_url")], r.get("description", ""),
            "Facebook photo ID: " + r["photo_id"])

    rows = sorted(records.values(), key=lambda r: (r["collection"], r["file"]))
    hashes = defaultdict(list)
    for row in rows:
        path = ARCHIVE / row["file"]
        data = path.read_bytes()
        assert len(data) == row["bytes"], row["file"]
        assert hashlib.sha256(data).hexdigest() == row["sha256"], row["file"]
        with Image.open(path) as im:
            im.load()
            assert im.size == (row["width"], row["height"]), row["file"]
        assert row["source_pages"], row["file"]
        hashes[row["sha256"]].append(row["file"])

    extensions = {".jpg", ".jpeg", ".png", ".gif", ".webp", ".avif", ".bmp", ".tif", ".tiff"}
    images_on_disk = {str(p.relative_to(ARCHIVE)) for p in ARCHIVE.rglob("*")
                      if p.is_file() and p.suffix.lower() in extensions}
    assert images_on_disk == set(records), {
        "unindexed_images": sorted(images_on_disk - set(records)),
        "missing_files": sorted(set(records) - images_on_disk),
    }

    summaries = {}
    for collection in ["official-website", "saturday-school", "partner-sources", "facebook"]:
        subset = [r for r in rows if r["collection"] == collection]
        summaries[collection] = {
            "files": len(subset), "bytes": sum(r["bytes"] for r in subset),
            "content_types": dict(Counter(r["content_type"] for r in subset)),
        }
    duplicate_groups = [paths for paths in hashes.values() if len(paths) > 1]
    payload = {
        "collected_on": DATE,
        "scope": "Publicly returned official website images, attributed partner photos and the accessible Facebook preview set.",
        "image_files": len(rows),
        "distinct_image_hashes": len(hashes),
        "image_bytes": sum(r["bytes"] for r in rows),
        "collections": summaries,
        "same_bytes_in_multiple_source_folders": duplicate_groups,
        "coverage_limits": [
            "Website public API totals differ from the actual returned records. See source manifests for exact counts.",
            "Twelve historical main-site image URLs were unavailable.",
            "Facebook exposed 96 gallery entries before requesting sign-in; 96 thumbnails and two larger display versions are preserved.",
            "No official Instagram account or LinkedIn organisation page was verified. No photos from unverified accounts are included.",
            "The collection is not an exhaustive historical or full-resolution social-media export.",
        ],
        "files": rows,
    }
    (ARCHIVE / "CATALOGUE.json").write_text(json.dumps(payload, ensure_ascii=False, indent=2) + "\n")

    fields = ["file", "collection", "content_type", "asset_version", "title", "width", "height", "bytes", "sha256", "source_record_count", "source_pages", "source_image_urls", "notes"]
    with (ARCHIVE / "CATALOGUE.csv").open("w", newline="", encoding="utf-8-sig") as f:
        writer = csv.DictWriter(f, fieldnames=fields)
        writer.writeheader()
        for r in rows:
            out = {k: r[k] for k in fields}
            for k in ["source_pages", "source_image_urls", "notes"]:
                out[k] = " | ".join(out[k])
            writer.writerow(out)

    def cell(s):
        return str(s).replace("|", "\\|").replace("\n", " ")

    lines = ["# Photograph index", "", "Photographs from the official websites and attributed partner publications. All are source versions; camera originals and permission for a particular reuse are not implied.", "", "Facebook's smaller versions have a separate [visual index](facebook/INDEX.md). Supporting graphics stay in the source folders and the [complete catalogue](CATALOGUE.csv).", ""]
    for collection, label in [("official-website", "Official main website"), ("saturday-school", "Saturday School website"), ("partner-sources", "Partner and news publications")]:
        subset = [r for r in rows if r["collection"] == collection and r["content_type"] == "photograph"]
        lines += [f"## {label} — {len(subset)} photographs", "", "| File | Dimensions | Source |", "| --- | ---: | --- |"]
        for r in subset:
            lines.append(f"| [{cell(Path(r['file']).name)}]({r['file']}) | {r['width']} × {r['height']} | [{cell(r['title'] or 'Source page')}]({r['source_pages'][0]}) |")
        lines.append("")
    (ARCHIVE / "PHOTOGRAPHS.md").write_text("\n".join(lines))

    receipt = {k: v for k, v in payload.items() if k != "files"}
    receipt.update({"all_images_decode": True, "all_sha256_and_sizes_match": True,
                    "all_dimensions_match": True, "all_images_have_source_links": True,
                    "unindexed_images": [], "missing_images": [],
                    "verification_command": "python scripts/build-photo-catalogue.py"})
    (ROOT / "verification/photo-library-receipt.json").write_text(json.dumps(receipt, ensure_ascii=False, indent=2) + "\n")
    print(json.dumps(receipt, ensure_ascii=False, indent=2))


if __name__ == "__main__":
    main()
