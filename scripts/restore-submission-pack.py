#!/usr/bin/env python3
"""Restore the reviewed client ZIP exactly from its lossless XZ wrapper."""

import argparse
import hashlib
import lzma
import os
from pathlib import Path
import tempfile


EXPECTED_BYTES = 13_335_834
EXPECTED_SHA256 = "0bee56b505e65b604cd6d8002c7ad1982efa17eee32a4d1c0d0c96da42bc8def"
ROOT = Path(__file__).resolve().parents[1]
NAME = "Polish-Abroad-Client-Submission-Pack.zip"


def digest(path):
    result = hashlib.sha256()
    with path.open("rb") as source:
        for block in iter(lambda: source.read(1024 * 1024), b""):
            result.update(block)
    return result.hexdigest()


def main():
    parser = argparse.ArgumentParser(description=__doc__)
    parser.add_argument("--destination", type=Path, default=ROOT / "deliverables" / NAME)
    target = parser.parse_args().destination.resolve()
    if target.exists():
        if target.stat().st_size == EXPECTED_BYTES and digest(target) == EXPECTED_SHA256:
            print(f"Verified existing ZIP: {target}")
            return
        raise SystemExit(f"Refusing to replace a different existing file: {target}")
    if not target.parent.is_dir():
        raise SystemExit(f"Destination directory does not exist: {target.parent}")

    source = ROOT / "deliverables" / (NAME + ".xz")
    temporary = None
    try:
        with tempfile.NamedTemporaryFile(dir=target.parent, prefix=".pa-restore-", delete=False) as output:
            temporary = Path(output.name)
            checksum = hashlib.sha256()
            total = 0
            with lzma.open(source, "rb") as archive:
                for block in iter(lambda: archive.read(1024 * 1024), b""):
                    total += len(block)
                    if total > EXPECTED_BYTES:
                        raise ValueError("Archive expands beyond the recorded ZIP size")
                    checksum.update(block)
                    output.write(block)
        if total != EXPECTED_BYTES or checksum.hexdigest() != EXPECTED_SHA256:
            raise ValueError("Restored ZIP does not match the reviewed file")
        os.replace(temporary, target)
        temporary = None
        print(f"Restored and SHA-256 verified: {target}")
        print(EXPECTED_SHA256)
    finally:
        if temporary is not None:
            temporary.unlink(missing_ok=True)


if __name__ == "__main__":
    main()
