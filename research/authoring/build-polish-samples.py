from pathlib import Path
import shutil
from docx import Document
from docx.shared import Mm, Pt, RGBColor
from docx.enum.text import WD_ALIGN_PARAGRAPH
from docx.enum.table import WD_TABLE_ALIGNMENT, WD_CELL_VERTICAL_ALIGNMENT
from docx.oxml import OxmlElement
from docx.oxml.ns import qn

ROOT=Path('/workspace/scratch/5eee400842cb')
OUT=ROOT/'output/samples'
OUT.mkdir(parents=True,exist_ok=True)
(OUT/'assets').mkdir(exist_ok=True)
LOGO=ROOT/'research/polish-abroad-current-logo.png'
shutil.copyfile(LOGO,OUT/'assets/Polish-Abroad-Existing-Logo.png')
INK='18323B'; RED='A82036'; SLATE='5D7078'; LIGHT='EFF3F3'; LINE='CDD6D8'
FONT='Arial'

def border(p,color=LINE,size=6,edge='bottom'):
    pp=p._p.get_or_add_pPr(); b=pp.find(qn('w:pBdr'))
    if b is None: b=OxmlElement('w:pBdr');pp.append(b)
    x=OxmlElement('w:'+edge)
    for k,v in [('val','single'),('sz',str(size)),('space','6'),('color',color)]: x.set(qn('w:'+k),v)
    b.append(x)

def text(p,t,size=11,color=INK,bold=False,italic=False):
    r=p.add_run(t);r.font.name=FONT;r.font.size=Pt(size);r.font.color.rgb=RGBColor.from_string(color);r.bold=bold;r.italic=italic
    return r

def para(d,t='',size=11,color=INK,bold=False,before=0,after=7,style=None):
    p=d.add_paragraph(style=style);p.paragraph_format.space_before=Pt(before);p.paragraph_format.space_after=Pt(after)
    text(p,t,size,color,bold);return p

def cellshade(c,color):
    pr=c._tc.get_or_add_tcPr(); s=OxmlElement('w:shd');s.set(qn('w:fill'),color);pr.append(s)
def nocellborders(table):
    pr=table._tbl.tblPr;b=OxmlElement('w:tblBorders')
    for e in ['top','bottom','left','right','insideH','insideV']:
        x=OxmlElement('w:'+e);x.set(qn('w:val'),'nil');b.append(x)
    pr.append(b)
def cellsizes(c,top=110,bottom=110,left=140,right=140):
    pr=c._tc.get_or_add_tcPr(); mar=OxmlElement('w:tcMar')
    for k,v in [('top',top),('bottom',bottom),('left',left),('right',right)]:
        e=OxmlElement('w:'+k);e.set(qn('w:w'),str(v));e.set(qn('w:type'),'dxa');mar.append(e)
    pr.append(mar)

def table(d,headers,rows,widths):
    t=d.add_table(rows=1, cols=len(headers));t.alignment=WD_TABLE_ALIGNMENT.CENTER;t.autofit=False
    for i,h in enumerate(headers):
        c=t.rows[0].cells[i]; c.width=Mm(widths[i]);cellshade(c,INK);cellsizes(c)
        p=c.paragraphs[0];text(p,h,9.5,'FFFFFF',True)
    trPr=t.rows[0]._tr.get_or_add_trPr(); repeat=OxmlElement('w:tblHeader');trPr.append(repeat)
    for ri,row in enumerate(rows):
        rr=t.add_row(); trPr=rr._tr.get_or_add_trPr();cant=OxmlElement('w:cantSplit');trPr.append(cant)
        for i,v in enumerate(row):
            c=rr.cells[i];c.width=Mm(widths[i]);cellsizes(c,140,140);c.vertical_alignment=WD_CELL_VERTICAL_ALIGNMENT.TOP
            if ri%2==0:cellshade(c,LIGHT)
            text(c.paragraphs[0],v,9.5)
    for i,w in enumerate(widths):t.columns[i].width=Mm(w)
    b=OxmlElement('w:tblBorders')
    for e in ['top','bottom','left','right','insideH','insideV']:
        x=OxmlElement('w:'+e)
        for k,v in [('val','single'),('sz','3'),('color',LINE)]:x.set(qn('w:'+k),v)
        b.append(x)
    t._tbl.tblPr.append(b)
    return t

def field(p,code):
    f=OxmlElement('w:fldSimple');f.set(qn('w:instr'),code);p._p.append(f)

