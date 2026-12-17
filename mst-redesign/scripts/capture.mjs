// Read-only capture of the live site. 2.5s pause between navigations. Records per-page metrics.
import {chromium} from 'playwright'; import fs from 'fs';
const list=JSON.parse(fs.readFileSync('research/shot-list.json'));
const only=process.argv[2]; const BASE=process.env.BASE||'https://mariestopes.org.et'; const LOCAL=BASE.includes('127.0.0.1')||BASE.includes('localhost'); const out=process.env.OUT||'screenshots/before/'; const MET=process.env.MET||'research/metrics/'; fs.mkdirSync(out,{recursive:true}); fs.mkdirSync(MET,{recursive:true});
const slug=p=>p==='/'?'home':p.replace(/^\/|\/$/g,'').replace(/\//g,'__');
const b=await chromium.launch(); 
for(const item of list.filter(i=>!only||i.path===only)){
 for(const [w,h,tag,mobile] of [[1440,900,'1440',false],[375,812,'375',true]]){
  const ctx=await b.newContext({viewport:{width:w,height:h},isMobile:mobile,deviceScaleFactor:1,userAgent:'Mozilla/5.0 (compatible; design-proposal-research; read-only)',extraHTTPHeaders:LOCAL?{}:{}});
  const pg=await ctx.newPage(); const reqs=[];
  pg.on('response',async r=>{try{const u=new URL(r.url());const l=+(r.headers()['content-length']||0);reqs.push({host:u.host,url:r.url(),status:r.status(),type:r.request().resourceType(),bytes:l})}catch{}});
  let status=0,err='';
  try{const r=await pg.goto(BASE+item.path,{waitUntil:'load',timeout:45000});status=r.status();
   await pg.waitForTimeout(1500);
   await pg.evaluate(async()=>{for(let y=0;y<document.body.scrollHeight;y+=600){window.scrollTo(0,y);await new Promise(r=>setTimeout(r,120))}window.scrollTo(0,0)});
   await pg.waitForTimeout(1200);
   const dir=out+(item.path==='/'?'home':item.path.replace(/^\/|\/$/g,''))+'/'; fs.mkdirSync(dir,{recursive:true}); if(LOCAL) await pg.addStyleTag({content:'.action-bar{position:static!important}'}); await pg.screenshot({path:`${dir}${tag}.png`,fullPage:true});
   const m=await pg.evaluate(()=>({lang:document.documentElement.lang,title:document.title,h1:[...document.querySelectorAll('h1')].map(e=>e.textContent.trim()),noindex:!!document.querySelector('meta[name=robots][content*=noindex]'),scrollW:document.documentElement.scrollWidth,innerW:innerWidth,docH:document.documentElement.scrollHeight,
     small:[...document.querySelectorAll('a,button,input,select,textarea,[role=button]')].filter(e=>{const r=e.getBoundingClientRect();return r.width>0&&r.height>0&&(r.width<44||r.height<44)}).length,
     interactive:document.querySelectorAll('a,button,input,select,textarea').length,
     imgsNoAlt:[...document.images].filter(i=>!i.hasAttribute('alt')).length,imgs:document.images.length,
     fonts:[...document.fonts].map(f=>f.family+' '+f.weight).slice(0,20)}));
   fs.writeFileSync(`${MET}${slug(item.path)}-${tag}.json`,JSON.stringify({...item,status,w,...m,reqs},null,0));
  }catch(e){err=String(e).slice(0,200)}
  console.log(item.path,tag,status,err); await ctx.close(); await new Promise(r=>setTimeout(r,LOCAL?200:2500));
 }}
await b.close();
