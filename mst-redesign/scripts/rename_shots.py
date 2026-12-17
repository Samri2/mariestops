# Moves flat 'a__b-1440.png' files into mirrored folders 'a/b/1440.png' using shot-list paths.
import json,os,shutil
d='screenshots/before/'; paths=[i['path'] for i in json.load(open('research/shot-list.json'))]
for p in paths:
    slug='home' if p=='/' else p.strip('/').replace('/','__'); dest=d+('home' if p=='/' else p.strip('/'))+'/'
    for t in('1440','375'):
        f=f'{d}{slug}-{t}.png'
        if os.path.exists(f): os.makedirs(dest,exist_ok=True); shutil.move(f,dest+t+'.png')
print('flat files left:',[f for f in os.listdir(d) if f.endswith('.png')])
