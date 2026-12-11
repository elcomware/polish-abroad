from pathlib import Path
import json, html, hashlib
from reportlab.pdfgen import canvas
from reportlab.lib.pagesizes import A4, landscape
from reportlab.lib.colors import HexColor, Color
from reportlab.pdfbase import pdfmetrics
from reportlab.pdfbase.ttfonts import TTFont
from reportlab.platypus import Paragraph
from reportlab.lib.styles import ParagraphStyle
from PIL import Image

ROOT = Path('/workspace/scratch/5eee400842cb')
OUT = ROOT / 'output/Polish-Abroad-Concept-and-Samples.pdf'
RENDER = ROOT / 'research/sample-renders'
SHOT = Path('/workspace/shared/polish-abroad-screenshots')
BUILD = ROOT / 'research/lookbook-build'
LOGO = ROOT / 'research/polish-abroad-current-logo.png'
CONCEPT = ROOT / 'generated_images/exec-e48f61f0-2662-42de-a29a-9f0b13fa4c53.png'
PUBLIC_REVIEW_URL = 'https://polish-abroad-elcomware-concept.sumelong.chatgpt.site/review/'
W,H = landscape(A4)
INK = HexColor('#18343C')
RED = HexColor('#AA233A')
MUTED = HexColor('#53686E')
LINE = HexColor('#D5DFE0')
PALE = HexColor('#F1F5F4')
WARM = HexColor('#FAF8F4')
WHITE = HexColor('#FFFFFF')
M = 36
CW = W-2*M
for n,p in [('Body','DejaVuSans.ttf'),('Bold','DejaVuSans-Bold.ttf'),('Display','DejaVuSerif.ttf')]:
    pdfmetrics.registerFont(TTFont(n,'/usr/share/fonts/truetype/dejavu/'+p))
pdfmetrics.registerFontFamily('Body',normal='Body',bold='Bold',italic='Body',boldItalic='Bold')

ADMIN_SHOT = SHOT/'WordPress-Administrator.jpg'
EDITOR_SHOT = SHOT/'WordPress-Editor.jpg' if (SHOT/'WordPress-Editor.jpg').exists() else SHOT/'Editor.jpg'
CMS = ADMIN_SHOT.exists() and EDITOR_SHOT.exists()
MOBILE = (SHOT/'Home-English-Mobile.jpg').exists()
BLOCK_EDITOR = (SHOT/'WordPress-Block-Editor.jpg').exists()
NAVIGATION_SHOT = SHOT/'Navigation-English-Desktop.jpg'
SITE_EDITOR_SHOT = SHOT/'WordPress-Site-Editor.jpg'
NAVIGATION = NAVIGATION_SHOT.exists()
SITE_EDITOR = SITE_EDITOR_SHOT.exists()
SCHOOL_SHOT = SHOT/'School-Polish-Desktop.jpg'
# This is the old pre-desk screenshot. Do not describe the new school interaction
# until the owner has supplied a genuinely refreshed capture at the same path.
PRE_DESK_SCHOOL_SHA256 = '6090ab812c8dbfcb53d32a07529f633e1fda43ced82ce36cd71fa443a50e2215'
REFINED_SCHOOL = SCHOOL_SHOT.exists() and hashlib.sha256(SCHOOL_SHOT.read_bytes()).hexdigest() != PRE_DESK_SCHOOL_SHA256
TOTAL = 10 + int(CMS) + int(MOBILE) + int(BLOCK_EDITOR) + int(NAVIGATION) + int(SITE_EDITOR)
c=canvas.Canvas(str(OUT),pagesize=(W,H),pageCompression=1)
c.setTitle('Polish Abroad | Website concept and communication samples')
c.setAuthor('Elcomware')
c.setSubject('Proposal concepts and editable communication template review, 11 December 2026')
page_number=0
records=[]

def text(txt,x,y,w,size=11,leading=None,color=INK,font='Body'):
    s=ParagraphStyle('p',fontName=font,fontSize=size,leading=leading or size*1.42,textColor=color,spaceAfter=0,allowWidows=0,allowOrphans=0)
    p=Paragraph(txt,s)
    _,h=p.wrap(w,H)
    if y+h>H-43: raise ValueError(f'Text below footer on page {page_number}: {txt[:80]} at {y+h}')
    p.drawOn(c,x,H-y-h)
    records.append({'page':page_number,'type':'text','x':x,'y':y,'w':w,'h':h,'text':txt})
    return h