def base(landscape=False,header=True):
    d=Document();s=d.sections[0]
    s.page_width=Mm(297 if landscape else 210);s.page_height=Mm(210 if landscape else 297)
    s.top_margin=Mm(25 if landscape else 41);s.bottom_margin=Mm(22);s.left_margin=Mm(22);s.right_margin=Mm(22)
    s.header_distance=Mm(11);s.footer_distance=Mm(10)
    for nm in ['Normal','Title','Heading 1','Heading 2','Header','Footer']:
        st=d.styles[nm];st.font.name=FONT;st.font.color.rgb=RGBColor.from_string(INK)
        st.font.size=Pt(11);st.paragraph_format.line_spacing=1.12;st.paragraph_format.space_after=Pt(7)
        rpr=st.element.get_or_add_rPr()
        for ft in rpr.findall(qn('w:rFonts')):
            for a in ['asciiTheme','hAnsiTheme','eastAsiaTheme','cstheme']:
                ft.attrib.pop(qn('w:'+a),None)
        lang=OxmlElement('w:lang');lang.set(qn('w:val'),'en-GB');rpr.append(lang)
    for nm,sz in [('Title',28),('Heading 1',18),('Heading 2',12)]:
        st=d.styles[nm];st.font.size=Pt(sz);st.font.bold=True;st.paragraph_format.keep_with_next=True
    if header:
        t=s.header.add_table(rows=1,cols=2,width=Mm(253 if landscape else 166));t.autofit=False;nocellborders(t)
        t.columns[0].width=Mm(90);t.columns[1].width=Mm(163 if landscape else 76)
        p=t.cell(0,0).paragraphs[0];p.paragraph_format.space_after=Pt(0);p.add_run().add_picture(str(LOGO),width=Mm(50))
        p=t.cell(0,1).paragraphs[0];p.alignment=WD_ALIGN_PARAGRAPH.RIGHT;text(p,'SAMPLE TEMPLATE',8,RED,True)
        text(p,'\nEnglish / Polski',8,SLATE)
        q=s.header.paragraphs[0];q.paragraph_format.space_after=Pt(0);q.paragraph_format.space_before=Pt(0);q.paragraph_format.line_spacing=0.2
    p=s.footer.paragraphs[0];border(p,RED,8);p.paragraph_format.space_after=Pt(2)
    text(p,'info@polishabroad.co.uk',8.5);text(p,'   polishabroad.co.uk',8.5,SLATE)
    tab=OxmlElement('w:ptab')
    for a,v in [('alignment','right'),('relativeTo','margin'),('leader','none')]:tab.set(qn('w:'+a),v)
    p.add_run()._r.append(tab);field(p,'PAGE')
    p=s.footer.add_paragraph();text(p,'[Confirmed postal address]     SAMPLE: replace bracketed fields before use',7,SLATE)
    d.core_properties.title='Polish Abroad sample communications template';d.core_properties.author='Elcomware';d.core_properties.subject='Editable concept sample; Polish text for review'
    d.core_properties.comments='Proposed sample for review. Existing Polish Abroad logo retained unchanged. All unknown data are placeholders.'
    return d

def letterhead():
    d=base();para(d,'[Date]',10,SLATE,after=15)
    para(d,'[Recipient name]\n[Organisation]\n[Postal address]',11,after=18)
    para(d,'[Subject of your letter]',21,bold=True,after=16)
    para(d,'Dear [recipient name],',11,after=14)
    para(d,'[Write a short opening that explains why you are contacting the reader.]',11,after=12)
    para(d,'[Set out the information the reader needs. Use short paragraphs and give any dates, location or practical arrangements clearly.]',11,after=12)
    para(d,'[Close with the action you would like the reader to take and the best way to contact you.]',11,after=16)
    para(d,'Kind regards,',11,after=0)
    p=para(d,'',after=0);p.paragraph_format.space_after=Mm(18)
    para(d,'[Name]\n[Role]\nPolish Abroad',11,bold=True,after=8)
    para(d,'Sample correspondence layout. All body text remains editable.',8,SLATE,before=8)
    d.save(OUT/'Letterhead.docx')

