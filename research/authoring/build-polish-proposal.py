from pathlib import Path
import re
import shutil
from docx import Document
from docx.shared import Mm, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH, WD_TAB_ALIGNMENT
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_CELL_VERTICAL_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn
from docx.opc.constants import RELATIONSHIP_TYPE as RT

ROOT = Path('/workspace/scratch/5eee400842cb')
SOURCE = ROOT / 'output/Polish-Abroad-Proposal.md'
OUT = ROOT / 'output/Polish-Abroad-Technical-Financial-Proposal.docx'
LOGO = ROOT / 'research/polish-abroad-current-logo.png'
INK, RED, SLATE, LIGHT, LINE = '18323B', 'A82036', '5D7078', 'F2F5F5', 'CBD5D7'
RFQ = 'http://polishabroad.co.uk/wp-content/uploads/2026/11/REQUEST-FOR-QUOTATION.pdf'
FONT = 'Arial'

def run(p, text, bold=False, italic=False, size=None, color=None):
    r=p.add_run(text);r.bold=bold;r.italic=italic
    r.font.name=FONT
    if size:r.font.size=Pt(size)
    if color:r.font.color.rgb=RGBColor.from_string(color)
    return r

def hyperlink(p, text, url, bold=False, italic=False, size=None):
    h=OxmlElement('w:hyperlink');h.set(qn('r:id'),p.part.relate_to(url,RT.HYPERLINK,is_external=True))
    r=OxmlElement('w:r');rp=OxmlElement('w:rPr')
    for tag,attrs in [('rFonts',{'ascii':FONT,'hAnsi':FONT}),('color',{'val':RED}),('u',{'val':'single'})]:
        e=OxmlElement('w:'+tag)
        for k,v in attrs.items():e.set(qn('w:'+k),v)
        rp.append(e)
    if bold:rp.append(OxmlElement('w:b'))
    if italic:rp.append(OxmlElement('w:i'))
    if size:
        e=OxmlElement('w:sz');e.set(qn('w:val'),str(round(size*2)));rp.append(e)
    r.append(rp);t=OxmlElement('w:t');t.text=text;t.set(qn('xml:space'),'preserve');r.append(t);h.append(r);p._p.append(h)

def inline(p, text, bold=False, italic=False, size=None, color=None):
    # All links in the reviewed source have non-nested destination URLs.
    pat=re.compile(r'\[([^\[\]]+)\]\(([^)]+)\)|\*\*(.+?)\*\*|\*([^*]+)\*')
    pos=0
    for m in pat.finditer(text):
        if m.start()>pos:run(p,text[pos:m.start()],bold,italic,size,color)
        if m.group(1) is not None:hyperlink(p,m.group(1),m.group(2),bold,italic,size)
        elif m.group(3) is not None:inline(p,m.group(3),True,italic,size,color)
        else:inline(p,m.group(4),bold,True,size,color)
        pos=m.end()
    if pos<len(text):run(p,text[pos:],bold,italic,size,color)

def rule(p,color=LINE,size=4):
    pp=p._p.get_or_add_pPr();b=OxmlElement('w:pBdr');e=OxmlElement('w:bottom')
    for k,v in [('val','single'),('sz',str(size)),('space','6'),('color',color)]:e.set(qn('w:'+k),v)
    b.append(e);pp.append(b)

def shade(c,color):
    pr=c._tc.get_or_add_tcPr();e=OxmlElement('w:shd');e.set(qn('w:fill'),color);pr.append(e)

def cell_margins(c):
    mar=OxmlElement('w:tcMar')
    for k,v in [('top','95'),('bottom','95'),('left','125'),('right','125')]:
        e=OxmlElement('w:'+k);e.set(qn('w:w'),v);e.set(qn('w:type'),'dxa');mar.append(e)
    c._tc.get_or_add_tcPr().append(mar)