def rule(x,y,w,color=LINE,width=.7):
    c.setStrokeColor(color);c.setLineWidth(width);c.line(x,H-y,x+w,H-y)

def tag(label,x,y,color=RED):
    c.setFont('Bold',8.3);c.setFillColor(color)
    c.drawString(x,H-y-8.3,label.upper())

def image(path,x,y,w,h,frame=False,padding=0):
    path=Path(path)
    if not path.exists():raise FileNotFoundError(path)
    im=Image.open(path)
    scale=min((w-padding*2)/im.width,(h-padding*2)/im.height)
    iw,ih=im.width*scale,im.height*scale
    ix=x+(w-iw)/2;iy=y+(h-ih)/2
    if frame:
        c.setFillColor(HexColor('#E8EEED'));c.rect(ix+3,H-iy-ih-3,iw,ih,fill=1,stroke=0)
        c.setFillColor(WHITE);c.rect(ix,H-iy-ih,iw,ih,fill=1,stroke=0)
    c.drawImage(str(path),ix,H-iy-ih,width=iw,height=ih,preserveAspectRatio=True,mask='auto')
    if frame:
        c.setStrokeColor(LINE);c.setLineWidth(.6);c.rect(ix,H-iy-ih,iw,ih,fill=0,stroke=1)
    records.append({'page':page_number,'type':'image','path':str(path),'x':ix,'y':iy,'w':iw,'h':ih})
    return ix,iy,iw,ih

def box(x,y,w,h,fill=PALE,stroke=None):
    c.setFillColor(fill)
    if stroke:c.setStrokeColor(stroke)
    c.rect(x,H-y-h,w,h,fill=1,stroke=bool(stroke))

def footer():
    rule(M,H-34,CW)
    c.setFont('Body',8.2);c.setFillColor(MUTED)
    c.drawString(M,20,'ELCOMWARE  /  POLISH ABROAD  /  PROPOSAL CONCEPTS  /  11 DECEMBER 2026')
    c.setFont('Bold',8.2);c.drawRightString(W-M,20,f'{page_number:02d} / {TOTAL:02d}')

def page(kicker,title,subtitle=''):
    global page_number
    if page_number:c.showPage()
    page_number+=1
    box(0,0,W,H,WHITE)
    tag(kicker,M,26)
    text(title,M,43,CW,24,29,font='Display')
    if subtitle:text(subtitle,M,79,CW,10.2,14.2,color=MUTED)
    footer()

# 01: visual direction and identity
page('Design direction','A familiar identity, thoughtfully refreshed.',
     'Website and communication concepts for Stronger for Tomorrow. Prepared for review, not yet adopted.')
box(M,112,CW,61,WARM)
text('A calm, readable visual system for community life.',M+16,123,CW-32,15,20,font='Bold')
text('Retain recognition. Make English and Polish equally usable. Give volunteers layouts they can reuse.',M+16,147,CW-32,10.5,15,color=MUTED)
col=(CW-24)/2
for x in [M,M+col+24]:box(x,190,col,178,WHITE,LINE)
image(LOGO,M+16,214,col-32,132)
tag('Existing identity retained',M,381)
text('The current logo is used throughout the website and editable sample templates.',M,399,col,11,15.5)
if CONCEPT.exists():
    image(CONCEPT,M+col+40,214,col-32,132)
    tag('Optional exploration - unapproved',M+col+24,381)
    text('An AI-generated raster refinement for discussion. Vector finishing, small-size checks and approval remain pending.',M+col+24,399,col,11,15.5)
else:
    text('Logo refinement can be discussed after the existing source files and permissions are confirmed.',M+col+40,235,col-32,12,18)
# palette is a proposed site layout system, not a new official brand
for i,(color,label) in enumerate([(INK,'Ink'),(RED,'Community red'),(WARM,'Warm white')]):
    xx=M+i*150
    box(xx,467,27,27,color,LINE if color==WARM else None)
    text(label,xx+37,473,110,10.2,14)
