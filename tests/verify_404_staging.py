#!/usr/bin/env python3
"""Read-only regression checks. Refuses the production domain; no POST requests."""
import argparse, urllib.request, urllib.error, urllib.parse, xml.etree.ElementTree as ET
from html.parser import HTMLParser

MAPPING = {
    'filete-don-bernando': 'filete-don-bernardo',
    'corvina-en-papillote': 'corvina-al-papillote',
    'churrasco-maya-8onz': 'churrasco-maya',
    'cowboy-steak': 'cowboy',
    'filete-jalapeno-8onz': 'filete-jalapeno',
    'chorizo-el-zaguan-1-libra': 'chorizo-el-zaguan',
    'hummus': 'trio-de-humus',
    'ensalada-cesar-con-pollo': 'ensalada-el-zaguan',
    'ensalada-cesar-con-camarones': 'ensalada-el-zaguan-camarones',
    'tabule-con-quinoa': 'ensalada-tabule',
    'sopa-de-tomate': 'sopa-de-tomate-el-zaguan',
    'sopa-de-tortilla': 'sopa-de-tortilla-el-zaguan',
    'tacon-alto-12oz': 'tacon-alto',
    'filete-el-zaguan': 'filete-zaguan',
    'filete-a-la-pimienta-8onz': 'filete-a-la-pimienta',
    'stroganoff-8oz': 'stroganoff',
    'costilla-hermoseada': 'costillas-de-cerdo-hermoseada',
    'filete-de-pollo-salsa': 'pollo-en-salsa-de-hongo-o-naranja',
    'pincho-de-pollo-salty': 'pincho-de-pollo-satay',
    'costa-brava-corvina': 'corvina-costa-brava',
    'filete-pescado-menier': 'filete-de-pescado-en-salsa-menier',
    'filete-pescado-picata': 'filete-de-pescado-picata',
    'fettuccine-con-pollo': 'fettuccine-alfredo-o-pomodoro-con-pollo',
    'fettuccine-con-pomodoro': 'fettuccine-al-pomodoro',
    'hamburguesa': 'hamburguesa-el-zaguan',
    'gaseosas-en-lata': 'gaseosas-lata',
    'gaseosas': 'gaseosa',
    'cafe-expresso': 'espresso',
    'agua': 'botella-de-agua',
}
CHOICE = '/menu/camaron-caribeno-ajillo/'
UNMATCHED = (
    'tostones-con-queso-y-frijoles', 'bandeja-charcuterie-board',
    'ensalada-sinfonia-de-lechugas', 'sopa-de-albondiga', 'consome-de-camaron',
    'flamenquines-de-pollo', 'fettuccine-con-camaron', 'pollos-rostizados-la-sirena',
    'cheesecake-calala-pitahaya', 'pai-de-limon', 'icacos-de-miel',
    'san-pellegrino', 'cafe',
)
class NoRedirect(urllib.request.HTTPRedirectHandler):
    def redirect_request(self,*args,**kwargs): return None
opener=urllib.request.build_opener(NoRedirect())
class Tags(HTMLParser):
    def __init__(self):
        super().__init__(); self.canonical=None; self.robots=''; self.links=[]
    def handle_starttag(self,tag,attrs):
        a=dict(attrs)
        if tag=='link' and a.get('rel')=='canonical': self.canonical=a.get('href')
        if tag=='meta' and a.get('name')=='robots': self.robots=a.get('content','')
        if tag=='a' and a.get('href'): self.links.append(urllib.parse.urlsplit(a['href']).path)
def get(path,method='GET'):
    req=urllib.request.Request(base+path,method=method,headers={'User-Agent':'ElZaguan-Staging-QA/1.0'})
    try: response=opener.open(req,timeout=15)
    except urllib.error.HTTPError as exc: response=exc
    with response:
        return response.code,response.headers,response.read()
def check(ok,desc):
    global passed
    if not ok: raise AssertionError(desc)
    passed += 1
def redirect(path,destination,method='GET'):
    code,h,_=get(path,method)
    check(code==301 and h.get('Location')==base+destination,f'{method} {path}: {code} {h.get("Location")} expected 301 -> {base+destination}')
