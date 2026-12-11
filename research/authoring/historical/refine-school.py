from pathlib import Path
import json, re, html
root=Path('/workspace/sites/polish-abroad-concept')
data=json.loads((root/'dist/assets/site-content.json').read_text())

def block(name,attrs,content):
    return '<!-- wp:'+name+(' '+json.dumps(attrs,ensure_ascii=False,separators=(',',':')) if attrs else '')+' -->'+content+'<!-- /wp:'+name+' -->'
def group(content,cls,anchor=None,tag='div'):
    a={'className':cls,'layout':{'type':'default'}}
    if anchor:a['anchor']=anchor
    if tag!='div':a['tagName']=tag
    return block('group',a,'<'+tag+' class="wp-block-group '+cls+'"'+(' id="'+anchor+'"' if anchor else '')+'>'+content+'</'+tag+'>')
def heading(text,level=2,cls='',anchor=None):
    a={'level':level}
    if cls:a['className']=cls
    if anchor:a['anchor']=anchor
    return block('heading',a,'<h'+str(level)+' class="wp-block-heading'+(' '+cls if cls else '')+'"'+(' id="'+anchor+'"' if anchor else '')+'>'+text+'</h'+str(level)+'>')
def p(text,cls=''):
    return block('paragraph',{'className':cls} if cls else {},'<p'+(' class="'+cls+'"' if cls else '')+'>'+text+'</p>')
def link(text,url,cls='alderbridge-desk-route'):
    return p('<a href="'+html.escape(url,quote=True)+'">'+text+'</a>',cls)
def button(text,url):
    return block('buttons',{},'<div class="wp-block-buttons">'+block('button',{},'<div class="wp-block-button"><a class="wp-block-button__link wp-element-button" href="'+url+'">'+text+'</a></div>')+'</div>')
copy={
'en':{
'eyebrow':'POLISH ABROAD SATURDAY SCHOOL','title':'Language, heritage<br>and a sense of belonging.',
'lead':'Polish Abroad Saturday School connects children and young people with Polish language and culture.',
'desklabel':'THE SCHOOL DESK','desktitle':'What brings you here?',
'new':'New families','current':'Current families',
'newintro':'Find a starting point for your family.', 'currentintro':'Keep connected with school and community life.',
'learninglink':'Discover the learning','joininglink':'Ask about joining','contactlink':'Contact the school team',
'newslink':'Read our updates','eventslink':'Explore community events','parentslink':'Information for parents and carers',
'learningtitle':'A welcoming place to learn','learningbody':'Our Saturday School is one of Polish Abroad’s core activities. It brings language learning, cultural understanding and community connections together.',
'joiningtitle':'Information for families','joiningbody':'Ask the school team about current classes, age groups, places, fees, dates and the enrolment process. These details will be confirmed before the new website launches.',
'parentstitle':'For parents and carers','parentsbody':'The planned school section brings class information, school updates, useful documents and enrolment guidance into one clear place. Enquiries will ask for a parent or carer’s contact details only; this demonstration does not collect children’s information.',
'contact':'/contact/','news':'/news/','events':'/events/'},
'pl':{
'eyebrow':'POLSKA SZKOŁA SOBOTNIA POLISH ABROAD','title':'Język, dziedzictwo<br>i poczucie przynależności.',
'lead':'Szkoła sobotnia Polish Abroad łączy dzieci i młodzież z językiem i kulturą polską.',
'desklabel':'INFORMACJE SZKOLNE','desktitle':'W czym możemy pomóc?',
'new':'Nowe rodziny','current':'Obecne rodziny',
'newintro':'Znajdź dobry punkt wyjścia dla swojej rodziny.','currentintro':'Bądź na bieżąco z życiem szkoły i społeczności.',
'learninglink':'Poznaj naszą szkołę','joininglink':'Zapytaj o dołączenie','contactlink':'Skontaktuj się ze szkołą',
'newslink':'Przeczytaj aktualności','eventslink':'Zobacz wydarzenia','parentslink':'Informacje dla rodziców i opiekunów',
'learningtitle':'Przyjazne miejsce do nauki','learningbody':'Szkoła sobotnia jest jednym z głównych działań Polish Abroad. Łączy naukę języka, poznawanie kultury i budowanie więzi w społeczności.',
'joiningtitle':'Informacje dla rodzin','joiningbody':'Zapytaj zespół szkoły o aktualne zajęcia, grupy wiekowe, wolne miejsca, opłaty, terminy i sposób zapisów. Szczegóły zostaną potwierdzone przed uruchomieniem nowej strony.',
'parentstitle':'Dla rodziców i opiekunów','parentsbody':'Planowana sekcja szkolna zgromadzi informacje o zajęciach, aktualności, przydatne dokumenty i wskazówki dotyczące zapisów. Zapytania będą wymagały wyłącznie danych kontaktowych rodzica lub opiekuna. Ta demonstracja nie zbiera danych dzieci.',
'contact':'/pl/kontakt/','news':'/pl/aktualnosci/','events':'/pl/wydarzenia/'}
}
for lang,c in copy.items():
    row=next(x for x in data['pages'] if x['key']=='school' and x['lang']==lang)
    photo=re.search(r'<!-- wp:image\b.*?<!-- /wp:image -->',row['content'],re.S).group(0)
    new=group(heading(c['new'],3)+p(c['newintro'],'desk-intro')+link(c['learninglink'],'#learning')+link(c['joininglink'],'#joining')+link(c['contactlink'],c['contact'],'alderbridge-desk-route alderbridge-desk-office'),'alderbridge-desk-audience')
    current=group(heading(c['current'],3)+p(c['currentintro'],'desk-intro')+link(c['newslink'],c['news'])+link(c['eventslink'],c['events'])+link(c['parentslink'],'#parents'),'alderbridge-desk-audience')
    desk=group(p(c['desklabel'],'eyebrow alderbridge-desk-kicker')+heading(c['desktitle'])+new+current,'alderbridge-home-desk pa-school-desk')
    intro=group(p(c['eyebrow'],'eyebrow')+heading(c['title'],1)+p(c['lead'],'lead')+desk,'school-hero-copy')
    hero=group(intro+photo,'container school-hero alderbridge-hero-home')
    learning=group(p('01 / '+('LEARNING' if lang=='en' else 'NAUKA'),'eyebrow')+heading(c['learningtitle'],2,anchor='learning')+p(c['learningbody']),'school-info-card')
    joining=group(p('02 / '+('JOINING' if lang=='en' else 'DOŁĄCZ DO NAS'),'eyebrow')+heading(c['joiningtitle'],2,anchor='joining')+p(c['joiningbody'])+button(c['contactlink'],c['contact']),'school-info-card')
    parents=group(heading(c['parentstitle'],2,anchor='parents')+p(c['parentsbody']),'school-parent-note')
    content=group(hero+group(group(learning+joining,'school-info-grid')+parents,'container school-information'),'pa-school')
    row['content']=content
    Path('/workspace/scratch/5eee400842cb/research/school-refined-'+lang+'.html').write_text(content)
(root/'dist/assets/site-content.json').write_text(json.dumps(data,ensure_ascii=False,indent=2)+'\n')
print('Updated the two School records; all other 22 content records preserved.')
