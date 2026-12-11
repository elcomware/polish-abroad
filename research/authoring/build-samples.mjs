import fs from 'node:fs/promises';
import path from 'node:path';
import { Presentation, PresentationFile } from '@oai/artifact-tool';
import { finalizePresentation, makeSpeakerNotesParagraphs } from '/home/agent/.codex/skills/builtins/presentations/container_tools/artifact_tool_utils.mjs';

const ROOT='/workspace/scratch/5eee400842cb';
const OUT=path.join(ROOT,'output/samples');
const BUILD=path.join(ROOT,'research/sample-build');
const RENDER=path.join(ROOT,'research/sample-renders');
const SKILL='/home/agent/.codex/skills/builtins/presentations';
const PY=process.env.CODEX_PRIMARY_RUNTIME_PYTHON;
const C={ink:'#18323B',red:'#A82036',slate:'#5D7078',line:'#CDD6D8',light:'#EFF3F3',white:'#FFFFFF'};
const FONT='Arial';
const logoBuf=await fs.readFile(path.join(ROOT,'research/polish-abroad-current-logo.png'));
const logo=logoBuf.buffer.slice(logoBuf.byteOffset,logoBuf.byteOffset+logoBuf.byteLength);
const ratio=2126/945;
const sourcePost='https://www.facebook.com/polishabroadNI/posts/pfbid02D1LPe8SR9dA8uGe7psTM1zpNd4heLvJpinunuGusjnMjm7426s5b68ixXDqpNF44l';
async function photoBlob(name){const b=await fs.readFile(path.join(OUT,'assets',name));return b.buffer.slice(b.byteOffset,b.byteOffset+b.byteLength);}
await fs.mkdir(OUT,{recursive:true});await fs.mkdir(BUILD,{recursive:true});

function rect(surface,name,x,y,w,h,fill=C.white,line='none',lw=0){
  return surface.shapes.add({name,geometry:'rect',position:{left:x,top:y,width:w,height:h},fill,line:{style:'solid',fill:line,width:lw}});
}
function tx(surface,name,value,x,y,w,h,size=20,color=C.ink,bold=false,extra={}){
  const s=surface.shapes.add({name,geometry:'textbox',position:{left:x,top:y,width:w,height:h},fill:'none',line:{style:'solid',fill:'none',width:0}});
  s.text=value;s.text.style={typeface:FONT,fontSize:`${size}pt`,color,bold,insets:0,autoFit:'none',verticalAlignment:'top',...extra};return s;
}
function logoAt(surface,x,y,w){return surface.images.add({blob:logo,contentType:'image/png',name:'Existing Polish Abroad logo',alt:'Polish Abroad, existing organisation logo',fit:'contain',position:{left:x,top:y,width:w,height:w/ratio}})}
function photoAt(surface,blob,name,alt,x,y,w,h){return surface.images.add({blob,contentType:'image/jpeg',name,alt,fit:'contain',position:{left:x,top:y,width:w,height:h}})}
function ph(layout,type,index,x,y,w,h,size=20,color=C.ink,bold=false){
  const p=layout.placeholders.add({type,index,geometry:'textbox',position:{left:x,top:y,width:w,height:h},fill:'none',line:{style:'solid',fill:'none',width:0}});
  p.text.style={typeface:FONT,fontSize:`${size}pt`,color,bold,insets:0,autoFit:'none',verticalAlignment:'top'};
  return p;
}
function notes(slide,cues,extraSources=[]){slide.speakerNotes.text=makeSpeakerNotesParagraphs({cues,sources:['Existing logo: https://polishabroad.co.uk/wp-content/uploads/2015/02/www-logo.png','Public email and website: https://polishabroad.co.uk/','All bracketed fields are intentional editable template fields. No future event or unverified statistic is asserted. Polish wording is a draft for review.',...extraSources]})}
function line(surface,x,y,w,color=C.line,lw=1){return rect(surface,'Thin rule',x,y,w,lw,color)}
function titleLayout(p,master,name){
  const l=p.layouts.add(name);l.setParentLayoutId(master.id);
  ph(l,'title',0,56,56,1168,65,32,C.ink,true);ph(l,'subtitle',1,56,133,1168,44,17,C.slate);
  return l;
}
function use(p,l,title,sub){const s=p.slides.add();s.setLayout(l);s.placeholders.getItem('title').text=title;s.placeholders.getItem('subtitle').text=sub;return s;}
function nativeTable(slide,values,x,y,w,h,widths){
  const t=slide.tables.add({rows:values.length,columns:values[0].length,left:x,top:y,width:w,height:h,values,columnWidths:widths});
  t.borders.assign({style:'solid',fill:C.line,width:1});
  t.cells.block({row:0,column:0,rowCount:values.length,columnCount:values[0].length}).assign({textStyle:{typeface:FONT,fontSize:'17pt',color:C.ink},margins:{left:12,right:12,top:12,bottom:12},anchor:'center'});
  for(let r=0;r<values.length;r++)for(let c=0;c<values[0].length;c++){
    const cell=t.getCell(r,c);cell.fill=r===0?C.ink:(r%2===1?C.light:C.white);
    cell.text.style={typeface:FONT,fontSize:'17pt',color:r===0?C.white:C.ink,bold:r===0};
  }
  return t;
}