def page(path):
    code,_,body=get(path)
    t=Tags();t.feed(body.decode('utf-8','replace'))
    check(code==200 and t.canonical==base+path and 'noindex' not in t.robots.lower(),f'GET {path}: {code}, canonical {t.canonical}, robots {t.robots}')
    return body,t
def notfound(path):
    code,_,body=get(path)
    t=Tags();t.feed(body.decode('utf-8','replace'))
    check(code==404 and t.canonical is None and 'noindex' in t.robots.lower() and b'Page not found' in body,f'404 page: {path} -> {code}, {t.canonical}, {t.robots}')
if __name__=='__main__':
    p=argparse.ArgumentParser(); p.add_argument('base',help='Staging origin, e.g. http://127.0.0.1:8080. APP_URL must match.'); p.add_argument('--all-sitemap',action='store_true'); args=p.parse_args()
    base=args.base.rstrip('/'); u=urllib.parse.urlsplit(base)
    if u.scheme not in ('http','https') or not u.hostname or u.path or u.query or u.fragment or u.username or u.password or u.hostname.lower().rstrip('.') in ('elzaguangranada.com','www.elzaguangranada.com') or u.hostname.lower().rstrip('.').endswith('.elzaguangranada.com'):
        p.error('Use an isolated staging origin (never the production domain or its subdomains).')
    passed=0
    for s,t in MAPPING.items():
        old='/menu/'+s
        new='/menu/'+t+'/'
        for slash in ('','/'):
            for method in ('GET','HEAD'):
                redirect(old+slash,new,method)
                redirect(old+slash+'?utm_source=qa&x=1',new+'?utm_source=qa&x=1',method)
        page(new)
    _,t=page(CHOICE)
    check(all(x in t.links for x in ('/menu/camaron-caribeno/','/menu/camaron-ajillo-o-a-la-parrilla/')),'Recovered chooser links to both live plates')
    redirect(CHOICE.rstrip('/'),CHOICE)
    redirect(CHOICE.rstrip('/')+'?utm_source=qa',CHOICE+'?utm_source=qa','HEAD')
    # Ordinary canonicalization and true unknown URLs; no changes to POST routes.
    for path in ('/menu','/beverages','/journal','/journal/story-of-el-zaguan','/menu/cowboy'):
        redirect(path,path+'/')
    redirect('/drinks-and-desserts','/beverages/')
    redirect('/drinks-and-desserts/','/beverages/')
    for path in ('/qa-not-found-987xyz','/qa-not-found-987xyz/','/menu/qa-not-found-987xyz','/menu/qa-not-found-987xyz/','/journal/qa-not-found-987xyz','/reservations'):
        notfound(path)
    for slug in UNMATCHED:
        notfound('/menu/' + slug)
        notfound('/menu/' + slug + '/')
    code,h,raw=get('/sitemap.xml')
    check(code==200 and 'xml' in h.get('Content-Type',''),'Sitemap HTTP 200 XML')
    urls=[x.text for x in ET.fromstring(raw).findall('.//{*}loc')]
    check(len(urls)==len(set(urls)),'Sitemap without duplicates')
    check(base+CHOICE in urls,'Restored chooser in sitemap')
    for slug in UNMATCHED:
        check(base + '/menu/' + slug + '/' not in urls, 'Unmatched historical path excluded: ' + slug)
    for old,new in MAPPING.items():
        check(base+'/menu/'+old+'/' not in urls,'Redirect source excluded: '+old)
        check(base+'/menu/'+new+'/' in urls,'Canonical destination included: '+new)
    check(get('/robots.txt')[0]==200,'robots.txt remains public')
    for path in ('/','/menu/','/beverages/','/contact/','/private-events/','/catering/','/journal/'):
        page(path)
    if args.all_sitemap:
        for url in urls:
            check(url.startswith(base+'/'),'Sitemap only staging origin: '+url)
            page(url[len(base):])
    print(f'PASS: {passed} HTTP assertions')
