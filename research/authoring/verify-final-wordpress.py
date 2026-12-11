from pathlib import Path
import hashlib,json,os,re,subprocess,threading,queue,time
import urllib.request,urllib.parse,urllib.error,http.cookiejar

class Response:
    def __init__(self, response):
        self.status_code=response.code
        self.url=response.url
        self.text=response.read().decode('utf-8','replace')
    def json(self): return json.loads(self.text)
class HttpSession:
    def __init__(self):
        self.opener=urllib.request.build_opener(urllib.request.ProxyHandler({}),urllib.request.HTTPCookieProcessor(http.cookiejar.CookieJar()))
    def request(self,method,url,**kwargs):
        if kwargs.get('params'):url+='?'+urllib.parse.urlencode(kwargs['params'])
        headers=dict(kwargs.get('headers',{}));body=None
        if 'data' in kwargs:
            body=urllib.parse.urlencode(kwargs['data']).encode();headers['Content-Type']='application/x-www-form-urlencoded'
        if 'json' in kwargs:
            body=json.dumps(kwargs['json']).encode();headers['Content-Type']='application/json'
        request=urllib.request.Request(url,data=body,headers=headers,method=method)
        try:
            with self.opener.open(request,timeout=kwargs.get('timeout',45)) as response:return Response(response)
        except urllib.error.HTTPError as response:return Response(response)
    def get(self,url,**kwargs):return self.request('GET',url,**kwargs)
    def post(self,url,**kwargs):return self.request('POST',url,**kwargs)
    def delete(self,url,**kwargs):return self.request('DELETE',url,**kwargs)

ROOT=Path('/workspace/scratch/5eee400842cb/research')
BUNDLE=Path('/workspace/sites/polish-abroad-concept/dist/demo/wordpress-playground.zip')
CLI=ROOT/'playground-test-runtime/node_modules/.bin/wp-playground-cli'
BASE='http://127.0.0.1:9448'
proof={'bundle_sha256':hashlib.sha256(BUNDLE.read_bytes()).hexdigest(),'checks':[]}
messages=queue.Queue()
process=subprocess.Popen([str(CLI),'server','--blueprint',str(BUNDLE),'--php','8.3','--wp','7.2','--port','9448','--workers','6','--verbosity','normal'],stdout=subprocess.PIPE,stderr=subprocess.STDOUT,text=True,bufsize=1)
def reader():
    for line in process.stdout:
        messages.put(line)
threading.Thread(target=reader,daemon=True).start()
def check(condition,name,detail=None):
    if not condition: raise AssertionError(name+': '+str(detail))
    proof['checks'].append({'check':name,'passed':True,**({'detail':detail} if detail is not None else {})})
def session():
    return HttpSession()