async function save(p,name,width,height,count,tableSlides=[]){
  const rdir=path.join(RENDER,name);await fs.mkdir(rdir,{recursive:true});
  for(const [i,s] of p.slides.items.entries()){
    const png=await p.export({slide:s,format:'png',scale:1});
    await fs.writeFile(path.join(rdir,`slide-${i+1}.png`),new Uint8Array(await png.arrayBuffer()));
  }
  const candidate=path.join(BUILD,`${name}.candidate.pptx`);await (await PresentationFile.exportPptx(p)).save(candidate);
  const final=path.join(OUT,`${name}.pptx`);
  const result=await finalizePresentation({workspaceDir:ROOT,candidatePath:candidate,finalPath:final,pythonExecutable:PY,
    integrityValidatorPath:path.join(SKILL,'container_tools/inspect_presentation_package_integrity.py'),
    layoutValidatorPath:path.join(SKILL,'container_tools/inspect_presentation_layout_geometry.py'),
    explicitTotalSlideCount:count,
    layoutArgs:['--expected-slide-size-emu',`${Math.round(width*9525)},${Math.round(height*9525)}`,'--validate-bullet-geometry',...(count===8?['--cover-role','cover']:[]),...tableSlides.flatMap(n=>['--require-native-table-slide',String(n)])],
    requiredNativeTableOwnerSlides:tableSlides,
    fontPolicy:{basis:'design',families:[FONT]},verifyArtifactToolImport:true,
    receiptPath:path.join(BUILD,`${name}.validation.json`)});
  console.log(name,JSON.stringify({file:final,result}));
}

