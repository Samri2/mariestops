"""Builds import/data.json and import/media/ from the research files. Repeatable; cached downloads are reused.
Only GETs of public upload files from the live site, 1.5s apart. Usage: python3 -I scripts/prepare_import.py [--no-download]"""
import json,re,html,os,sys,time,subprocess,urllib.request,urllib.parse
R='research/raw/'; OUT='import/'; MEDIA=OUT+'media/'; ORIG='research/media-original/'
os.makedirs(MEDIA,exist_ok=True); os.makedirs(ORIG,exist_ok=True)
LIVE='https://mariestopes.org.et'; UA='Mozilla/5.0 (compatible; design-proposal-research; read-only)'
J=lambda n: json.load(open(R+n+'.json'))
pages,posts,services=J('full_pages'),J('full_posts'),J('full_services')
cats,tags,groups,ctypes=J('categories'),J('post_tag'),J('service_group'),J('clinic_type')
def norm(u):
    u=html.unescape(u.strip())
    if u.startswith('//'): u='https:'+u
    if u.startswith('/'): u=LIVE+u
    return u
def local_name(u):
    p=urllib.parse.urlparse(u).path; m=re.search(r'uploads/(?:sites/\d+/)?(\d{4})/(\d{2})/(.+)$',p)
    return (f'{m.group(1)}_{m.group(2)}_{m.group(3)}' if m else p.strip('/').replace('/','_'))
MEDIA_RE=r'\.(jpe?g|png|webp|gif|svg|mp4|mov|webm|pdf)(\?|$)'
need={}   # url -> local file name (final, after conversion)
def final(name):
    return re.sub(r'\.(jpe?g|png)$','.webp',name,flags=re.I)
def fix_html(c):
    c=re.sub(r'<script\b.*?</script>','',c,flags=re.S|re.I)
    def iframe(m):
        src=re.search(r'src="([^"]+)"',m.group(0)); s=html.unescape(src.group(1)) if src else ''
        return f'<p class="placeholder">[PLACEHOLDER: third-party video embed removed. Original: <a href="{s}">{s}</a>]</p>'
    c=re.sub(r'<iframe\b.*?</iframe>',iframe,c,flags=re.S|re.I)
    c=re.sub(r'\s(srcset|sizes)="[^"]*"','',c)
    def img(m):
        tag=m.group(0); s=re.search(r'\ssrc="([^"]+)"',tag)
        if not s: return tag
        u=norm(s.group(1))
        if u.startswith(('data:','image/')): return ''   # decorative inline placeholder shapes, no content
        if not u.startswith(LIVE): return f'<span class="placeholder">[PLACEHOLDER: image hosted on another site ({urllib.parse.urlparse(u).netloc}); not fetched]</span>'
        if not re.search(MEDIA_RE,u,re.I): return tag
        n=local_name(u); need[u]=final(n); return tag.replace(s.group(0),f' src="/wp-content/uploads/mst/{final(n)}"')
    c=re.sub(r'<img\b[^>]*>',img,c,flags=re.I)
    def attr(m):
        u=norm(m.group(2))
        if '/uploads/mst/' in u: return m.group(0)   # already rewritten to the local copy
        if u.startswith(LIVE) and re.search(MEDIA_RE,u,re.I) and '/uploads/' in u:
            n=local_name(u); need[u]=final(n); return f'{m.group(1)}="/wp-content/uploads/mst/{final(n)}"'
        return m.group(0)
    c=re.sub(r'\b(href|data-src|poster|src)="([^"]+)"',attr,c)
    c=c.replace(LIVE,'')            # internal links become site-relative, paths unchanged
    return c
def clean_title(t): return html.unescape(t)
def parent_slug(d,pool):
    pid=d.get('parent') or 0
    return next((x['slug'] for x in pool if x['id']==pid),'') if pid else ''
