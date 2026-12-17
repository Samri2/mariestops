import json,csv,re,html
from urllib.parse import urlparse
R='research/raw/'
def load(n): return json.load(open(R+n+'.json'))
def sm(n): return re.findall(r'<loc>([^<]+)',open(R+n+'-sitemap.xml').read())
rows={}
def add(url,**k):
    r=rows.setdefault(url,dict(url=url,path=urlparse(url).path,title='',type='',parent_id='',menu_order='',terms='',in_sitemap='',in_rest='',lang='',menu_position=''))
    r.update({a:b for a,b in k.items() if b!=''})
for t,f in [('post','post'),('page','page'),('service','services'),('clinic','clinics')]:
    for u in sm(f): add(u,type=t,in_sitemap='yes')
rest={'page':'pages','post':'posts','service':'services','clinic':'clinics'}
for t,n in rest.items():
    for d in load(n):
        terms=';'.join(str(x) for x in d.get('service_group',d.get('clinic_type',d.get('categories',[]))))
        add(d['link'],type=t,title=html.unescape(d['title']['rendered']),parent_id=d.get('parent') or '',menu_order=d.get('menu_order',''),terms=terms,in_rest='yes')
for t,n in [('category','category'),('tag','post_tag'),('service_group','service_group'),('clinic_type','clinic_type')]:
    for u in sm(n): add(u,type='taxonomy:'+t,in_sitemap='yes')
    for d in load(n if n!='category' else 'categories'):
        add(d['link'],type='taxonomy:'+t,title=html.unescape(d['name']),parent_id=d.get('parent') or '',in_rest='yes')
# parent id -> parent path
byid={}
for t,n in rest.items():
    for d in load(n): byid[(t,d['id'])]=d['link']
for r in rows.values():
    if r['parent_id'] and r['type'] in rest: r['parent_path']=urlparse(byid.get((r['type'],r['parent_id']),'')).path
    else: r['parent_path']=''
if 'https://mariestopes.org.et/' not in rows: add('https://mariestopes.org.et/',type='page',title='Home',in_sitemap='')
cols=['url','path','title','type','parent_id','parent_path','menu_order','menu_position','terms','lang','in_sitemap','in_rest']
w=csv.DictWriter(open('inventory.csv','w',newline=''),fieldnames=cols,extrasaction='ignore');w.writeheader()
for r in sorted(rows.values(),key=lambda r:(r['type'],r['path'])): w.writerow(r)
from collections import Counter
print(len(rows),Counter(r['type'] for r in rows.values()))
print('sitemap-only:',sum(1 for r in rows.values() if r['in_sitemap'] and not r['in_rest']),'rest-only:',sum(1 for r in rows.values() if r['in_rest'] and not r['in_sitemap']))
print('with parent:',[ (r['path'],r['parent_path']) for r in rows.values() if r['parent_path']][:10])
