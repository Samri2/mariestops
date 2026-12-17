import {chromium} from 'playwright';
const b=await chromium.launch(); const pg=await (await b.newContext({viewport:{width:375,height:812},isMobile:true})).newPage();
await pg.goto(process.argv[2]||'http://127.0.0.1:8099/concept/index.html'); await pg.waitForTimeout(800);
const stops=[]; for(let i=0;i<22;i++){await pg.keyboard.press('Tab'); stops.push(await pg.evaluate(()=>{const e=document.activeElement;const s=getComputedStyle(e);const r=e.getBoundingClientRect();return {t:(e.innerText||e.alt||e.tagName).trim().replace(/\s+/g,' ').slice(0,26),ow:s.outlineWidth,os:s.outlineStyle,vis:r.bottom>0&&r.top<innerHeight}}))}
console.log('first stop:',stops[0].t,'| stops',stops.length,'| without outline:',stops.filter(s=>s.os==='none').length,'| list:',stops.map(s=>s.t).join(' > '));
const con=await pg.evaluate(()=>{const lum=c=>{const [r,g,b]=c.map(v=>{v/=255;return v<=.03928?v/12.92:((v+.055)/1.055)**2.4});return .2126*r+.7152*g+.0722*b};const P=s=>s.match(/[\d.]+/g).map(Number);
 const bg=el=>{while(el){const s=getComputedStyle(el);if(s.backgroundImage!=='none'&&!s.backgroundImage.startsWith('url("data'))return null;const c=P(s.backgroundColor);if(c.length<4||c[3]>=.99)return c.slice(0,3);el=el.parentElement}return [255,255,255]};
 let n=0,fails=[],min=99;const w=document.createTreeWalker(document.body,NodeFilter.SHOW_TEXT);let x;while(x=w.nextNode()){const t=x.textContent.trim();if(t.length<2)continue;const e=x.parentElement;const s=getComputedStyle(e);const r=e.getBoundingClientRect();if(!r.width||s.visibility==='hidden'||e.closest('.sr,svg,.proposal'))continue;const f=P(s.color),g=bg(e);if(!g)continue;const a=lum(f.slice(0,3)),b2=lum(g);const cr=(Math.max(a,b2)+.05)/(Math.min(a,b2)+.05);n++;min=Math.min(min,cr);const px=parseFloat(s.fontSize);const big=px>=24||(px>=18.66&&+s.fontWeight>=700);if(cr<(big?3:4.5))fails.push([cr.toFixed(2),t.slice(0,24),px])}return {n,min:min.toFixed(2),fails}});
console.log('contrast nodes',con.n,'min ratio',con.min,'fails',JSON.stringify(con.fails));
const hs=await pg.evaluate(()=>[...document.querySelectorAll('h1,h2,h3')].map(h=>h.tagName).join(' ')); console.log('headings:',hs);
await b.close();
