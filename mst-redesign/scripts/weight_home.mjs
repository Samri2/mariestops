import {chromium} from 'playwright';
const b=await chromium.launch();
for(const [w,m] of [[375,true],[1440,false]]){
 const pg=await (await b.newContext({viewport:{width:w,height:812},isMobile:m})).newPage(); const r=[];
 pg.on('response',async x=>{try{r.push({u:x.url(),t:x.request().resourceType(),b:(await x.body()).length})}catch{}});
 await pg.goto('http://localhost:8080/',{waitUntil:'load'}); await pg.waitForTimeout(2000);
 const ext=r.filter(x=>!x.u.startsWith('http://localhost:8080')); const by={}; r.forEach(x=>by[x.t]=(by[x.t]||0)+x.b);
 console.log(w,'total KB',Math.round(r.reduce((s,x)=>s+x.b,0)/1024),'requests',r.length,'| outside localhost:8080:',ext.length,'| by type KB',JSON.stringify(Object.fromEntries(Object.entries(by).map(([k,v])=>[k,Math.round(v/1024)]))));
 r.sort((a,b)=>b.b-a.b).slice(0,7).forEach(x=>console.log('  ',Math.round(x.b/1024)+'KB',x.t,x.u.replace('http://localhost:8080','').slice(0,95)));
}
await b.close();
