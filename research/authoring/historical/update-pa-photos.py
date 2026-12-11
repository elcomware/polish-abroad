from pathlib import Path
from urllib.parse import urlsplit,urlunsplit
import re,json,shutil,hashlib,html
site=Path('/workspace/sites/polish-abroad-concept')
assets=site/'dist/assets'
source=Path('/workspace/shared/polish-abroad-photos')
photos={
 'home':{'file':'community-achievement.jpg','class':'hero-art','width':514,'height':590,
         'alt':{'en':'A family celebrating a pupil’s achievement, in a photograph shared by Polish Abroad.','pl':'Rodzina świętująca sukces ucznia na zdjęciu udostępnionym przez Polish Abroad.'},
         'caption':{'en':'From Polish Abroad’s community.','pl':'Z życia społeczności Polish Abroad.'}},
 'school':{'file':'school-creative-work.jpg','class':'school-art','width':448,'height':590,
           'alt':{'en':'A handmade Christmas card shared by Polish Abroad Saturday School.','pl':'Ręcznie wykonana kartka bożonarodzeniowa udostępniona przez szkołę sobotnią Polish Abroad.'},
           'caption':{'en':'Saturday School creativity.','pl':'Twórczość uczniów szkoły sobotniej.'}}
}

def figure(key,lang):
 p=photos[key]; cls=p['class']
 credit='Polish Abroad on Facebook' if lang=='en' else 'Polish Abroad na Facebooku'
 return '<!-- wp:image '+json.dumps({'className':cls,'sizeSlug':'full','linkDestination':'none'})+' --><figure class="wp-block-image size-full '+cls+'"><img src="/assets/'+p['file']+'" alt="'+html.escape(p['alt'][lang],quote=True)+'"/><figcaption class="wp-element-caption">'+p['caption'][lang]+' <a href="https://www.facebook.com/polishabroadNI/">'+credit+'</a>.</figcaption></figure><!-- /wp:image -->'

content_path=assets/'site-content.json'; content=json.loads(content_path.read_text())
updated=[]
for record in content['pages']:
 key=record['key'];lang=record['language']
 if key not in photos:continue
 pattern=r'<!-- wp:image [^>]*-->\s*<figure\b[^>]*>.*?community-illustration\.png.*?</figure>\s*<!-- /wp:image -->'
 record['content'],count=re.subn(pattern,lambda m:figure(key,lang),record['content'],flags=re.S)
 assert count==1,(key,lang,count)
 target=site/'dist'/record['path'].strip('/')/'index.html' if record['path']!='/' else site/'dist/index.html'
 data,count=re.subn(pattern,lambda m:figure(key,lang),target.read_text(),flags=re.S)
 assert count==1,(str(target),count)
 target.write_text(data)
 updated.append((key,lang))
assert len(updated)==4
content_path.write_text(json.dumps(content,ensure_ascii=False,indent=2)+'\n')

css_path=assets/'site.css';css=css_path.read_text()
replacements={
 '.hero-art img{width:100%;height:490px;object-fit:cover;border-radius:var(--radius)}':'.hero-art img{width:auto;height:auto;max-width:100%;max-height:540px;object-fit:contain;border-radius:var(--radius);margin-inline:auto}',
 '.school-art img{border-radius:var(--radius);max-height:460px;object-fit:cover}':'.school-art{margin:0}.school-art img{width:auto;height:auto;max-width:100%;max-height:490px;object-fit:contain;border-radius:var(--radius);margin-inline:auto}',
 '.hero-art img{height:540px}':'.hero-art img{max-height:540px}',
 '.hero-art img{height:450px}':'.hero-art img{max-height:490px}',
 '.hero-art img{height:430px}':'.hero-art img{max-height:490px}',
 '.hero-art img{height:330px;width:100%;object-position:center}':'.hero-art img,.school-art img{width:auto;height:auto;max-width:100%;max-height:430px;object-fit:contain}'
}
for old,new in replacements.items():
 assert css.count(old)==1,(old,css.count(old))
 css=css.replace(old,new)
css_path.write_text(css)

