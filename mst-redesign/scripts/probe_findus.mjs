import {chromium} from 'playwright'; import fs from 'fs';
const b=await chromium.launch(); const pg=await (await b.newContext({viewport:{width:1440,height:900},userAgent:'Mozilla/5.0 (compatible; design-proposal-research; read-only)'})).newPage();
const xhr=[]; pg.on('request',r=>{if(['xhr','fetch'].includes(r.resourceType()))xhr.push(r.method()+' '+r.url().slice(0,160))});
await pg.goto('https://mariestopes.org.et/find-us/',{waitUntil:'load',timeout:60000}); await pg.waitForTimeout(4000);
console.log('xhr/fetch:',[...new Set(xhr)].filter(u=>!/google|gtm|cookie|elfsight/.test(u)).slice(0,10));
const html=await pg.content(); fs.writeFileSync('research/raw/findus-rendered.html',html);
const info=await pg.evaluate(()=>{const cards=[...document.querySelectorAll('[class*=clinic],[class*=location]')].map(e=>e.className).slice(0,8);return {title:document.title,bodyText:document.body.innerText.length,cards}});
console.log(info);
await b.close();
