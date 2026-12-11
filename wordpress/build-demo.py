"""Build the native WordPress proposal demo from reviewed preview content.

The only passwords here are published isolated-demo credentials. The bundle
does not contain production credentials, the Studio installer or preset photos.
"""
from pathlib import Path
from zipfile import ZipFile, ZIP_DEFLATED
import hashlib
import json
import shutil

root=Path(__file__).resolve().parent
site=root.parent
assets=site/'dist'/'assets'
theme=root/'polish-abroad-demo'
plugin=root/'polish-abroad-content'
out=site/'dist'/'demo'
out.mkdir(parents=True,exist_ok=True)
(theme/'parts').mkdir(exist_ok=True)
(theme/'assets').mkdir(exist_ok=True)
for name in ['site.css','site.js','polish-abroad-logo.png','community-achievement.jpg','school-creative-work.jpg','photo-provenance.json','site-content.json','site-navigation.json','preset-shell.css','content-refinement.css','home-refinement.css']:
    shutil.copyfile(assets/name,theme/'assets'/name)
# Native block template parts are owned in wordpress/polish-abroad-demo/parts.
# Do not replace them with the obsolete static HTML snippet files.

def zipped_directory(path):
    from io import BytesIO
    stream=BytesIO()
    with ZipFile(stream,'w',ZIP_DEFLATED) as z:
        for file in sorted(path.rglob('*')):
            if file.is_file():
                z.writestr(path.name+'/'+file.relative_to(path).as_posix(),file.read_bytes())
    return stream.getvalue()

packages={
    'elcomware-base-0.5.0.zip':(root/'vendor'/'elcomware-base-0.5.0.zip').read_bytes(),
    'elcomware-site-features-0.5.0.zip':(root/'vendor'/'elcomware-site-features-0.5.0.zip').read_bytes(),
    'polish-abroad-content.zip':zipped_directory(plugin),
    'polish-abroad-demo.zip':zipped_directory(theme),
}
expected={
    'elcomware-base-0.5.0.zip':'1690fa52a110cfb84d96c03fe555c926dca155385646cce247f35df3acdd8479',
    'elcomware-site-features-0.5.0.zip':'4c3aac8469dc4d530b7e5b4a7be4ed3d8d2e7e88a9c4271a5a1e422826fdf368',
}
for name,digest in expected.items():
    if hashlib.sha256(packages[name]).hexdigest()!=digest: raise ValueError('Retained package digest changed: '+name)

# Copy only the unchanged retained frontend modules needed by the static review.
# All are extracted from the checksum-verified vendored 0.5.0 packages above.
from io import BytesIO
shared_assets={}
for package,member,name in [
    ('elcomware-site-features-0.5.0.zip','elcomware-site-features/modules/navigation/style.css','elcomware-navigation.css'),
    ('elcomware-site-features-0.5.0.zip','elcomware-site-features/modules/navigation/view.js','elcomware-navigation.js'),
    ('elcomware-base-0.5.0.zip','elcomware-base/assets/back-to-top.js','elcomware-back-to-top.js'),
    ('elcomware-base-0.5.0.zip','elcomware-base/assets/alderbridge-desk.js','alderbridge-desk.js'),
]:
    with ZipFile(BytesIO(packages[package])) as archive: content=archive.read(member)
    (assets/name).write_bytes(content)
    shared_assets[name]={'bytes':len(content),'sha256':hashlib.sha256(content).hexdigest(),'source_package':package,'source_path':member}
for path,name in [(theme/'style.css','wordpress-theme.css'),(theme/'assets/demo-forms.js','demo-forms.js')]:
    shutil.copyfile(path,assets/name)
with ZipFile(BytesIO(packages['elcomware-site-features-0.5.0.zip'])) as archive:
    license_name=next(name for name in archive.namelist() if name.endswith('/LICENSE.txt'))
    (assets/'elcomware-runtime-LICENSE.txt').write_bytes(archive.read(license_name))

setup=(root/'setup-demo.php').read_text()
for key,value in {
    'ADMIN_LOGIN':'pa_admin','ADMIN_PASSWORD':'Demo-PA-Admin-2026!',
    'EDITOR_LOGIN':'pa_editor','EDITOR_PASSWORD':'Demo-PA-Editor-2026!',
}.items():
    setup=setup.replace('__'+key+'__',value)

def install(kind,name):
    return {'step':'install'+kind,('themeData' if kind=='Theme' else 'pluginData'):{'resource':'bundled','path':'/'+name},'options':{'activate':True}}

blueprint={
    '$schema':'https://playground.wordpress.net/blueprint-schema.json',
    'meta':{'title':'Polish Abroad — native WordPress demonstration','author':'elcomware','description':'A bilingual proposal sample with separate native administrator/editor accounts. No actual charity forms, email delivery or production data.'},
    'preferredVersions':{'php':'8.3','wp':'7.2'},
    'landingPage':'/wp-login.php','login':False,
    'constants':{'PA_DEMO_SANDBOX':True,'WP_ENVIRONMENT_TYPE':'local','DISALLOW_FILE_EDIT':True,'AUTOMATIC_UPDATER_DISABLED':True,'DISABLE_WP_CRON':True},
    'steps':[
        install('Theme','elcomware-base-0.5.0.zip'),
        install('Plugin','elcomware-site-features-0.5.0.zip'),
        install('Plugin','polish-abroad-content.zip'),
        {'step':'runPHP','code':setup},
        install('Theme','polish-abroad-demo.zip'),
        {'step':'runPHP','code':(root/'seed-demo.php').read_text()},
    ],
}
encoded=(json.dumps(blueprint,ensure_ascii=False,indent=2)+'\n').encode()
(out/'blueprint.json').write_bytes(encoded)
for name,content in packages.items(): (out/name).write_bytes(content)
with ZipFile(out/'wordpress-playground.zip','w',ZIP_DEFLATED) as z:
    z.writestr('blueprint.json',encoded)
    for name,content in packages.items(): z.writestr(name,content)
manifest={
    'source_commit':'9c268a9c4f448c6b89cc03110a240ba5cfc83870',
    'wordpress':'7.2','php':'8.3','studio_included':False,
    'shared_runtime_assets':shared_assets,
    'files':{name:{'bytes':len(content),'sha256':hashlib.sha256(content).hexdigest()} for name,content in packages.items()},
    'content_records':len(json.loads((assets/'site-content.json').read_text())['pages']),
    'photo_assets':{record['file']:{'bytes':record['bytes'],'sha256':record['sha256']} for record in json.loads((assets/'photo-provenance.json').read_text())['files']},
    'bundle_sha256':hashlib.sha256((out/'wordpress-playground.zip').read_bytes()).hexdigest(),
}
(out/'build-manifest.json').write_text(json.dumps(manifest,indent=2)+'\n')
print(json.dumps({'bundle':str(out/'wordpress-playground.zip'),'bytes':(out/'wordpress-playground.zip').stat().st_size,'sha256':manifest['bundle_sha256']}))