text('Proposed website palette. Original logo colours remain intact.',M,510,CW,10,14,color=MUTED)
text("Review: <link href='"+PUBLIC_REVIEW_URL+"'>"+PUBLIC_REVIEW_URL+"</link>",
     M,534,CW,8.8,12.3,color=MUTED)

# 02-04: actual browser captures, large enough to review
for kicker,title,subtitle,name,caption in [
 ('Website concept / English','A clear welcome, with practical next steps.',
  'Actual browser capture of the proposed English homepage.', 'Home-English-Desktop.jpg',
  "Retained identity and direct routes to community activities and Saturday School. Photos are from <link href='https://www.facebook.com/polishabroadNI/'>Polish Abroad's public Facebook page</link> for proposal review; original files and publication/consent approval are required for production."),
 ('Website concept / Polski','The same experience in Polish.',
  'Actual browser capture of the proposed Polish homepage.', 'Home-Polish-Desktop.jpg',
  'A paired language experience with translated navigation and calls to action. Polish wording is a draft for a fluent reviewer; production language and content acceptance remain part of delivery.'),
 ('Website concept / Saturday School','Put family information within easy reach.',
  'Actual browser capture of the proposed Polish Saturday School page.', 'School-Polish-Desktop.jpg',
  ('Alderbridge\'s family starting-point desk is adapted for new and current families, using the existing information and enquiry routes. Classes, ages, fees and enrolment details require Polish Abroad\'s approval. The agreed scope remains school information and enquiries.'
   if REFINED_SCHOOL else
   'A dedicated school route for parents and pupils. Current classes, age groups, fees and enrolment details will be approved by Polish Abroad. The base scope covers information and enquiries, not school administration software.'))]:
    page(kicker,title,subtitle)
    image(SHOT/name,M,108,CW,397,frame=True)
    text(caption,M,520,CW,10.1,14.2,color=MUTED)

# Optional genuine expanded-navigation capture, never a mock-up or placeholder.
if NAVIGATION:
    page('Website concept / navigation','Clear groups, useful routes.',
         'Actual browser capture of the English navigation, with an expanded menu.')
    image(NAVIGATION_SHOT,M,108,CW,397,frame=True)
    text('The retained Elcomware navigation block provides editable groups, brief destination descriptions and ordinary links. The approach draws on Harbour, Canopy and Alderbridge, adapted to Polish Abroad\'s existing pages and bilingual routes.',
         M,520,CW,10.1,14.2,color=MUTED)

# 05: correspondence
page('Included starter materials','Everyday correspondence, consistently presented.',
     'Editable source files accompany the review pack. Replace bracketed fields with approved information.')
image(RENDER/'Letterhead/page-1.png',M,111,310,425,frame=True)
x=385;rw=W-M-x
# Avoid drawing an imitation screenshot: the HTML signature is described unless a real render exists.
text('A4 letterhead',x,119,rw,18,23,font='Display')
text('Clear sender details, generous writing space and an understated red rule. The body, recipient and address fields remain editable in Word.',x,154,rw,12,18)
rule(x,230,rw)
text('Email signature',x,250,rw,18,23,font='Display')
sigpath=SHOT/'Email-Signature.jpg'
if sigpath.exists():
    image(sigpath,x,282,rw,177,frame=True)
    text('Actual HTML render. Test installation in the chosen mail clients before rollout.',x,474,rw,10.2,15,color=MUTED)
else:
    text('The supplied HTML signature uses live text and clickable contact links, with a restrained layout up to approximately 600 pixels wide.',x,286,rw,12,18)
    text('Name, role and full postal address are editable. The logo must be hosted at an approved HTTPS address for installed email use.',x,361,rw,12,18)
    tag('Included in the base package',x,455)
    text('Letterhead + HTML email signature. Review the installed signature in Outlook and Gmail before rollout.',x,474,rw,10.2,15,color=MUTED)

# 06: report template
page('Optional extension / report','Report the work with room for the evidence.',
     'A report cover and inside-page example. The optional extension sits outside the base website price.')
image(RENDER/'Community-Report/page-1.png',M+33,111,285,405,frame=True)
image(RENDER/'Community-Report/page-3.png',W-M-318,111,285,405,frame=True)
text('Cover and publication details',M+33,525,285,10.4,14.5,font='Bold')
text('Evidence and impact table',W-M-318,525,285,10.4,14.5,font='Bold')