async function presentation(){
  const p=Presentation.create({slideSize:{width:1280,height:720}});
  const master=p.masters.add('Polish Abroad body');master.background.fill=C.white;
  logoAt(master,56,637,126);line(master,215,638,1009,C.line,1);
  tx(master,'Sample label','SAMPLE',1130,20,94,22,9,C.red,true,{alignment:'right'});
  tx(master,'Footer contact','info@polishabroad.co.uk',215,657,700,25,10,C.slate);
  const coverMaster=p.masters.add('Polish Abroad cover');coverMaster.background.fill=C.white;logoAt(coverMaster,56,52,230);
  tx(coverMaster,'Sample label','SAMPLE',1130,32,94,22,9,C.red,true,{alignment:'right'});
  line(coverMaster,56,225,1168,C.red,2);
  const cover=p.layouts.add('01 Cover');cover.setParentLayoutId(coverMaster.id);
  ph(cover,'title',0,56,280,1168,110,46,C.ink,true);ph(cover,'subtitle',1,56,405,1168,65,24,C.slate);
  ph(cover,'body',2,56,553,1168,40,17,C.ink);
  let s=use(p,cover,'Community update','Aktualności społeczności');s.placeholders.getItem('body').text='[Reporting period]';
  notes(s,['Introduce the activity or reporting period. Replace the sample subtitle if the presentation serves a different purpose.']);
  const overview=titleLayout(p,master,'02 Two-column overview');
  s=use(p,overview,'Our programme','Nasz program');
  tx(s,'Panel heading','Purpose',56,223,535,42,23,C.ink,true);line(s,56,277,535);
  tx(s,'Purpose body','[Explain the need the activity responds to and the change it aims to support.]',56,302,535,212,21);
  tx(s,'Panel heading','Who can take part',674,223,550,42,23,C.ink,true);line(s,674,277,550);
  tx(s,'Participation body','[State the intended audience, access arrangements and how people can join.]',674,302,550,212,21);
  notes(s,['Use ordinary language. Confirm eligibility and practical arrangements with the programme lead.']);
  const story=titleLayout(p,master,'03 Activity story');
  s=use(p,story,'An activity in focus','Nasze działania');
  photoAt(s,await photoBlob('Community-Achievement.jpg'),'Source community achievement photograph','Adults and children together in the organisation’s public community-achievement photograph.',56,212,309.56,355.33);
  tx(s,'Source photograph caption','Photograph from Polish Abroad’s public update.\nProduction approval and original file required.',56,582,370,42,10,C.slate);
  tx(s,'Panel heading','Community achievement',438,222,786,44,23,C.ink,true);line(s,438,278,786);
  tx(s,'Activity description','Polish Abroad’s public update celebrates Saturday School pupils’ creative work in a Christmas-card competition.\n\n[Add the approved story, date and caption before publication.]',438,300,786,285,21);
  notes(s,['The complete source photograph is shown without cropping or identifying individuals. The source post supplies the activity context. Obtain the approved original and confirm publication/consent arrangements before production use.'],['Photograph and contextual source: '+sourcePost,'Facebook photo ID: 1219477603763997. Source accessed 11 December 2026. Full source record supplied in assets/Photo-Sources.json.']);
  const evidence=titleLayout(p,master,'04 Evidence table');
  s=use(p,evidence,'Results and evidence','Rezultaty i źródła');
  nativeTable(s,[['Measure','Verified result','Evidence'],['Participants','[Count]','[Attendance record]'],['Activities','[Count]','[Activity register]'],['Feedback','[Finding and sample]','[Survey or interviews]']],56,226,1168,303,[330,340,498]);
  tx(s,'Evidence caveat','[Reporting period and counting method]',56,558,1168,33,13,C.slate);
  notes(s,['Use verified figures only. Explain whether participants means unique people or total attendances. Empty fields do not represent zero.']);
  const event=titleLayout(p,master,'05 Event invitation');
  s=use(p,event,'Join us','Dołącz do nas');
  tx(s,'Event name','[Community event name]',56,224,1168,82,32,C.ink,true);
  tx(s,'Event invitation','[A short invitation that explains what participants can expect.]',56,325,1168,84,21);
  line(s,56,429,1168,C.red,2);
  tx(s,'Event date','Date / Data\n[Confirmed date and time]',56,459,350,100,18);
  tx(s,'Event venue','Venue / Miejsce\n[Confirmed venue]',456,459,360,100,18);
  tx(s,'Event access','Access / Dostępność\n[Access information]',866,459,358,100,18);
  notes(s,['Confirm date, venue, access requirements and any booking procedure before publication.']);
  const volunteers=titleLayout(p,master,'06 Volunteer roles');
  s=use(p,volunteers,'Volunteer with us','Zostań wolontariuszem');
  tx(s,'Panel heading','The role',56,223,535,42,23,C.ink,true);line(s,56,277,535);
  tx(s,'Volunteer role','[Role name]\n\n[Tasks and expected time commitment]',56,302,535,235,21);
  tx(s,'Panel heading','Support and next steps',674,223,550,42,23,C.ink,true);line(s,674,277,550);
  tx(s,'Volunteer support','[Training and support offered]\n\n[How to express interest]',674,302,550,235,21);
  notes(s,['Describe a real agreed role. Include relevant safeguarding and screening arrangements only once confirmed.']);
  const actions=titleLayout(p,master,'07 Action table');
  s=use(p,actions,'Next actions','Kolejne działania');
  nativeTable(s,[['Action','Owner','Due'],['[Agreed action]','[Name or role]','[Date]'],['[Agreed action]','[Name or role]','[Date]'],['[Agreed action]','[Name or role]','[Date]']],56,227,1168,302,[600,340,228]);
  tx(s,'Decision note','[Decisions or resources needed]',56,559,1168,33,13,C.slate);
  notes(s,['Agree one accountable owner and a realistic due date for each action.']);
  const contact=titleLayout(p,master,'08 Contact');
  s=use(p,contact,'Stay in touch','Bądźmy w kontakcie');
  tx(s,'Contact email','info@polishabroad.co.uk',56,254,1168,78,32,C.ink,true);
  tx(s,'Contact website','polishabroad.co.uk',56,352,1168,54,24,C.slate);
  line(s,56,441,1168,C.red,2);
  tx(s,'Postal address','[Confirmed postal address]',56,474,1168,65,19,C.slate);
  notes(s,['Confirm the postal address before use. Published email and website are provided.']);
  await save(p,'Presentation',1280,720,8,[4,7]);
}

