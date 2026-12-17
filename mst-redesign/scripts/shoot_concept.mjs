import {chromium} from 'playwright'; import fs from 'fs';
const url=process.argv[2]||'http://127.0.0.1:8099/concept/index.html'; const out=process.argv[3]||'concept/screenshots/home'; const b=await chromium.launch();
for(const [w,h,m] of [[1440,900,false],[375,812,true]]){
 const ctx=await b.newContext({viewport:{width:w,height:h},isMobile:m,deviceScaleFactor:1}); const pg=await ctx.newPage(); const reqs=[];
 pg.on('response',async r=>{try{const buf=await r.body();reqs.push({url:r.url(),type:r.request().resourceType(),bytes:buf.length})}catch{}});
 await pg.goto(url,{waitUntil:'load'}); await pg.waitForTimeout(1500);
 const firstLoad=reqs.reduce((s,r)=>s+r.bytes,0), n1=reqs.length;
 await pg.screenshot({path:`${out}-${w}-fold.png`});
 await pg.evaluate(async()=>{for(let y=0;y<document.body.scrollHeight;y+=500){scrollTo(0,y);await new Promise(r=>setTimeout(r,100))}scrollTo(0,0)}); await pg.waitForTimeout(800);
 await pg.addStyleTag({content:'.action-bar{position:static!important}'}); await pg.screenshot({path:`${out}-${w}.png`,fullPage:true});
 if(m&&await pg.$('.menu summary')){await pg.reload();await pg.waitForTimeout(800);await pg.click('.menu summary');await pg.waitForTimeout(300);await pg.screenshot({path:`${out}-${w}-menu.png`});}
 const m2=await pg.evaluate(()=>({overflow:document.documentElement.scrollWidth>innerWidth,small:[...document.querySelectorAll('a,button,summary,input')].filter(e=>{const r=e.getBoundingClientRect();return r.width>0&&r.height>0&&(r.width<44||r.height<44)&&getComputedStyle(e).visibility!=='hidden'}).map(e=>(e.textContent||e.className).trim().slice(0,25)+' '+Math.round(e.getBoundingClientRect().width)+'x'+Math.round(e.getBoundingClientRect().height)),h1:document.querySelectorAll('h1').length,lang:document.documentElement.lang,noindex:!!document.querySelector('meta[name=robots][content*=noindex]')}));
 const ext=reqs.filter(r=>!r.url.startsWith('http://127.0.0.1'));
 console.log(w,'| first-load KB',(firstLoad/1024).toFixed(0),'in',n1,'requests | all after scroll KB',(reqs.reduce((s,r)=>s+r.bytes,0)/1024).toFixed(0),'in',reqs.length,'| third-party',ext.length,'| overflow',m2.overflow,'| h1',m2.h1,'| noindex',m2.noindex,'| small targets',JSON.stringify(m2.small));
 await ctx.close();}
await b.close();
