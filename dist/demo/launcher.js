const status=document.getElementById('demo-status');
const frame=document.getElementById('wordpress-demo');
const launch=document.getElementById('launch');
const visitSite=document.getElementById('visit-site');
const visitLogin=document.getElementById('visit-login');
const focusToggle=document.createElement('button');
focusToggle.type='button';focusToggle.textContent='Expand demo';focusToggle.disabled=true;
visitLogin.after(focusToggle);
focusToggle.addEventListener('click',()=>{const focused=document.body.classList.toggle('demo-focused');focusToggle.textContent=focused?'Exit expanded view':'Expand demo';});
let client=null;
let starting=false;
const role=new URLSearchParams(location.search).get('role');
async function start(){
 if(starting||client)return;
 starting=true;launch.disabled=true;
 status.textContent='Preparing the WordPress theme and bilingual content…';
 try{
  const response=await fetch('/demo/blueprint.json');
  if(!response.ok)throw new Error('The demonstration blueprint could not be loaded.');
  const blueprint=await response.json();
  for(const step of blueprint.steps){
   for(const key of ['themeData','pluginData','wordPressFilesZip']){
    const resource=step[key];
    if(resource?.resource==='bundled'){
     const name=resource.path.split('/').pop();
     const asset=await fetch('/demo/'+encodeURIComponent(name));
     if(!asset.ok)throw new Error('Could not load '+name);
     step[key]={resource:'literal',name,contents:new Uint8Array(await asset.arrayBuffer())};
    }
   }
  }
  if(role==='admin'||role==='editor'){
   blueprint.steps.push({step:'login',username:role==='admin'?'pa_admin':'pa_editor',password:role==='admin'?'Demo-PA-Admin-2026!':'Demo-PA-Editor-2026!'});
   blueprint.landingPage='/wp-admin/';
  }
  status.textContent='Loading the official WordPress runtime. The first launch can take a minute…';
  frame.hidden=false;
  const {startPlaygroundWeb}=await import('https://playground.wordpress.net/client/index.js');
  client=await startPlaygroundWeb({iframe:frame,remoteUrl:'https://playground.wordpress.net/remote.html',blueprint});
  await client.isReady();
  status.textContent='WordPress is ready. Changes stay in this browser session. Forms and email are disabled; please use only fictional content.';
  visitSite.disabled=false;visitLogin.disabled=false;focusToggle.disabled=false;launch.textContent='WordPress is running';
 }catch(error){
  status.classList.add('demo-error');status.textContent='The browser demo could not start: '+error.message+' You can still review the complete English/Polish design. Please retry once on a current browser with access to playground.wordpress.net.';
  launch.disabled=false;starting=false;
 }
}
launch.addEventListener('click',start);
visitSite.addEventListener('click',()=>client?.goTo('/'));
visitLogin.addEventListener('click',()=>client?.goTo('/wp-admin/'));
if(role==='admin'||role==='editor')start();
