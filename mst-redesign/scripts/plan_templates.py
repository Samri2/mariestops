import csv,collections
rows=list(csv.DictReader(open('inventory.csv')))
def tpl(r):
    p,t=r['path'],r['type']
    if p=='/': return 'home','exact'
    if t=='post': return 'article','exact'
    if p in('/contact-us/','/get-in-touch/','/book-an-appointment/'): return 'contact','exact'
    if p=='/help-advice/' or t in('taxonomy:category','taxonomy:tag'): return 'help-advice','exact'
    if p=='/services/' or t in('service','taxonomy:service_group'): return 'services','exact' if t!='taxonomy:service_group' else 'closest'
    if t in('clinic','taxonomy:clinic_type') or p=='/find-us/': return 'services','closest (clinic block pattern)'
    return 'article','closest (content page variant)'
out=[]
for r in rows:
    a,b=tpl(r); out.append({'path':r['path'],'type':r['type'],'title':r['title'],'template':a,'fit':b,'screenshotted':r['screenshot']})
w=csv.DictWriter(open('plan-templates.csv','w',newline=''),fieldnames=list(out[0].keys()));w.writeheader();w.writerows(out)
c=collections.Counter((o['template'],o['fit']) for o in out); [print(k,v) for k,v in sorted(c.items())]
ex=collections.defaultdict(list)
for o in out:
    if o['fit']!='exact' and o['type']=='page': ex[o['template']].append(o['path'])
print(dict(ex))