def report():
    d=base()
    para(d,'COMMUNITY REPORT',9,RED,True,before=15,after=12)
    para(d,'Our work, together',30,bold=True,after=5)
    para(d,'Raport społeczności',17,SLATE,after=23)
    para(d,'[Reporting period]',15,after=20)
    p=para(d,'SAMPLE',10,RED,True,after=15);border(p,RED,8)
    para(d,'[Use this opening to explain the purpose of the report, the people it is for and the period it covers.]',12,after=20)
    table(d,['Report details','To complete'],[
        ['Prepared by','[Name and role]'],['Reporting period','[Start date to end date]'],['Approved by','[Name or committee]'],['Publication date','[Date]']],[52,114])
    para(d,'Working template for review',12,bold=True,before=25,after=7)
    para(d,'Replace bracketed fields with approved information. The sample contains no performance claims or invented statistics. Polish wording is a draft for a fluent reviewer.',10,SLATE)
    d.add_page_break()
    para(d,'Activities and community voices',23,bold=True,after=5)
    para(d,'Działania i głosy społeczności',12,SLATE,after=22)
    para(d,'What we did',15,bold=True,after=7)
    para(d,'[Summarise the activities delivered during the reporting period. Explain who took part, where the activity happened and how it related to the organisation’s aims.]',11,after=16)
    para(d,'What participants told us',15,bold=True,after=7)
    para(d,'“[Insert a short quotation only after obtaining permission. Use an anonymous attribution where appropriate.]”',13,INK,after=8)
    para(d,'[Approved attribution and consent record]',9,SLATE,after=17)
    para(d,'What needs attention',15,bold=True,after=7)
    para(d,'[Describe a difficulty, unmet need or lesson. Explain what the team will change and who will take responsibility.]',11,after=17)
    para(d,'Next steps',15,bold=True,after=7)
    table(d,['Action','Owner','Due'],[['[Agreed action]','[Name or role]','[Date]'],['[Agreed action]','[Name or role]','[Date]']],[94,40,32])
    para(d,'Photo or case-study space',11,bold=True,before=20,after=7)
    para(d,'[Add one permissioned photograph or a short case study. Include a caption, relevant consent record and an accessible description.]',10,SLATE)
    d.add_page_break()
    para(d,'Impact and evidence',23,bold=True,after=5)
    para(d,'Rezultaty i źródła',12,SLATE,after=18)
    para(d,'Use verified figures with a clear period and a traceable source. An empty field means information is still required, not zero.',11,after=14)
    table(d,['Measure','Verified result','Evidence','Period'],[
        ['Participants','[Count]','[Attendance record]','[Dates]'],
        ['Activities delivered','[Count]','[Activity register]','[Dates]'],
        ['Volunteer contribution','[Hours or description]','[Volunteer record]','[Dates]'],
        ['Participant feedback','[Finding and sample]','[Survey or interview]','[Dates]'],
        ['Other agreed outcome','[Result]','[Evidence reference]','[Dates]']
    ],[43,40,52,31])
    para(d,'How we counted',15,bold=True,before=22,after=7)
    para(d,'[Explain whether counts refer to unique people or visits. Record any missing data, assumptions or limits that affect the result.]',11,after=15)
    para(d,'Priorities for the next period',15,bold=True,after=7)
    table(d,['Priority','Proposed action','Decision needed'],[
        ['[Priority]','[Action and owner]','[Approval or resource]'],
        ['[Priority]','[Action and owner]','[Approval or resource]']],[45,70,51])
    para(d,'Approval',11,bold=True,before=18,after=4)
    para(d,'[Approved by]    [Role]    [Date]',10,SLATE)
    d.save(OUT/'Community-Report.docx')

def certificate():
    d=base(landscape=True,header=False);s=d.sections[0];s.top_margin=Mm(12);s.bottom_margin=Mm(16)
    p=para(d,'',after=1);p.alignment=WD_ALIGN_PARAGRAPH.CENTER;p.add_run().add_picture(str(LOGO),width=Mm(54))
    p=para(d,'SAMPLE',8,RED,True,after=4);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p=para(d,'Certificate of participation',27,bold=True,after=3);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p=para(d,'Zaświadczenie o uczestnictwie',15,SLATE,after=12);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p=para(d,'This confirms that / Niniejszym potwierdza się, że',10,after=8);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p=para(d,'[Participant name / Imię i nazwisko]',23,bold=True,after=8);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p=para(d,'participated in / uczestniczył(a) w',10,after=7);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p=para(d,'[Activity title / Nazwa wydarzenia]',16,bold=True,after=7);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p=para(d,'[Date / Data]     [Location / Miejsce]',10,SLATE,after=1);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    t=d.add_table(rows=1,cols=2);t.autofit=False;t.alignment=WD_TABLE_ALIGNMENT.CENTER;nocellborders(t)
    for i in range(2):
        c=t.cell(0,i);c.width=Mm(126.5);cellsizes(c,0,0,350,350)
        p=c.paragraphs[0];p.paragraph_format.space_before=Mm(17);p.paragraph_format.space_after=Pt(4);border(p,SLATE,4)
        p=c.add_paragraph();p.paragraph_format.space_after=Pt(0);text(p,'[Name and role / Imię, nazwisko i funkcja]',9)
        p=c.add_paragraph();p.paragraph_format.space_after=Pt(0);text(p,'[Date / Data]',8,SLATE)
    p=para(d,'Recognition of participation only. This is not an accredited qualification.',8,SLATE,before=9,after=0);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    p=para(d,'Sample for review. Polish wording requires a fluent reviewer before issue.',7.5,SLATE,after=0);p.alignment=WD_ALIGN_PARAGRAPH.CENTER
    d.save(OUT/'Participation-Certificate.docx')