function sampleMaster(p,name,width,height,logoWidth=170){
  const m=p.masters.add(name);m.background.fill=C.white;
  logoAt(m,48,44,logoWidth);tx(m,'Sample label','SAMPLE',width-160,48,112,25,10,C.red,true,{alignment:'right'});
  line(m,48,height-125,width-96,C.red,2);
  tx(m,'Contact','info@polishabroad.co.uk',48,height-96,width-96,32,14,C.ink);
  tx(m,'Public website','polishabroad.co.uk',48,height-57,width-96,27,12,C.slate);
  return m;
}
async function poster(){
  const width=210/25.4*96,height=297/25.4*96;const p=Presentation.create({slideSize:{width,height}});
  const m=sampleMaster(p,'Polish Abroad A4 event poster',width,height,190);
  const l=p.layouts.add('A4 event invitation');l.setParentLayoutId(m.id);
  ph(l,'title',0,48,248,width-96,157,42,C.ink,true);ph(l,'subtitle',1,48,435,width-96,63,22,C.slate);
  let s=use(p,l,'[Community\nevent name]','[Nazwa wydarzenia]');
  tx(s,'Invitation','[A short invitation to your activity]',48,548,width-96,90,23,C.ink);
  line(s,48,679,width-96,C.line,1);
  tx(s,'Date and time','Date / Data\n[Confirmed date and time]',48,716,width-96,86,18);
  tx(s,'Venue','Venue / Miejsce\n[Confirmed venue and access details]',48,838,width-96,93,18);
  notes(s,['This is an editable A4 event poster sample. Confirm all event and access details. Review Polish wording before publication.']);
  await save(p,'Event-Poster',width,height,1);
}
async function socialSquare(){
  const width=1080,height=1080;const p=Presentation.create({slideSize:{width,height}});
  const m=sampleMaster(p,'Polish Abroad square social',width,height,220);
  for(const [name,title,sub,body,detail] of [
    ['Square invitation','Join us','Dołącz do nas','[Community event name]','[Date and time]    [Venue]'],
    ['Square community update','Community update','Aktualności społeczności','[One clear update for the community]','[Where to read more]']
  ]){
    const l=p.layouts.add(name);l.setParentLayoutId(m.id);ph(l,'title',0,48,280,984,100,44,C.ink,true);ph(l,'subtitle',1,48,402,984,72,24,C.slate);
    const s=use(p,l,title,sub);line(s,48,525,984,C.line,1);tx(s,'Editable message',body,48,579,984,155,29,C.ink,true);tx(s,'Practical detail',detail,48,788,984,80,20,C.slate);
    notes(s,['Square social template. Export at 1080 × 1080 pixels after approving content. All text and shapes are editable.']);
  }
  await save(p,'Social-Square',width,height,2);
}
async function socialLandscape(){
  const width=1200,height=630;const p=Presentation.create({slideSize:{width,height}});
  const m=p.masters.add('Polish Abroad landscape social');m.background.fill=C.white;logoAt(m,48,40,180);tx(m,'Sample label','SAMPLE',1040,40,112,25,10,C.red,true,{alignment:'right'});line(m,48,538,1104,C.red,2);tx(m,'Public contact','info@polishabroad.co.uk',48,566,1104,32,14,C.ink);
  for(const [name,title,sub,detail] of [
    ['Landscape invitation','[Community event name]','Dołącz do nas','[Date and time]    [Venue]'],
    ['Landscape update','[Community update headline]','Aktualności społeczności','[One sentence with the key information]']
  ]){
    const l=p.layouts.add(name);l.setParentLayoutId(m.id);ph(l,'title',0,48,208,1104,106,38,C.ink,true);ph(l,'subtitle',1,48,335,1104,52,23,C.slate);
    const s=use(p,l,title,sub);tx(s,'Practical detail',detail,48,433,1104,62,20,C.ink);
    notes(s,['Landscape social template. Export at 1200 × 630 pixels after approving content. Polish wording is a draft for review.']);
  }
  await save(p,'Social-Landscape',width,height,2);
}

