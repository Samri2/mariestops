"""Text comparison: (1) live REST content vs import/data.json (what the importer changed), (2) data.json vs rendered local page, (3) live homepage text vs local homepage.
Run after the stack is up. Differences are listed, not hidden."""
import json,re,html,urllib.request,csv
R='research/raw/'; B='http://127.0.0.1:8080'
def txt(h):
    h=re.sub(r'<(script|style|svg)\b.*?</\1>','',h,flags=re.S|re.I); h=re.sub(r'<br\s*/?>|</(p|li|h\d|div|tr)>','\n',h,flags=re.I)
    t=html.unescape(re.sub(r'<[^>]+>',' ',h)); return re.sub(r'\s+',' ',t.replace('\xa0',' ')).strip()
def get(path):
    return urllib.request.urlopen(urllib.request.Request(B+path,headers={'Host':'localhost:8080','User-Agent':'verify'}),timeout=30).read().decode('utf8')
data=json.load(open('import/data.json'))['items']; D={(i['type'],i['slug']):i for i in data}
live=[]; 
for f,t in(('full_pages','page'),('full_posts','post'),('full_services','services')):
    for d in json.load(open(R+f+'.json')): live.append((t,d['slug'],d['link'].replace('https://mariestopes.org.et',''),d['content']['rendered']))
chg=[];loc=[];ok1=ok2=0
for t,slug,path,orig in live:
    a=txt(orig); b=txt(D[(t,slug)]['content'])
    if a==b: ok1+=1
    else: chg.append((path,a,b))
    if t=='page' and path=='/': continue
    page=get(path); m=re.search(r'<article class="entry[^"]*">(.*?)</article>',page,re.S)
    c=txt(m.group(1)) if m else ''
    c=c.replace('Form submission is disabled in this demo.','').strip(); c=re.sub(r'\s+',' ',c)
    if re.sub(r'\s+',' ',b)==c or not b: ok2+=1
    else: loc.append((path,b,c))
print(f'(1) live content vs importer output: {ok1}/{len(live)} identical text; {len(chg)} changed')
def first_diff(a,b):
    wa,wb=a.split(),b.split()
    for i,(x,y) in enumerate(zip(wa,wb)):
        if x!=y: return ' '.join(wa[max(0,i-4):i+6])+'  ->  '+' '.join(wb[max(0,i-4):i+6])
    return f'length {len(wa)} vs {len(wb)} words: '+(' '.join(wa[len(wb):len(wb)+10]) if len(wa)>len(wb) else ' '.join(wb[len(wa):len(wa)+10]))
for p,a,b in chg[:12]: print('   changed:',p,'|',first_diff(a,b)[:200])
print(f'(2) importer output vs rendered local page: {ok2}/{len(live)-1} identical text; {len(loc)} differ')
for p,a,b in loc[:12]: print('   differs:',p,'|',first_diff(a,b)[:200])
# (3) homepage: live visible text nodes vs local
h=open(R+'home.html',encoding='utf8').read(); body=h[h.find('<body'):]
body=re.sub(r'<(nav|header|footer)\b.*?</\1>','',body,flags=re.S|re.I)
nodes=[re.sub(r'\s+',' ',html.unescape(x)).strip() for x in re.findall(r'>([^<>]{25,})<',re.sub(r'<(script|style|svg|noscript)\b.*?</\1>','',body,flags=re.S|re.I))]
lh=txt(get('/')); miss=[n for n in dict.fromkeys(nodes) if n not in lh and not n.startswith(('This website uses','Submenu'))]
print(f'(3) live homepage text blocks (25+ chars, outside menus): {len(set(nodes))-len(miss)}/{len(set(nodes))} found in local homepage')
for n in miss[:10]: print('   missing:',n[:140])
# clinics
cl=[i for i in data if i['type']=='clinics']; bad=0
for c in cl:
    pg=get(f"/find-us/service-delivery-locations/{c['slug']}/"); m=re.search(r'<article class="entry[^"]*">(.*?)</article>',pg,re.S)
    if txt(c['content']).replace('Book Appointment','').strip() not in txt(m.group(1)): bad+=1
print(f'(4) clinic pages: {len(cl)-bad}/{len(cl)} contain their finder-card text')
