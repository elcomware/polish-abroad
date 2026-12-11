from pathlib import Path
import json,html
site=Path('/workspace/sites/polish-abroad-concept')
model=json.loads((site/'dist/assets/site-navigation.json').read_text())
data=json.loads((site/'dist/assets/site-content.json').read_text())
routes=data['routes']
out=site/'wordpress/polish-abroad-demo/parts'
def block(name,attrs={},body=None):
 prefix='<!-- wp:'+name+((' '+json.dumps(attrs,ensure_ascii=False,separators=(',',':'))) if attrs else '')
 return prefix+' /-->' if body is None else prefix+' -->'+body+'<!-- /wp:'+name+' -->'
def group(body,cls):return block('group',{'className':cls,'layout':{'type':'default'}},'<div class="wp-block-group '+cls+'">'+body+'</div>')
def para(body,cls=''):return block('paragraph',{'className':cls} if cls else {},'<p'+(' class="'+cls+'"' if cls else '')+'>'+body+'</p>')
def heading(text):return block('heading',{},'<h2 class="wp-block-heading">'+html.escape(text)+'</h2>')
def link(label,key,lang,anchor=''):
 href=routes[key][lang]+('#'+anchor if anchor else '')
 return '<a href="'+html.escape(href,quote=True)+'">'+html.escape(label)+'</a>'
def nav_entry(entry,lang):
 d={k:v for k,v in entry.items() if k not in ['page','anchor','links']}
 if 'page' in entry:d['url']=routes[entry['page']][lang]+('#'+entry['anchor'] if entry.get('anchor') else '')
 if 'links'in entry:d['links']=[nav_entry(x,lang) for x in entry['links']]
 return d
for lang in ['en','pl']:
 pl=lang=='pl';row=model['languages'][lang]
 logo=block('site-logo',{'width':160})
 nav=block('elcomware/mega-navigation',{'menu':[nav_entry(x,lang) for x in row['menu']],'label':row['label'],'hover':False})
 header=group(logo+nav+block('polish-abroad/language-switch'),'pa-header-inner')
 (out/f'header-{lang}.html').write_text(header+'\n')
 skip=para('<a class="skip-link" href="#main">'+('Przejdź do treści' if pl else 'Skip to content')+'</a>','pa-skip')
 band=group(para('KONCEPCJA STRONY ELCOMWARE' if pl else 'ELCOMWARE DESIGN CONCEPT','pa-review-label')+para('<a href="/review/">'+('Przegląd i demo WordPress' if pl else 'Review & WordPress demo')+'</a>'),'pa-review-band')
 (out/f'review-band-{lang}.html').write_text(skip+band+'\n')
 shortcut_items=[('school','Szkoła sobotnia' if pl else 'Saturday School'),('events','Wydarzenia' if pl else 'Events'),('involved','Wolontariat' if pl else 'Volunteer'),('contact','Kontakt' if pl else 'Contact')]
 links=group(''.join(para(link(label,key,lang)) for key,label in shortcut_items),'pa-shortcut-links')
 detail=block('details',{'className':'pa-shortcuts','showContent':True},'<details class="wp-block-details pa-shortcuts" open><summary>'+('Przydatne linki' if pl else 'Useful links')+'</summary>'+links+'</details>')
 shortcuts=group(group(detail,'container'),'pa-shortcuts-wrap')
 identity=group(logo+para('Łączymy dziedzictwo, społeczność i możliwości.' if pl else 'Connecting heritage, community and opportunity.')+para('Derry/Londonderry<br>'+('Irlandia Północna' if pl else 'Northern Ireland')),'pa-footer-identity')
 explore=group(heading('Odkrywaj' if pl else 'Explore')+''.join(para(link(label,key,lang)) for key,label in [('about','O nas' if pl else 'About us'),('school','Szkoła sobotnia' if pl else 'Saturday School'),('projects','Nasze działania' if pl else 'Our work'),('news','Aktualności' if pl else 'News'),('events','Wydarzenia' if pl else 'Events')]),'pa-footer-nav')
 contact=group(heading('Bądźmy w kontakcie' if pl else 'Stay connected')+para('<a href="mailto:info@polishabroad.co.uk">info@polishabroad.co.uk</a>')+para('<a href="https://www.facebook.com/polishabroadNI/">'+('Polish Abroad na Facebooku' if pl else 'Polish Abroad on Facebook')+'</a>')+para(link('Zostań wolontariuszem' if pl else 'Volunteer with us','involved',lang)),'pa-footer-contact')
 legal=group(para(link('Prywatność i pliki cookie' if pl else 'Privacy & cookies','privacy',lang))+para(link('Dostępność' if pl else 'Accessibility','accessibility',lang)),'pa-footer-legal')
 base=group(para('© Polish Abroad 2026. '+('Koncepcja projektu: Elcomware.' if pl else 'Design concept by Elcomware.'))+legal,'pa-footer-base')
 body=group(group(identity+explore+contact,'pa-footer-grid')+base,'container pa-footer-body')
 top=para('<a href="#canopy-top">'+('Do góry' if pl else 'Back to top')+'</a>','canopy-back-top')
 (out/f'footer-{lang}.html').write_text(shortcuts+body+top+'\n')
print('Six native block parts generated from the shared navigation model.')
