# Restore the complete client submission ZIP

The complete reviewed client pack is saved as [Polish-Abroad-Client-Submission-Pack.zip.xz](Polish-Abroad-Client-Submission-Pack.zip.xz). This is a lossless compression wrapper around the original ZIP, used to fit the connected upload service's per-request limit. The original ZIP contents and bytes have not been changed.

After cloning or downloading this repository, run from its root with Python 3:

```sh
python scripts/restore-submission-pack.py
```

The script uses only Python's standard library and creates `deliverables/Polish-Abroad-Client-Submission-Pack.zip`. It verifies the exact byte count and SHA-256 before placing the result. An existing identical ZIP is accepted; a different existing file is left untouched. No network connection is required.

| Item | Recorded value |
| --- | --- |
| Original ZIP size | 13,335,834 bytes |
| Original ZIP SHA-256 | `0bee56b505e65b604cd6d8002c7ad1982efa17eee32a4d1c0d0c96da42bc8def` |
| Lossless XZ wrapper size | 7,565,480 bytes |
| Original ZIP entries | 16 files |

The original ZIP is the same completed client submission pack delivered separately. It contains the proposal PDF and DOCX, visual review PDF, editable samples ZIP, access guide, ten screenshots and start-here note. Supplier working notes remain separate.

Individual proposal PDFs, editable files and screenshots are available in this repository without restoration; see the [project index](../PROJECT-INDEX.md). The restored ZIP is ignored by Git because its exact source bytes are already preserved in the tracked XZ wrapper. Existing package checksums continue to refer to the original ZIP after restoration.
