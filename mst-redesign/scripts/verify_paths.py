"""Every path in inventory.csv must return 200 on localhost (no redirect to a different path)."""
import csv,sys,urllib.request,urllib.error
B='http://127.0.0.1:8080'; bad=[]; rows=list(csv.DictReader(open('inventory.csv')))
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self,*a,**k): return None
op=urllib.request.build_opener(NoRedirect)
for r in rows:
    try: code=op.open(urllib.request.Request(B+r['path'],headers={'User-Agent':'verify','Host':'localhost:8080'}),timeout=30).status; loc=''
    except urllib.error.HTTPError as e: code=e.code; loc=e.headers.get('Location','')
    except Exception as e: code=0; loc=str(e)[:60]
    if code!=200: bad.append((r['path'],code,loc))
print(f'{len(rows)-len(bad)}/{len(rows)} paths return 200')
for b in bad[:40]: print('  FAIL',b)
sys.exit(1 if bad else 0)