tx={'category':cats,'post_tag':tags,'service_group':groups,'clinic_type':ctypes}
terms=[{'tax':k,'slug':t['slug'],'name':html.unescape(t['name']),'parent':next((p['slug'] for p in v if p['id']==t.get('parent')),'') if t.get('parent') else ''} for k,v in tx.items() for t in v]
def idmap(k): return {t['id']:t['slug'] for t in tx[k]}
items=[]
for d in pages: items.append(dict(type='page',slug=d['slug'],parent=parent_slug(d,pages),title=clean_title(d['title']['rendered']),content=fix_html(d['content']['rendered']),excerpt='',date=d['date'],menu_order=d['menu_order'],terms={}))
for d in posts: items.append(dict(type='post',slug=d['slug'],parent='',title=clean_title(d['title']['rendered']),content=fix_html(d['content']['rendered']),excerpt=re.sub(r'<[^>]+>','',html.unescape(d['excerpt']['rendered'])).strip(),date=d['date'],menu_order=0,terms={'category':[idmap('category')[i] for i in d['categories']] if 'categories' in d else [],'post_tag':[idmap('post_tag')[i] for i in d.get('tags',[])]}))
for d in services: items.append(dict(type='services',slug=d['slug'],parent=parent_slug(d,services),title=clean_title(d['title']['rendered']),content=fix_html(d['content']['rendered']),excerpt='',date=d['date'],menu_order=d['menu_order'],terms={'service_group':[idmap('service_group')[i] for i in d.get('service_group',[])]}))
# clinics from the rendered finder page the live site itself produced (no admin endpoint called)
h=open(R+'findus-rendered.html',encoding='utf8').read()
t=re.sub(r'<(script|style|svg)\b.*?</\1>','',h,flags=re.S); t=html.unescape(re.sub(r'<[^>]+>','\n',t)); L=[l.strip() for l in t.split('\n') if l.strip()]
clinics=J('clinics')
_titles={html.unescape(c['title']['rendered']) for c in clinics}
starts=[(i-1 if L[i-1] in _titles else i-2) for i,l in enumerate(L) if l=='Book Appointment']; ctype_by_slug={c['id']:next(x['slug'] for x in ctypes if x['id']==c['clinic_type'][0]) for c in clinics}
bytitle={html.unescape(c['title']['rendered']):c for c in clinics}
found=0; cl_items=[]
for k,s in enumerate(starts):
    end=starts[k+1] if k+1<len(starts) else len(L)
    blk=L[s:end]; name=blk[0]; desc=blk[1] if len(blk)>1 and blk[1]!='Book Appointment' else ''
    rest=blk[2 if desc else 1:]; 
    rest=[x for x in rest if x not in('Book Appointment','Plan your visit') and not re.match(r'^\d+ Services available$',x)]
    c=bytitle.get(name)
    if not c: print('NO REST MATCH for card:',name); continue
    found+=1
    body=(f'<p>{html.escape(desc)}</p>' if desc else '')+('<h2>Services offered at this facility</h2><ul>'+''.join(f'<li>{html.escape(x)}</li>' for x in rest)+'</ul>' if rest else '')
    cl_items.append(dict(type='clinics',slug=c['slug'],parent='',title=name,content=body,excerpt='',date=c['date'] if 'date' in c else '2024-01-01T00:00:00',menu_order=0,terms={'clinic_type':[ctype_by_slug[c['id']]]}))
print('clinic cards matched to REST:',found,'of',len(clinics))
items+=cl_items
print('media to fetch:',len(need))
if '--no-download' not in sys.argv:
    for u,fn in need.items():
        if os.path.exists(MEDIA+fn): continue
        raw=ORIG+local_name(u)
        if not os.path.exists(raw):
            try:
                req=urllib.request.Request(u.split('?')[0],headers={'User-Agent':UA}); 
                with urllib.request.urlopen(req,timeout=90) as r, open(raw,'wb') as f: f.write(r.read())
            except Exception as e: print('FAILED',u,e); continue
            time.sleep(1.5)
        if re.search(r'\.(jpe?g|png)$',raw,re.I): subprocess.run(['ffmpeg','-loglevel','error','-y','-i',raw,'-vf','scale=min(1200\\,iw):-2','-c:v','libwebp','-quality','72',MEDIA+fn],check=False)
        else: subprocess.run(['cp',raw,MEDIA+fn])
json.dump({'terms':terms,'items':items},open(OUT+'data.json','w'),ensure_ascii=False,indent=0)
print('items',len(items),'terms',len(terms),'media files',len(os.listdir(MEDIA)))
