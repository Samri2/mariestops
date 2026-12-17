import csv,json
rows=list(csv.DictReader(open('inventory.csv')))
sel=[];seen=set()
for r in rows:
    t=r['type']
    if t in('page','post'): sel.append(r)                      # all pages, all 13 posts (<=30)
for t in ('service','clinic'):
    for r in [x for x in rows if x['type']==t]:                # one per term group, first only
        k=(t,r['terms'].split(';')[0])
        if k not in seen: seen.add(k); sel.append(r)
for t in ('taxonomy:category','taxonomy:tag','taxonomy:service_group','taxonomy:clinic_type'):
    xs=[x for x in rows if x['type']==t]
    if xs: sel.append(xs[0])
if not any(r['path']=='/' for r in sel): sel.insert(0,next(r for r in rows if r['path']=='/'))
paths={r['path'] for r in sel}
for r in rows: r['screenshot']='yes' if r['path'] in paths else 'no (CPT sample only)' if r['type'] in('service','clinic') else 'no'
cols=list(rows[0].keys()); w=csv.DictWriter(open('inventory.csv','w',newline=''),fieldnames=cols); w.writeheader(); w.writerows(rows)
json.dump([{'path':r['path'],'url':r['url'],'type':r['type']} for r in sel],open('research/shot-list.json','w'),indent=0)
print(len(sel),'pages to capture')
