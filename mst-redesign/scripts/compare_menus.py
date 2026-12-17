"""Menu check: every (text, path) pair in the live homepage's navigation exists in the local header/footer menus."""
import re,html,urllib.request
live=open('research/raw/home.html',encoding='utf8').read()
loc=urllib.request.urlopen(urllib.request.Request('http://127.0.0.1:8080/',headers={'Host':'localhost:8080'})).read().decode()
def pairs(h,blocks):
    out=set()
    for b in blocks:
        for m in re.finditer(r'<a\b[^>]*href="([^"#][^"]*)"[^>]*>(.*?)</a>',b,re.S):
            t=re.sub(r'\s+',' ',html.unescape(re.sub(r'<[^>]+>','',m.group(2)))).strip(); u=m.group(1)
            if not t or u.startswith(('tel:','mailto:')) or 'flipside' in u: continue
            u=re.sub(r'^https?://[^/]+','',u).rstrip('/')+'/'
            out.add((t.lower(),u.lower()))
    return out
nav=lambda h:re.findall(r'<nav\b.*?</nav>',h,re.S)+re.findall(r'<details class="menu".*?</details>',h,re.S)
L=pairs(live,nav(live)); C=pairs(loc,nav(loc)+re.findall(r'<footer.*?</footer>',loc,re.S))
skip={'english','submenu 1','submenu 2','submenu 3','submenu 4','submenu 5','submenu 6','read more'}
miss=sorted(x for x in L-C if x[0] not in skip and not x[1].startswith('/'+'help-and-advice'))
cpath={u for _,u in C}; t_only=[x for x in miss if x[1] in cpath]   # same page, different label
print(f'live menu links: {len(L)}; present locally: {len(L&C)}; not found as the same (label, path): {len(miss)}')
for t,u in miss[:25]: print('  ',t,u,'(page is in local menus under another label)' if u in cpath else '')