def new_table(rows, section):
    headers=rows[0];data=rows[1:]
    if headers[0]=='Route':widths=[42,128]
    elif headers[0]=='Week':widths=[20,37,113]
    elif headers[0]=='Item':widths=[134,36]
    else:widths=[44,126]
    t=doc.add_table(rows=len(rows),cols=len(headers));t.alignment=WD_TABLE_ALIGNMENT.CENTER;t.autofit=False
    for i,w in enumerate(widths):t.columns[i].width=Mm(w)
    borders=OxmlElement('w:tblBorders')
    for edge in ['top','left','bottom','right','insideH','insideV']:
        e=OxmlElement('w:'+edge)
        for k,v in [('val','single'),('sz','3'),('color',LINE)]:e.set(qn('w:'+k),v)
        borders.append(e)
    t._tbl.tblPr.append(borders)
    for ri, row in enumerate(rows):
        rr=t.rows[ri];pr=rr._tr.get_or_add_trPr();pr.append(OxmlElement('w:cantSplit'))
        if ri==0:pr.append(OxmlElement('w:tblHeader'))
        for ci, value in enumerate(row):
            c=rr.cells[ci];c.width=Mm(widths[ci]);cell_margins(c);c.vertical_alignment=WD_CELL_VERTICAL_ALIGNMENT.TOP
            p=c.paragraphs[0];p.paragraph_format.space_after=Pt(0);p.paragraph_format.line_spacing=1.05
            # The header always remains attached to its first data row. Keep the
            # financial schedule intact to make the fixed cap easy to review.
            p.paragraph_format.keep_with_next=(ri==0 or (headers[0] in ['Item','Option'] and ri<len(rows)-1))
            if headers[0]=='Item' and ci==1:p.alignment=WD_ALIGN_PARAGRAPH.RIGHT
            if ri==0:
                shade(c,INK);inline(p,value,bold=True,size=10.5,color='FFFFFF')
            elif ri==len(rows)-1 and headers[0]=='Item':
                shade(c,'E4EBEC');inline(p,value,size=10.5,color=INK)
            else:
                if ri%2:shade(c,LIGHT)
                inline(p,value,size=10.5,color=INK)
    p=doc.add_paragraph();p.paragraph_format.space_after=Pt(2);p.paragraph_format.space_before=Pt(0)
    p.paragraph_format.line_spacing=0.1;run(p,'',size=10.5)
    return t

doc=Document();sec=doc.sections[0]
sec.page_width=Mm(210);sec.page_height=Mm(297)
sec.top_margin=Mm(23);sec.bottom_margin=Mm(20);sec.left_margin=Mm(20);sec.right_margin=Mm(20)
sec.header_distance=Mm(10);sec.footer_distance=Mm(10)
sec.different_first_page_header_footer=True
for name in ['Normal','Title','Subtitle','Heading 1','Heading 2','Heading 3','List Bullet','Header','Footer']:
    st=doc.styles[name];st.font.name=FONT;st.font.size=Pt(11);st.font.color.rgb=RGBColor.from_string(INK)
    st.paragraph_format.line_spacing=1.10;st.paragraph_format.space_after=Pt(6)
    st.paragraph_format.widow_control=True
    rp=st.element.get_or_add_rPr()
    for f in rp.findall(qn('w:rFonts')):
        for a in ['asciiTheme','hAnsiTheme','eastAsiaTheme','cstheme']:f.attrib.pop(qn('w:'+a),None)
    lang=OxmlElement('w:lang');lang.set(qn('w:val'),'en-GB');rp.append(lang)
for name,size,before,after in [('Title',30,0,8),('Heading 1',16,14,7),('Heading 2',12,10,5)]:
    st=doc.styles[name];st.font.size=Pt(size);st.font.bold=True
    st.paragraph_format.space_before=Pt(before);st.paragraph_format.space_after=Pt(after);st.paragraph_format.keep_with_next=True