# 07: certificate and poster
page('Recognition and invitations','Useful materials for community activities.',
     'The event poster is included in the starter set. The participation certificate is an optional extension sample.')
image(RENDER/'Participation-Certificate/page-1.png',M,139,495,350,frame=True)
image(RENDER/'Event-Poster/slide-1.png',W-M-221,116,221,393,frame=True)
tag('Optional: participation certificate',M,113)
text('Recognition of participation only. No accredited qualification or official seal is asserted.',M,511,495,10.3,14.5,color=MUTED)
text('Included: editable event poster',W-M-221,522,221,10.3,14.5,font='Bold')

# 08: two actual presentation renders
page('Included starter materials','Bring community activity into the story.',
     'Selected editable PowerPoint examples. The proposal includes a six-layout presentation template.')
left=M;right=W/2+12;pw=(CW-24)/2
image(RENDER/'Presentation/slide-1.png',left,140,pw,220,frame=True)
image(RENDER/'Presentation/slide-3.png',right,140,pw,220,frame=True)
text('A consistent opening',left,389,pw,15,20,font='Display')
text('A recognisable title layout that volunteers can adapt for meetings, community sessions and partner briefings.',left,424,pw,11.5,17)
text('A place for real community stories',right,389,pw,15,20,font='Display')
text("An editable activity layout uses a publicly shared Polish Abroad photograph. Obtain the original file and confirm publication/consent approval before production use.",right,424,pw,11.5,17)

# 09: three actual social formats, optional portrait file checked dynamically
portrait=RENDER/'Social-Portrait/slide-2.png'
page('Included starter materials','Reusable formats for invitations and updates.',
     'Editable social artwork with clear space for approved messages and accessible contact details.')
gap=19;sw=(CW-gap*2)/3
sources=[('Square / 1080 x 1080',RENDER/'Social-Square/slide-1.png'),
         ('Portrait / 1080 x 1350',portrait),
         ('Landscape / 1200 x 630',RENDER/'Social-Landscape/slide-1.png')]
if not portrait.exists():sources=[sources[0],sources[2]];sw=(CW-24)/2;gap=24
for i,(label,path) in enumerate(sources):
    x=M+i*(sw+gap)
    tag(label,x,120)
    image(path,x,146,sw,306,frame=True)
text("Sample formats for invitations and community updates. The portrait uses pupil-created artwork publicly shared by Polish Abroad; production requires the original image and approval. Confirm fields and both languages before export.",M,482,CW,10.6,15.5)
text('The contracted starter set includes square, portrait and landscape adaptations.',M,526,CW,10.3,14.5,color=MUTED)

# Optional genuine mobile browser screenshot, no placeholder
if MOBILE:
    page('Website concept / responsive preview','Designed to work on a smaller screen.',
         'Actual browser capture of the concept at a 390-pixel preview width; not a physical-device test.')
    image(SHOT/'Home-English-Mobile.jpg',M,108,CW,397,frame=True)
    text('Review navigation access, readable type, image proportions and touch targets. This preview covers one width; mobile, tablet, keyboard and zoom checks remain part of production acceptance.',M,520,CW,10.1,14.2,color=MUTED)

# Optional actual administrator/editor screenshot page
if CMS:
    page('WordPress demonstration','Familiar editing, with appropriate access.',
         'Actual browser captures. Demo access is supplied separately; no credentials are printed in this public review PDF.')
    pw=(CW-24)/2
    image(ADMIN_SHOT,M,128,pw,257,frame=True)
    image(EDITOR_SHOT,M+pw+24,128,pw,257,frame=True)
    text('Administrator',M,411,pw,15,20,font='Display')
    text('Organisation control of settings and users. Production access will be owned by Polish Abroad.',M,445,pw,11.3,16.4)
    text('Editor',M+pw+24,411,pw,15,20,font='Display')
    text('A focused route for everyday page, news and event work. The demonstration is separate from live hosting.',M+pw+24,445,pw,11.3,16.4)
    text('Browser WordPress can reset and is not a persistent shared production server. Demo forms do not send real enquiries.',M,522,CW,10.2,14.5,color=MUTED)

