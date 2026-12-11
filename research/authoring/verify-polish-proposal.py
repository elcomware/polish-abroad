from pathlib import Path
import re
import json
import zipfile
from lxml import etree

root = Path('/workspace/scratch/5eee400842cb')
source = root / 'output/Polish-Abroad-Proposal.md'
docx = root / 'output/Polish-Abroad-Technical-Financial-Proposal.docx'
ns = {'w': 'http://schemas.openxmlformats.org/wordprocessingml/2006/main'}

def clean(s):
    s = re.sub(r'\[([^\[\]]+)\]\([^)]+\)', r'\1', s)
    s = s.replace('**', '').replace('*', '')
    s = s.replace('[Source: RFQ, pp.1–2.]', 'Source: RFQ, pp. 1–2.')
    s = s.replace('[Source: RFQ, p.3.]', 'Source: RFQ, p. 3.')
    s = re.sub(r'\[Reference: (.+?)\]', r'Reference: \1', s)
    return re.sub(r'\s+', ' ', s).strip()

lines = source.read_text().splitlines()
start = next(i for i, s in enumerate(lines) if s.startswith('## 1.'))
parts = []
for line in lines[start:]:
    if not line.strip():
        continue
    if line.startswith('|'):
        cells = [s.strip() for s in line.strip().strip('|').split('|')]
        if all(re.fullmatch(r':?-+:?', c.replace(' ', '')) for c in cells):
            continue
        parts.extend(cells)
    else:
        parts.append(re.sub(r'^(?:#{1,3} |- )', '', line))
expected = clean(' '.join(parts))

with zipfile.ZipFile(docx) as z:
    tree = etree.fromstring(z.read('word/document.xml'))
    relationships = etree.fromstring(z.read('word/_rels/document.xml.rels'))
    body = tree.find('w:body', ns)
    observed = []
    in_body = False
    for child in body:
        text = ''.join(' ' if e.tag == '{%s}br' % ns['w'] else (e.text or '')
                       for e in child.iter() if e.tag in ('{%s}t' % ns['w'], '{%s}br' % ns['w']))
        if text.startswith('1. '):
            in_body = True
        if in_body:
            if child.tag == '{%s}tbl' % ns['w']:
                for cell in child.findall('.//w:tc', ns):
                    observed.append(' '.join(''.join(p.xpath('.//w:t/text()', namespaces=ns)) for p in cell.findall('w:p', ns)))
            else:
                observed.append(text)
    actual = re.sub(r'\s+', ' ', ' '.join(observed)).strip()
    links = [r.get('Target') for r in relationships if r.get('Type', '').endswith('/hyperlink')]
    headings = tree.xpath('//w:p[w:pPr/w:pStyle[@w:val="Heading1"]]/w:r/w:t/text()', namespaces=ns)
    table_count = len(body.findall('w:tbl', ns))
    result = {
        'body_preserved_exactly': expected == actual,
        'body_word_count': len(expected.split()),
        'native_main_headings': headings,
        'native_table_count': table_count,
        'native_hyperlinks': links,
        'raw_markdown_links_remaining': bool(re.search(r'\[[^]]+\]\(https?://', actual)),
        'tax_figures_present': all(s in actual for s in ['£3,500', '£1,050', '£1,400', '£2,916.67', '£583.33', '£4,200', '£700', '£0']),
        'architecture_present': all(s in actual for s in ['Elcomware Base 0.5.0', 'Elcomware Site Features 0.5.0', 'Studio agency setup wizard']),
    }
    (root / 'research/proposal-native-qa.json').write_text(json.dumps(result, indent=2, ensure_ascii=False))
    if expected != actual:
        from difflib import unified_diff
        print('\n'.join(unified_diff(expected.split(' '), actual.split(' '), fromfile='source', tofile='native'))[:10000])
    print(json.dumps(result, indent=2, ensure_ascii=False))
    assert expected == actual, 'Body text changed in conversion'
    assert not result['raw_markdown_links_remaining']
    assert result['tax_figures_present'] and result['architecture_present']
