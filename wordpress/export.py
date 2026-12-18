"""Export the built regional pages as editable Elementor content blocks."""
import json
from pathlib import Path
from bs4 import BeautifulSoup

ROOT = Path(__file__).resolve().parent
DIST = ROOT.parent / 'dist'

def rewrite(url, region):
    if url.rstrip('/') == 'https://faloup.com/book-demo':
        return 'mailto:info@ictlondon.co.uk?subject=Answer%20Fern%20demo'
    return url.replace('/try-faloup/', '/try-fern/').replace('/try-faloup', '/try-fern')

pages = []
for region in ('uk', 'eu'):
    for file in sorted((DIST / region).rglob('index.html')):
        doc = BeautifulSoup(file.read_text(), 'html.parser')
        main = doc.select_one('main')
        if not main:
            continue
        path = '/' + file.parent.relative_to(DIST).as_posix() + '/'
        path = rewrite(path, region)
        blocks = []
        for tag in main.select('h1,h2,h3,p,figure img,.fern-portrait img,.stitch-handover-photo img,a.action,a.market-article-link'):
            if tag.find_parent(['svg', 'script', 'nav']):
                continue
            if tag.name == 'img':
                src = tag.get('src', '')
                if src.startswith('/assets/') and (ROOT.parent / 'source/public' / src.lstrip('/')).is_file():
                    blocks.append({'type': 'image', 'src': src, 'alt': tag.get('alt', '')})
            elif tag.name == 'a':
                blocks.append({'type': 'button', 'text': tag.get_text(' ', strip=True), 'url': rewrite(tag.get('href', ''), region)})
            else:
                value = tag.get_text(' ', strip=True)
                if value:
                    blocks.append({'type': tag.name if tag.name.startswith('h') else 'text', 'text': value})
        pages.append({'path': path, 'title': doc.title.get_text().replace(' | Answer Fern', ''),
                      'description': doc.select_one('meta[name=description]').get('content', ''), 'blocks': blocks})
        if path == f'/{region}/':
            home_sections = []
            for selector, css, label, dest in [('.fern-portrait', 'fern-hero', 'Try Fern', 'try-fern'),
                    ('#conversation', 'fern-section', 'Explore features', 'features'),
                    ('#desk', 'fern-section', 'Explore features', 'features'),
                    ('#handover', 'fern-section', 'Explore handover', 'handover'),
                    ('#industries', 'fern-section', 'Explore industries', 'industry')]:
                section = main.select_one(selector)
                if selector == '.fern-portrait':
                    section = main.select_one('.call-hero')
                if not section:
                    continue
                items = []
                for tag in section.select('h1,h2,h3,p,img'):
                    if tag.name == 'img':
                        if tag.get('src','').startswith('/assets/'):
                            items.append({'type':'image','src':tag['src'],'alt':tag.get('alt','')})
                    elif tag.get_text(' ', strip=True):
                        items.append({'type':tag.name if tag.name.startswith('h') else 'text','text':tag.get_text(' ',strip=True)})
                items.append({'type':'button','text':label,'url':f'/{region}/{dest}/'})
                home_sections.append({'class':css,'blocks':items})
            pages[-1]['sections'] = home_sections
            feature_blocks = [{'type':'h1','text':'Answer Fern features'}]
            for selector in ('#conversation', '#desk', '#handover'):
                section = main.select_one(selector)
                if section:
                    for tag in section.select('h2,h3,p'):
                        feature_blocks.append({'type':tag.name if tag.name.startswith('h') else 'text', 'text':tag.get_text(' ', strip=True)})
            pages.append({'path':f'/{region}/features/', 'title':f'Answer Fern features ({region.upper()})',
                          'description':'Explore Answer Fern call answering, support and handover features.', 'blocks':feature_blocks})
(ROOT / 'content.json').write_text(json.dumps(pages, ensure_ascii=False, indent=2))
print('Exported', len(pages), 'pages')