doc.styles['Heading 1'].font.color.rgb=RGBColor.from_string(INK)
doc.styles['Heading 2'].font.color.rgb=RGBColor.from_string(RED)
for border in doc.styles['Title'].element.xpath('./w:pPr/w:pBdr/w:bottom'):border.set(qn('w:val'),'nil')
doc.styles['List Bullet'].paragraph_format.left_indent=Mm(5)
doc.styles['List Bullet'].paragraph_format.first_line_indent=Mm(-3.5)
doc.styles['List Bullet'].paragraph_format.space_after=Pt(4)

# Running furniture: full source logo appears on the cover, with a quiet text
# header on subsequent pages so all page space serves the proposal.
p=sec.header.paragraphs[0];p.paragraph_format.space_after=Pt(2)
run(p,'POLISH ABROAD',bold=True,size=10.5,color=INK)
tab=OxmlElement('w:ptab')
for k,v in [('alignment','right'),('relativeTo','margin'),('leader','none')]:tab.set(qn('w:'+k),v)
p.paragraph_format.tab_stops.add_tab_stop(Mm(170),WD_TAB_ALIGNMENT.RIGHT)
run(p,'\t');run(p,'Stronger for Tomorrow',size=10.5,color=SLATE);rule(p)
p=sec.footer.paragraphs[0];p.paragraph_format.space_after=Pt(0);rule(p,LINE,4)
run(p,'Elcomware — review draft',size=10.5,color=SLATE)
tab=OxmlElement('w:ptab')
for k,v in [('alignment','right'),('relativeTo','margin'),('leader','none')]:tab.set(qn('w:'+k),v)
p.paragraph_format.tab_stops.add_tab_stop(Mm(170),WD_TAB_ALIGNMENT.RIGHT)
run(p,'\t');run(p,'Page ',size=10.5,color=SLATE)
field=OxmlElement('w:fldSimple');field.set(qn('w:instr'),'PAGE');p._p.append(field)
p=sec.first_page_footer.paragraphs[0];rule(p,RED,6)
run(p,'11 December 2026',size=10.5,color=SLATE)

# Cover preserves the reviewed supplier, amount, delivery dates and caveat.
p=doc.add_paragraph();p.paragraph_format.space_after=Pt(24)
r=p.add_run();r.add_picture(str(LOGO),width=Mm(68))
for d in p._p.xpath('.//wp:docPr'):d.set('descr','Existing Polish Abroad logo, unchanged')
p=doc.add_paragraph();p.paragraph_format.space_after=Pt(12)
run(p,'TECHNICAL AND FINANCIAL PROPOSAL',bold=True,size=10.5,color=RED)
p=doc.add_paragraph('Polish Abroad',style='Title')
p=doc.add_paragraph('Website Design\n& Development',style='Title');p.paragraph_format.space_after=Pt(11)
p=doc.add_paragraph();run(p,'Stronger for Tomorrow',size=20,color=SLATE);p.paragraph_format.space_after=Pt(18)
p=doc.add_paragraph();run(p,'Review proposal — prepared for discussion and approval',bold=True,size=11,color=RED);p.paragraph_format.space_after=Pt(18);rule(p,RED,6)

cover_lines=[
('Prepared for:','Polish Abroad, Derry/Londonderry, Northern Ireland'),
('Prepared by:','Elcomware — Frankline Sumelong, Lomé, Togo'),
('Contact:','elcomware@gmail.com'),
('Fixed supplier price:','£3,500; Togolese TVA £0 on the stated UK-use basis (section 9)'),
('Proposed delivery:','11 January–19 February 2027, subject to agreement and timely content approval'),
]
for label,value in cover_lines:
    p=doc.add_paragraph();p.paragraph_format.space_after=Pt(7)
    run(p,label+' ',bold=True,size=11)
    if label=='Contact:':hyperlink(p,value,'mailto:'+value,size=11)
    else:run(p,value,size=11)