# Optional genuine native block-editor capture
if BLOCK_EDITOR:
    page('WordPress demonstration / content editing','Update the content in native WordPress.',
         'Actual browser capture of the Home page in the WordPress block editor, using the demonstration Administrator account.')
    image(SHOT/'WordPress-Block-Editor.jpg',M,108,CW,397,frame=True)
    text('Groups, headings, images and buttons are editable blocks; three icons use Custom HTML. The editing canvas is not a typography proof of the public page. Changes remain in this isolated browser session.',M,520,CW,10.1,14.2,color=MUTED)

# Optional genuine Administrator Site Editor capture. Content Editors retain
# their ordinary page/news/event role; this is not a production-access promise.
if SITE_EDITOR:
    page('WordPress demonstration / shared header','Keep the shared header editable.',
         'Actual browser capture of the WordPress Site Editor using the demonstration Administrator account.')
    image(SITE_EDITOR_SHOT,M,108,CW,397,frame=True)
    text('An Administrator edits the shared header through native WordPress template parts. Ordinary Editors manage page, news and event content. This isolated browser demonstration is separate from persistent production hosting and the charity\'s live website.',
         M,520,CW,10.1,14.2,color=MUTED)

# Final commercial and review page
page('Scope and next steps','A practical website, with a coordinated starter set.',
     'Read alongside the technical and financial proposal, which defines the detailed allowances and acceptance process.')
box(M,119,265,221,INK)
text('BASE SUPPLIER FEE',M+19,139,227,9.2,13,color=WHITE,font='Bold')
text('£3,500',M+19,171,227,37,44,color=WHITE,font='Display')
text('Bilingual WordPress website, agreed migration, enquiry forms, testing, training and communication starter set.',M+19,232,227,11.3,17,color=WHITE)
text('Togo TVA £0: outside scope on the stated UK-use assumption.',M+19,309,227,8.6,11.5,color=WHITE)
x=328;rw=W-M-x
text('Included starter materials',x,121,rw,16,21,font='Display')
text('Existing-logo cleanup/export by agreement; letterhead; email signature; event poster; three social formats; six-layout presentation; two-page quick style guide.',x,154,rw,11.2,17)
rule(x,233,rw)
text('Optional extended kit: £950',x,251,rw,15,20,font='Bold')
text('Reports, publication cover, participation certificate, stationery, signage and three merchandise graphics. Additional to the base price; no printing, photography or video.',x,283,rw,10.8,16)
rule(M,363,CW)
text('Training and review',M,382,348,15,20,font='Display')
text('Two 90-minute online sessions for up to six volunteers, an English/Polish quick guide and 60 days of defect support. Polish wording requires client review.',M,414,348,10.8,16)
text('Separate costs, clearly identified',423,382,383,15,20,font='Display')
text('Hosting/domain: up to £300 over two years. Local photography: up to £300. Optional maintenance: £60/month. Vendor allowances require approval; details and tax treatment are in the quotation.',423,414,383,10.8,16)
text('UK reverse charge may affect the client’s total cost. See the proposal’s conditional alternative where £3,500 must include irrecoverable UK VAT. These figures are not a guaranteed all-in client total.',M,493,CW,10,14,color=MUTED)
text('RFQ source: polishabroad.co.uk/were-looking-for-a-web-designer/',M,535,CW,9.3,13,color=MUTED)
c.linkURL('https://polishabroad.co.uk/were-looking-for-a-web-designer/',(M,H-550,W-M,H-534),relative=0,thickness=0)
assert page_number==TOTAL,(page_number,TOTAL)
c.save()
(BUILD/'layout-records.json').write_text(json.dumps(records,indent=2))
(BUILD/'build-status.json').write_text(json.dumps({'output':str(OUT),'pages':TOTAL,'cms_page':CMS,'mobile_page':MOBILE,'block_editor_page':BLOCK_EDITOR,'navigation_page':NAVIGATION,'site_editor_page':SITE_EDITOR,'refined_school_capture':REFINED_SCHOOL,'portrait_included':portrait.exists(),'bytes':OUT.stat().st_size},indent=2))
print(json.dumps({'output':str(OUT),'pages':TOTAL,'cms_page':CMS,'mobile_page':MOBILE,'block_editor_page':BLOCK_EDITOR,'navigation_page':NAVIGATION,'site_editor_page':SITE_EDITOR,'refined_school_capture':REFINED_SCHOOL,'bytes':OUT.stat().st_size},indent=2))