provenance=json.loads((source/'source-record.json').read_text())
u=urlsplit(provenance['postUrl']);provenance['postUrl']=urlunsplit((u.scheme,u.netloc,u.path,'',''))
provenance['usage']='Public Facebook photographs included in this independent proposal review at the requester’s direction. Original image bytes are retained, without crops or retouching. Polish Abroad approval of production originals and publication/consent remains required.'
provenance['license']='Copyright remains with the respective rights holders. No open-content or stock-photo licence is asserted. The Elcomware/WordPress GPL licences do not grant rights to these photographs.'
for entry in provenance['files']:
 src=source/entry['file'];dest=assets/entry['file'];shutil.copyfile(src,dest)
 entry['bytes']=src.stat().st_size;entry['sha256']=hashlib.sha256(src.read_bytes()).hexdigest()
 entry['usage']=('English and Polish home pages' if entry['file']==photos['home']['file'] else 'English and Polish Saturday School pages')
(assets/'photo-provenance.json').write_text(json.dumps(provenance,ensure_ascii=False,indent=2)+'\n')

review=site/'dist/review/index.html';text=review.read_text()
old='The concept illustration is generated artwork, not a photograph of Polish Abroad’s community.'
assert old in text
text=text.replace(old,'The photographs come from Polish Abroad’s public Facebook posts and are shown for proposal review. Production originals and publication/consent approval will be agreed with Polish Abroad.')
review.write_text(text)
readme=site/'README.md';text=readme.read_text()
text=text.replace('The hosted Site initially has owner-only access. Do not assume a prospective client can open it until the owner has chosen its audience.','The hosted proposal Site has public review access. The WordPress instance still runs separately in each reviewer’s browser; its deliberately published credentials apply only to that disposable demonstration.')
text=text.replace('These are intentionally distributed credentials for a disposable, fictional-content environment.','These are intentionally distributed credentials for a disposable proposal environment with labelled example news and events.')
text=text.replace('The original Polish Abroad logo is retained for this review. The illustration is generated concept artwork, not a photograph of the organisation\'s community.','The original Polish Abroad logo is retained for this review. The home and Saturday School pages use two unaltered photographs from Polish Abroad’s public Facebook post, showing a family achievement and pupil-created Christmas card. They are included for proposal review; Polish Abroad will approve production originals and publication/consent before launch. The source, context, dimensions, exact image hashes and rights boundary are recorded in `dist/assets/photo-provenance.json`.')
readme.write_text(text)

# Update the initial scaffold helper only. Do not run the generator over reviewed dist.
p=site/'build_preview.py';text=p.read_text();start=text.index("def figure(cls=''):");end=text.index('\ndef link(',start)
helper='''PHOTO_CONTENT = '''+repr(photos)+'''

def figure(cls=''):
 key='school' if cls=='school-art' else 'home'
 photo=PHOTO_CONTENT[key]
 credit='Polish Abroad on Facebook' if LANG=='en' else 'Polish Abroad na Facebooku'
 return '<!-- wp:image '+json.dumps({'className':cls,'sizeSlug':'full','linkDestination':'none'})+' --><figure class="wp-block-image size-full '+cls+'"><img src="/assets/'+photo['file']+'" alt="'+html.escape(photo['alt'][LANG],quote=True)+'"/><figcaption class="wp-element-caption">'+photo['caption'][LANG]+' <a href="https://www.facebook.com/polishabroadNI/">'+credit+'</a>.</figcaption></figure><!-- /wp:image -->'
'''
text=text[:start]+helper+text[end:];p.write_text(text)

build=site/'wordpress/build-demo.py';text=build.read_text()
text=text.replace("'community-illustration.png'","'community-achievement.jpg','school-creative-work.jpg','photo-provenance.json'")
text=text.replace("'content_records':len(json.loads((assets/'site-content.json').read_text())['pages']),","'content_records':len(json.loads((assets/'site-content.json').read_text())['pages']),\n    'photo_assets':{record['file']:{'bytes':record['bytes'],'sha256':record['sha256']} for record in json.loads((assets/'photo-provenance.json').read_text())['files']},")
build.write_text(text)
for legacy in [assets/'community-illustration.png',site/'wordpress/polish-abroad-demo/assets/community-illustration.png']:
 assert legacy.exists(),str(legacy)
 legacy.unlink()
print(json.dumps({'updated_pages':updated,'source_post':provenance['postUrl'],'photos':provenance['files']},ensure_ascii=False,indent=2))