p=doc.add_paragraph();p.paragraph_format.space_before=Pt(9);p.paragraph_format.space_after=Pt(0)
inline(p,'Prepared in response to Polish Abroad’s four-page [Request for Quotation]('+RFQ+'). Review proposal for discussion and approval. Overseas supplier eligibility remains subject to Polish Abroad’s confirmation.',size=10.5,color=SLATE)
p=doc.add_paragraph();p.paragraph_format.space_before=Pt(9);p.paragraph_format.space_after=Pt(0)
inline(p,'Working demonstration: [Explore the Polish Abroad website](https://polish-abroad-elcomware-concept.sumelong.chatgpt.site/demo/)\nVisual review: [Website, CMS and communication samples](https://polish-abroad-elcomware-concept.sumelong.chatgpt.site/review/)',size=10.5)
doc.add_page_break()

# Preserve every body paragraph and table from the reviewed Markdown source.
lines=SOURCE.read_text().splitlines();start=next(i for i,x in enumerate(lines) if x.startswith('## 1.'))
i=start;section=0
while i<len(lines):
    line=lines[i].rstrip()
    if not line:i+=1;continue
    if line.startswith('## '):
        heading=line[3:];section=int(heading.split('.',1)[0])
        p=doc.add_paragraph(heading,style='Heading 1')
        if section in (9,10):p.paragraph_format.page_break_before=True
        i+=1;continue
    if line.startswith('### '):
        doc.add_paragraph(line[4:],style='Heading 2');i+=1;continue
    if line.startswith('|'):
        rows=[]
        while i<len(lines) and lines[i].strip().startswith('|'):
            cells=[v.strip() for v in lines[i].strip().strip('|').split('|')]
            if not all(re.fullmatch(r':?-+:?',c.replace(' ','')) for c in cells):rows.append(cells)
            i+=1
        new_table(rows,section);continue
    if line.startswith('- '):
        p=doc.add_paragraph(style='List Bullet');inline(p,line[2:]);i+=1;continue
    # Hard line breaks in the final submission block remain line breaks.
    block=[line];i+=1
    while i<len(lines) and lines[i].strip() and not lines[i].startswith(('#','|','- ')):
        block.append(lines[i].rstrip());i+=1
    text='\n'.join(block)
    text=text.replace('[Source: RFQ, pp.1–2.]','Source: RFQ, pp. 1–2.').replace('[Source: RFQ, p.3.]','Source: RFQ, p. 3.')
    text=text.replace('[Reference: [W3C WCAG 2.2](https://www.w3.org/TR/WCAG22/).]','Reference: [W3C WCAG 2.2](https://www.w3.org/TR/WCAG22/).')
    text=text.replace('[Reference: [ICO guidance on international transfers](https://ico.org.uk/for-organisations/uk-gdpr-guidance-and-resources/international-transfers/a-brief-guide-to-international-transfers/).]','Reference: [ICO guidance on international transfers](https://ico.org.uk/for-organisations/uk-gdpr-guidance-and-resources/international-transfers/a-brief-guide-to-international-transfers/).')
    # Remove source-label brackets while retaining the native hyperlink.
    text=re.sub(r'\[Reference: (\[[^\[\]]+\]\([^)]+\)\.)\]',r'Reference: \1',text)
    p=doc.add_paragraph();inline(p,text)
    if text.startswith('**Acceptance is staged.**'):
        p.paragraph_format.keep_together=True
    if text.startswith('**Submission:**'):
        p.paragraph_format.keep_together=True;p.paragraph_format.space_before=Pt(8);rule(p,RED,5)

doc.core_properties.title='Polish Abroad — Website Design and Development'
doc.core_properties.subject='Stronger for Tomorrow: technical and financial proposal'
doc.core_properties.author='Elcomware — Frankline Sumelong'
doc.core_properties.keywords='Polish Abroad, WordPress, bilingual, proposal, review draft'
doc.core_properties.comments='Review proposal with confirmed supplier display and contact. Overseas supplier eligibility remains for Polish Abroad to confirm. Based on the reviewed proposal dated 11 December 2026.'
OUT.parent.mkdir(parents=True,exist_ok=True);doc.save(OUT)
print(OUT)
