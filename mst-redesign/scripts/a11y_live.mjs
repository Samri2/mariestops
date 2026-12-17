// Read-only: loads 3 live pages, tabs through the first 25 stops, and scans text contrast on solid backgrounds.
import {chromium} from 'playwright'; import fs from 'fs';
const pages=['/','/contact-us/','/find-us/']; const b=await chromium.launch(); const res={};
for(const p of pages){
 const ctx=await b.newContext({viewport:{width:1440,height:900},userAgent:'Mozilla/5.0 (compatible; design-proposal-research; read-only)'}); const pg=await ctx.newPage();
 await pg.goto('https://mariestopes.org.et'+p,{waitUntil:'load',timeout:60000}); await pg.waitForTimeout(2500);
 const stops=[];
 for(let i=0;i<25;i++){ await pg.keyboard.press('Tab');
  stops.push(await pg.evaluate(()=>{const e=document.activeElement;if(!e||e===document.body)return null;const s=getComputedStyle(e);const r=e.getBoundingClientRect();
   return {tag:e.tagName,text:(e.innerText||e.getAttribute('aria-label')||e.title||'').trim().slice(0,30),outline:s.outlineStyle+' '+s.outlineWidth,shadow:s.boxShadow!=='none',visible:r.width>0&&r.height>0&&r.bottom>0&&r.top<innerHeight}}))}
 const con=await pg.evaluate(()=>{
  const lum=c=>{const [r,g,b]=c.map(v=>{v/=255;return v<=.03928?v/12.92:((v+.055)/1.055)**2.4});return .2126*r+.7152*g+.0722*b};
  const parse=s=>{const m=s.match(/[\d.]+/g);return m?m.map(Number):null};
  const bg=el=>{while(el){const s=getComputedStyle(el);if(s.backgroundImage!=='none')return null;const c=parse(s.backgroundColor);if(c&&(c.length<4||c[3]>=.99))return c.slice(0,3);el=el.parentElement}return [255,255,255]};
  const out=[];const w=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT);let n;
  while(n=w.nextNode()){const t=n.textContent.trim();if(t.length<3)continue;const e=n.parentElement;const s=getComputedStyle(e);if(s.visibility==='hidden'||s.display==='none')continue;const r=e.getBoundingClientRect();if(!r.width||!r.height)continue;
   const f=parse(s.color);const g=bg(e);if(!f||!g)continue;const a=f[3]??1;if(a<1)continue;const L1=lum(f.slice(0,3)),L2=lum(g);const cr=(Math.max(L1,L2)+.05)/(Math.min(L1,L2)+.05);
   const px=parseFloat(s.fontSize),big=px>=24||(px>=18.66&&+s.fontWeight>=700);out.push({cr:+cr.toFixed(2),fail:cr<(big?3:4.5),px,t:t.slice(0,30),color:s.color})}
  return out});
 const fails=con.filter(c=>c.fail);const seen={};fails.forEach(f=>{seen[f.color+'|'+f.cr]=seen[f.color+'|'+f.cr]||f});
 res[p]={stops,textNodes:con.length,fails:fails.length,failSamples:Object.values(seen).slice(0,8),minFont:Math.min(...con.map(c=>c.px))};
 await ctx.close(); await new Promise(r=>setTimeout(r,2500));}
await b.close(); fs.writeFileSync('research/a11y-live.json',JSON.stringify(res,null,1));
for(const p in res){const r=res[p];console.log(p,'| text nodes',r.textNodes,'| contrast fails',r.fails,'| min font px',r.minFont);console.log(' first stops:',r.stops.slice(0,6).map(s=>s&&`${s.tag}:${s.text}`).join(' > '));
 console.log(' stops with no visible focus indicator:',r.stops.filter(s=>s&&s.outline.startsWith('none')&&!s.shadow).length,'/',r.stops.filter(Boolean).length,'| off-screen focus:',r.stops.filter(s=>s&&!s.visible).length);
 console.log(' fail samples:',r.failSamples.map(f=>`${f.cr} ${f.color} "${f.t}" ${f.px}px`).join(' ; '))}