anon=session()
try:
    end=time.monotonic()+200
    ready=False
    while time.monotonic()<end:
        try: line=messages.get(timeout=5)
        except queue.Empty:
            if process.poll() is not None: raise RuntimeError('Playground exited before readiness')
            continue
        if 'Ready!' in line:
            print('Native WordPress ready; checking public routes and native permissions.',flush=True);ready=True;break
        if 'Fatal error' in line or line.startswith('Error:'): raise RuntimeError(line)
    if not ready: raise TimeoutError('WordPress did not start')

    paths=[('/en/','en-GB','A place to belong.'),('/pl/','pl-PL','Miejsce'),('/en/about/','en-GB',None),('/pl/o-nas/','pl-PL',None),('/en/news/','en-GB','A new chapter online'),('/pl/aktualnosci/','pl-PL','Nowy rozdział'),('/en/events/','en-GB','Community meet-up'),('/pl/wydarzenia/','pl-PL','Spotkanie społeczności'),('/en/contact/','en-GB','Demonstration form'),('/pl/kontakt/','pl-PL','Formularz demonstracyjny')]
    route_results=[]
    for path,language,term in paths:
        response=anon.get(BASE+path,timeout=45)
        check(response.status_code==200,'Public route '+path,{'status':response.status_code})
        match=re.search(r'<html\b[^>]*\blang="([^"]+)"',response.text)
        check(match and match.group(1).lower()==language.lower(),'Correct HTML language '+path,match.group(1) if match else None)
        if term: check(term in response.text,'Expected native content '+path,term)
        check('Fatal error' not in response.text,'No PHP fatal '+path)
        check('/assets/harbour' not in response.text and 'harbour-studio.css' not in response.text,'No Harbour presentation '+path)
        route_results.append({'path':path,'status':response.status_code,'language':match.group(1)})
    proof['routes']=route_results
    about=anon.get(BASE+'/en/about/',timeout=45).text
    check(bool(re.search(r'class="language-switch"[^>]*href="[^"]*/pl/o-nas/"',about)),'English About switches to exact Polish About')
    contact=anon.get(BASE+'/en/contact/',timeout=45).text
    check('data-demo-submit' in contact and 'type="button" data-demo-submit' in contact,'Contact test has no submit action')
    check('name="name"' not in contact and 'name="email"' not in contact,'Demo inputs have no submitted names')

    def login(login,password):
        s=session();response=s.get(BASE+'/wp-login.php',timeout=45)
        check(response.status_code==200,'Native login screen '+login)
        response=s.post(BASE+'/wp-login.php',data={'log':login,'pwd':password,'wp-submit':'Log In','redirect_to':BASE+'/wp-admin/','testcookie':'1'},timeout=45)
        check('/wp-admin/' in response.url and 'id="login_error"' not in response.text,'Native password login '+login)
        return s,response

    admin,admin_home=login('pa_admin','Demo-PA-Admin-2026!')
    editor,editor_home=login('pa_editor','Demo-PA-Editor-2026!')
    check('id="dashboard_primary"' not in admin_home.text,'External WordPress RSS dashboard widget removed')
    check('Polish Abroad — start here' in admin_home.text,'Client getting-started dashboard widget present')
    login_html=anon.get(BASE+'/wp-login.php',timeout=45).text
    check('Sign in as <strong>pa_admin</strong> or <strong>pa_editor</strong>' in login_html,'Named demo login guidance present')
    (ROOT/'native-login-proof.html').write_text(login_html)
    check(admin.get(BASE+'/wp-admin/options-general.php',timeout=45).status_code==200,'Administrator can open settings')
    for path in ['/wp-admin/options-general.php','/wp-admin/plugins.php','/wp-admin/user-new.php']:
        response=editor.get(BASE+path,timeout=45)
        check(response.status_code==403,'Editor denied '+path,response.status_code)
    check(editor.get(BASE+'/wp-admin/edit.php?post_type=page',timeout=45).status_code==200,'Editor can open native Pages')
    check(editor.get(BASE+'/wp-admin/edit.php?post_type=pa_event',timeout=45).status_code==200,'Editor can open native Events')

    public_pages=anon.get(BASE+'/wp-json/wp/v2/pages?per_page=100',timeout=45).json()
    check(len(public_pages)==20,'Only reviewed bilingual Pages remain',len(public_pages))
    public_posts=anon.get(BASE+'/wp-json/wp/v2/posts?per_page=100',timeout=45).json()
    check(len(public_posts)==2,'Only reviewed bilingual News posts remain',len(public_posts))
    public_comments=anon.get(BASE+'/wp-json/wp/v2/comments?per_page=100',timeout=45).json()
    check(len(public_comments)==0,'Untouched default WordPress comment removed with its stock post',len(public_comments))
    about_post=next(row for row in public_pages if row['slug']=='about')
    edit_html=editor.get(BASE+'/wp-admin/post.php',params={'post':about_post['id'],'action':'edit'},timeout=45).text
    nonce=None
    for pattern in [r'createNonceMiddleware\(\s*["\x27]([a-z0-9]+)["\x27]\s*\)',r'"nonce"\s*:\s*"([a-z0-9]+)"']:
        m=re.search(pattern,edit_html)
        if m: nonce=m.group(1);break
    check(nonce is not None,'Native editor REST nonce available')
    headers={'X-WP-Nonce':nonce}
    detail=editor.get(BASE+'/wp-json/wp/v2/pages/'+str(about_post['id']),params={'context':'edit'},headers=headers,timeout=45)
    check(detail.status_code==200,'Editor REST read with native cookie and nonce',detail.status_code)
    original=detail.json()['content']['raw']
    marker='Native editing verified in isolated test.'
    update=editor.post(BASE+'/wp-json/wp/v2/pages/'+str(about_post['id']),headers=headers,json={'content':original+'<!-- wp:paragraph --><p>'+marker+'</p><!-- /wp:paragraph -->'},timeout=45)
    check(update.status_code==200,'Editor saves native block content',update.status_code)
    rendered=anon.get(about_post['link'],timeout=45).text
    check(marker in rendered,'Content edit persists in separate public request')
    restored=editor.post(BASE+'/wp-json/wp/v2/pages/'+str(about_post['id']),headers=headers,json={'content':original},timeout=45)
    check(restored.status_code==200,'Native content restored after check')

    event_payload={'title':'Disposable event editing check','status':'draft','content':'<!-- wp:paragraph --><p>Verification only.</p><!-- /wp:paragraph -->','meta':{'_pa_event_start_utc':int(time.time())+86400,'_pa_event_end_utc':int(time.time())+90000,'_pa_event_venue':'Synthetic verification venue'}}
    created=editor.post(BASE+'/wp-json/wp/v2/pa-events',headers=headers,json=event_payload,timeout=45)
    check(created.status_code==201,'Editor creates native Event draft with structured metadata',created.status_code)
    event=created.json()
    check(event['meta']['_pa_event_venue']=='Synthetic verification venue','Event venue persists')
    check(event['meta']['_pa_event_start_utc']==event_payload['meta']['_pa_event_start_utc'],'Event UTC timestamp persists')
    private=anon.get(BASE+'/wp-json/wp/v2/pa-events/'+str(event['id']),timeout=45)
    check(private.status_code in [401,403],'Unpublished event inaccessible anonymously',private.status_code)
    deleted=editor.delete(BASE+'/wp-json/wp/v2/pa-events/'+str(event['id']),headers=headers,timeout=45)
    check(deleted.status_code==200,'Editor can trash own synthetic Event')
    proof['status']='PASS'
    proof['boundary']='Native HTTP, WordPress cookie/password, REST nonce, roles, EN/PL routes, real content persistence and structured event draft verified. Browser visual/Gutenberg validity/accessibility testing belongs to the managed browser session. No production mail, host, forms or client translation approval inferred.'
    print(json.dumps({'status':'PASS','checks':len(proof['checks']),'routes':len(route_results),'bundle_sha256':proof['bundle_sha256']}),flush=True)
except Exception as error:
    proof['status']='FAIL';proof['error']=str(error)
    print(json.dumps({'status':'FAIL','error':str(error),'checks_completed':len(proof['checks'])}),flush=True)
    raise
finally:
    (ROOT/'native-final-wordpress-receipt.json').write_text(json.dumps(proof,ensure_ascii=False,indent=2))
    process.terminate()
    try:process.wait(timeout=10)
    except subprocess.TimeoutExpired:process.kill()