letterhead();report();certificate()

signature='''<!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Polish Abroad email signature sample</title></head>
<body style="margin:0;padding:28px;background:#ffffff;color:#18323B;font-family:Arial,Helvetica,sans-serif">
<p style="margin:0 0 22px;font-size:12px;color:#A82036">SAMPLE TEMPLATE — replace bracketed fields before use</p>
<!-- Copy the table below into an HTML-capable email signature editor. Host the unchanged logo over HTTPS before sending. -->
<table role="presentation" cellpadding="0" cellspacing="0" border="0" width="600" style="width:100%;max-width:600px;border-collapse:collapse;background:#ffffff">
<tr><td style="padding:0 0 16px;border-bottom:2px solid #A82036"><img src="assets/Polish-Abroad-Existing-Logo.png" alt="Polish Abroad" width="190" style="display:block;width:190px;height:auto;border:0"></td></tr>
<tr><td style="padding:15px 0 0;font:700 17px/1.35 Arial,Helvetica,sans-serif;color:#18323B">[Name]</td></tr>
<tr><td style="padding:3px 0 12px;font:13px/1.45 Arial,Helvetica,sans-serif;color:#5D7078">[Role / Funkcja]<br>Polish Abroad</td></tr>
<tr><td style="font:13px/1.6 Arial,Helvetica,sans-serif;color:#18323B"><a href="mailto:info@polishabroad.co.uk" style="color:#18323B;text-decoration:underline">info@polishabroad.co.uk</a><br><a href="https://polishabroad.co.uk/" style="color:#18323B;text-decoration:underline">polishabroad.co.uk</a></td></tr>
<tr><td style="padding:10px 0 0;font:12px/1.5 Arial,Helvetica,sans-serif;color:#5D7078">[Confirmed postal address]<br>[Town / City, postcode, country]</td></tr>
</table>
<p style="max-width:600px;margin-top:28px;font:12px/1.6 Arial,Helvetica,sans-serif;color:#5D7078">Editing note: the table contains live text and clickable links. Replace the name, role and address. Do not add an unconfirmed telephone number. The logo file supplied alongside this sample is unchanged. For a sent email, upload it to an approved HTTPS location and replace the relative image address. Test the installed signature in Outlook and Gmail before rollout.</p>
</body></html>'''
(OUT/'Email-Signature.html').write_text(signature,encoding='utf-8')
(OUT/'README.txt').write_text('''POLISH ABROAD — EDITABLE COMMUNICATIONS SAMPLES
Prepared by Elcomware, 11 December 2026.

These are proposal samples, not adopted or approved Polish Abroad materials.
The existing Polish Abroad logo remains unchanged. No new logo, seal or accreditation is asserted.
All bracketed fields require approved content before use. No statistics, event dates, addresses, personal names or telephone numbers have been invented.
Polish sample headings need review by a fluent Polish speaker.

Letterhead.docx: A4 correspondence with editable body, sender and address fields.
Community-Report.docx: three-page report cover, narrative page and evidence/impact table.
Participation-Certificate.docx: landscape A4 participation certificate with two signing areas. It does not imply an accredited qualification.
Email-Signature.html: 600px maximum-width table, live text and contact links. Edit the HTML and host the unchanged logo over HTTPS for email installation.
Presentation.pptx: editable presentation examples with named reusable layouts.
Event-Poster.pptx: editable A4 event poster template.
Social-Square.pptx: editable square social artwork.
Social-Landscape.pptx: editable landscape social artwork.

Fonts: Arial throughout. This is commonly available in Microsoft Office; the review renderer may substitute a compatible face. Review typography on the recipient's system.
Logo source: https://polishabroad.co.uk/wp-content/uploads/2015/02/www-logo.png
Public email source: https://polishabroad.co.uk/
Logo image rights remain with its owner. Its inclusion is limited to this proposal sample for that organisation.

Keep the source templates editable. Export PDFs/PNGs for distribution after replacing placeholders and approving content. Do not publish these samples as real events or completed reports.
''',encoding='utf-8')
print('Created DOCX/HTML samples:',', '.join(p.name for p in OUT.iterdir() if p.is_file()))
