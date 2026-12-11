"""Focused photo-only acceptance for exact bundled WordPress proposal assets."""
from pathlib import Path
from zipfile import ZipFile
from io import BytesIO
from html import unescape
import hashlib,json,queue,re,subprocess,threading,time,urllib.request

ROOT=Path('/workspace/scratch/5eee400842cb/research')
SITE=Path('/workspace/sites/polish-abroad-concept')
BUNDLE=SITE/'dist/demo/wordpress-playground.zip'
BASE='http://127.0.0.1:9449'
CLI=ROOT/'playground-test-runtime/node_modules/.bin/wp-playground-cli'
PROVENANCE=json.loads((SITE/'dist/assets/photo-provenance.json').read_text())
EXPECTED={x['file']:x for x in PROVENANCE['files']}
proof={'scope':'Photo-only v2 change; original 77-check native receipt retained separately. No role, editing, mail or hosting claims added.','bundle_sha256':hashlib.sha256(BUNDLE.read_bytes()).hexdigest(),'bundle_bytes':BUNDLE.stat().st_size,'checks':[],'routes':[]}
def check(condition,name,detail=None):
    if not condition:raise AssertionError(name+': '+str(detail))
    proof['checks'].append({'check':name,'passed':True,**({'detail':detail} if detail is not None else {})})
def digest(data):return hashlib.sha256(data).hexdigest()
opener=urllib.request.build_opener(urllib.request.ProxyHandler({}))
def fetch(url):
    with opener.open(url,timeout=45) as response:return response.status,response.headers,response.read()
process=None
try:
    with ZipFile(BUNDLE) as bundle:
        with ZipFile(BytesIO(bundle.read('polish-abroad-demo.zip'))) as theme:
            for name,record in EXPECTED.items():
                data=theme.read('polish-abroad-demo/assets/'+name)
                check(digest(data)==record['sha256'],'Theme contains unaltered source JPEG '+name,{'bytes':len(data),'sha256':digest(data),'dimensions':[record['width'],record['height']]})
                check(data==(SITE/'dist/assets'/name).read_bytes(),'Static and native image bytes match '+name)
                check(data==(Path('/workspace/shared/polish-abroad-photos')/name).read_bytes(),'Supplied photograph bytes preserved '+name)
            check(not any('community-illustration' in n for n in theme.namelist()),'Generated illustration absent from theme archive')
            text_members=[n for n in theme.namelist() if n.endswith(('.json','.html','.css','.js','.php','.md'))]
            check(all(b'community-illustration' not in theme.read(n) for n in text_members),'Generated illustration references absent from native archive')
            check(json.loads(theme.read('polish-abroad-demo/assets/photo-provenance.json'))==PROVENANCE,'Native provenance matches static provenance')
    check(not (SITE/'dist/assets/community-illustration.png').exists(),'Generated illustration removed from static assets')
    check(not (SITE/'wordpress/polish-abroad-demo/assets/community-illustration.png').exists(),'Generated illustration removed from child theme source')
    check('fbcdn' not in json.dumps(PROVENANCE).lower() and '__cft__' not in json.dumps(PROVENANCE),'Photo provenance contains stable source URLs only')
    manifest=json.loads((SITE/'dist/demo/build-manifest.json').read_text())
    check(manifest['bundle_sha256']==proof['bundle_sha256'],'Manifest identifies exact tested bundle')
    messages=queue.Queue()
    process=subprocess.Popen([str(CLI),'server','--blueprint',str(BUNDLE),'--php','8.3','--wp','7.2','--port','9449','--workers','6','--verbosity','normal'],stdout=subprocess.PIPE,stderr=subprocess.STDOUT,text=True,bufsize=1)
    def reader():
        for line in process.stdout:messages.put(line)
    threading.Thread(target=reader,daemon=True).start()
    ready=False;end=time.monotonic()+200
    while time.monotonic()<end:
        try:line=messages.get(timeout=5)
        except queue.Empty:
            if process.poll() is not None:raise RuntimeError('Playground exited before readiness')
            continue
        if 'Ready!' in line:ready=True;print('Native WordPress ready; checking four photograph routes.',flush=True);break
        if 'Fatal error' in line or line.startswith('Error:'):raise RuntimeError(line)
    if not ready:raise TimeoutError('WordPress startup exceeded 200 seconds')
    routes=[
      ('/en/','en-GB','community-achievement.jpg','A family celebrating a pupil’s achievement, in a photograph shared by Polish Abroad.','From Polish Abroad’s community.'),
      ('/pl/','pl-PL','community-achievement.jpg','Rodzina świętująca sukces ucznia na zdjęciu udostępnionym przez Polish Abroad.','Z życia społeczności Polish Abroad.'),
      ('/en/saturday-school/','en-GB','school-creative-work.jpg','A handmade Christmas card shared by Polish Abroad Saturday School.','Saturday School creativity.'),
      ('/pl/szkola-sobotnia/','pl-PL','school-creative-work.jpg','Ręcznie wykonana kartka bożonarodzeniowa udostępniona przez szkołę sobotnią Polish Abroad.','Twórczość uczniów szkoły sobotniej.')
    ]
    for path,lang,name,alt,caption in routes:
        status,headers,data=fetch(BASE+path);text=data.decode('utf-8')
        check(status==200,'Native photograph route '+path,status)
        m=re.search(r'<html\b[^>]*\blang="([^"]+)"',text)
        check(m and m.group(1).lower()==lang.lower(),'Correct HTML language '+path,m.group(1) if m else None)
        m=re.search(r'<img\b[^>]*src="([^"]*'+re.escape(name)+r')"[^>]*alt="([^"]*)"[^>]*>',text)
        check(m is not None,'Native photograph tag '+path,name)
        src=unescape(m.group(1));actual_alt=unescape(m.group(2))
        check(actual_alt==alt,'Translated photograph alt '+path,actual_alt)
        check(caption in text and 'href="https://www.facebook.com/polishabroadNI/"' in text,'Context caption and Facebook credit '+path)
        check('/wp-content/themes/polish-abroad-demo/assets/'+name in src,'Native theme asset URL '+path,src)
        a_status,a_headers,a_data=fetch(src)
        check(a_status==200 and a_headers.get('Content-Type','').startswith('image/jpeg'),'Native JPEG delivered '+path,{'status':a_status,'content_type':a_headers.get('Content-Type')})
        check(digest(a_data)==EXPECTED[name]['sha256'],'Native response preserves original image bytes '+path,digest(a_data))
        check('community-illustration' not in text and 'Concept illustration' not in text and 'Ilustracja koncepcyjna' not in text,'No generated artwork on updated native route '+path)
        proof['routes'].append({'path':path,'language':lang,'image':name,'image_sha256':digest(a_data),'alt':alt})
    proof['status']='PASS'
    print(json.dumps({'status':'PASS','checks':len(proof['checks']),'routes':len(proof['routes']),'bundle_bytes':proof['bundle_bytes'],'bundle_sha256':proof['bundle_sha256']}),flush=True)
except Exception as error:
    proof['status']='FAIL';proof['error']=str(error);print(json.dumps({'status':'FAIL','error':str(error),'checks_completed':len(proof['checks'])}),flush=True);raise
finally:
    (ROOT/'native-photo-wordpress-receipt.json').write_text(json.dumps(proof,ensure_ascii=False,indent=2)+'\n')
    if process:
        process.terminate()
        try:process.wait(timeout=10)
        except subprocess.TimeoutExpired:process.kill()