async function socialPortrait(){
  const width=1080,height=1350;const p=Presentation.create({slideSize:{width,height}});
  const m=sampleMaster(p,'Polish Abroad portrait social',width,height,220);
  for(const [name,title,sub,body,detail] of [
    ['Portrait invitation','Join us','Dołącz do nas','[Community event name]','[Date and time]\n[Venue and access information]'],
    ['Portrait community update','Community update','Aktualności społeczności','[One clear update for the community]','[Where to read more]\n[Confirmed contact or action link]']
  ]){
    const l=p.layouts.add(name);l.setParentLayoutId(m.id);
    const isUpdate=name==='Portrait community update';
    ph(l,'title',0,48,isUpdate?228:300,984,110,44,C.ink,true);ph(l,'subtitle',1,48,isUpdate?350:430,984,86,24,C.slate);
    const s=use(p,l,title,sub);
    if(isUpdate){
      photoAt(s,await photoBlob('School-Creative-Work.jpg'),'Source pupil-created card photograph','A photographed handmade Christmas card featuring a reindeer and tree.',48,478,404,532.05);
      tx(s,'Source photograph caption','Pupil-created card from Polish Abroad’s public update. Full photograph retained.',48,1035,404,78,12,C.slate);
      tx(s,'Editable message','School creativity',500,482,532,86,29,C.ink,true);
      tx(s,'Editable description','[Add the approved description of the activity.]',500,606,532,175,23,C.ink);
      tx(s,'Practical detail',detail,500,854,532,196,20,C.slate);
      notes(s,['Portrait social template. Export at 1080 × 1350 pixels after approving content. Native text remains editable. The complete original photograph is shown without cropping. Confirm permission/consent and obtain the original-quality image for production use. Polish wording is a draft for review.'],['Photograph source: '+sourcePost,'Facebook photo ID: 1219477560430668. Source accessed 11 December 2026. Full source record supplied in assets/Photo-Sources.json.']);
    }else{
      line(s,48,570,984,C.line,1);tx(s,'Editable message',body,48,624,984,190,31,C.ink,true);tx(s,'Practical detail',detail,48,921,984,160,22,C.slate);
      notes(s,['Portrait social template. Export at 1080 × 1350 pixels after approving content. All text and shapes are editable. Polish wording is a draft for review.']);
    }
  }
  await save(p,'Social-Portrait',width,height,2);
}

const choice=process.argv[2]||'all';
if(choice==='all'||choice==='presentation')await presentation();
if(choice==='all'||choice==='poster')await poster();
if(choice==='all'||choice==='square')await socialSquare();
if(choice==='all'||choice==='landscape')await socialLandscape();
if(choice==='all'||choice==='portrait')await socialPortrait();
