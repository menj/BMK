#!/usr/bin/env python3
"""Measure the site's own articles against the article standard (docs/ssot.md 11b,
.claude/CLAUDE.md). Guest articles (a guest-author other than the editor or the
team) are left out. Run from the theme folder:  python3 .claude/tools/article_standard.py [--list CRITERION]"""
import json, re, glob, sys, html, collections
OWN = {'Mohd Elfie Nieshaem Juferi', 'Bismika Allahuma Team'}
posts = {}
for p in json.load(open('seed/posts.json')):
    posts[p['slug']] = {'title': p['title'], 'content': p['content'], 'meta': dict(p.get('meta') or {}), 'src': 'seed'}
for f in sorted(glob.glob('inc/data/articles/*.json')):
    for p in json.load(open(f)).get('posts', []):
        posts[p['slug']] = {'title': p['title'], 'content': p['content'], 'meta': dict(p.get('meta') or {}), 'src': f}
for f in sorted(glob.glob('inc/data/revisions/*.json')):
    for p in json.load(open(f)).get('posts', []):
        if p['slug'] in posts:
            if p.get('content'):
                posts[p['slug']]['content'] = p['content']
            posts[p['slug']]['meta'].update(p.get('meta') or {})
for f in sorted(glob.glob('inc/data/optimise/*.json')):  # Site Setup runs optimise after revisions
    for p in json.load(open(f)).get('posts', []):
        if p['slug'] in posts:
            posts[p['slug']]['meta'].update(p.get('meta') or {})
writers = json.load(open('inc/data/writers.json'))['writers']
feat = json.load(open('inc/data/featured-images.json'))
extra = json.load(open('inc/data/article-images.json'))  # a second picture set in the text by Site Setup (article_images)
slugs = json.load(open('inc/data/slugs.json'))['slugs']
featured_set = set(json.load(open('inc/data/featured.json'))['posts'])  # chosen by the editor (step featured)
for s, r in json.load(open('inc/data/seo-titles.json'))['titles'].items():  # step seo_titles
    if s in posts:
        cur = posts[s]['meta'].get('rank_math_title') or ''
        if not cur or cur in r.get('from', []):
            posts[s]['meta']['rank_math_title'] = r['to']
linked_refs = set(json.load(open('inc/data/reference-links.json'))['slugs'])  # step reference_links
heading_cued = set(json.load(open('inc/data/heading-cues.json'))['cues'])  # step heading_cues
further = set()  # Further reading lists added by optimise (internal links)
for f in sorted(glob.glob('inc/data/optimise/*.json')):
    for p in json.load(open(f)).get('posts', []):
        if p.get('links'):
            further.add(p['slug'])
def chain(s):
    seen = set()
    while s in slugs and s not in seen:
        seen.add(s); s = slugs[s]
    return s
def plain(c):
    c = re.sub(r'<!-- /?wp:[^>]*-->', '', c)
    return re.sub(r'\s+', ' ', html.unescape(re.sub(r'<[^>]+>', ' ', c))).strip()
rows = {}
for slug, p in posts.items():
    m = p['meta']; g = m.get('guest-author') or writers.get(slug)
    names = {x.strip() for x in re.split(r',|&|\band\b', g or '')} if g else set()
    guest = bool(names) and not names <= OWN | {''}
    if guest:
        continue
    c = p['content']; txt = plain(c)
    words = len(txt.split())
    if words < 250:
        continue
    paras = [plain(x) for x in re.findall(r'<p\b[^>]*>(.*?)</p>', c, re.S)] or [plain(x) for x in re.split(r'\n\s*\n', c)]
    long_paras = sum(1 for x in paras if len(x.split()) > 120)
    imgs = len(re.findall(r'<img\b|wp:image', c)) + (1 if slug in extra else 0)
    desc = (m.get('rank_math_description') or '')
    kw = (m.get('rank_math_focus_keyword') or '')
    title = (m.get('rank_math_title') or '')
    first = kw.split(',')[0].strip().lower() if kw else ''
    heads = len(re.findall(r'<h[2-4]\b', c)) + (1 if slug in heading_cued else 0)
    intl = len(re.findall(r'href="(?:https?://(?:www\.)?bismikaallahuma\.org)?/[a-z0-9]', c, re.I))
    intl += 1 if slug in further else 0
    ext_extra = 1 if slug in linked_refs else 0
    ext = len(re.findall(r'href="https?://(?!(?:www\.)?bismikaallahuma\.org)', c, re.I))
    notes = c.count('<footnote') + c.count('{{') + len(re.findall(r'data-fn=', c)) + (1 if 'wp:footnotes' in c else 0)
    low = txt.lower()
    first_tenth = low[: max(1, len(low) // 10)]
    r = {
        'featured image': chain(slug) in feat or slug in feat or slug in featured_set or bool(m.get('_thumbnail_id')),
        'a second image in the text': imgs >= 1,
        'two or more images (over 1,500 words)': words <= 1500 or imgs >= 2,
        'focus keyword': bool(kw),
        'SEO title starts with the keyword': bool(first) and bool(title) and title.lower().lstrip().startswith(first),
        'meta description set, 130 characters or fewer': bool(desc) and len(desc) <= 130,
        'keyword in the first tenth': bool(first) and first in first_tenth,
        'a subheading (articles over 600 words)': words <= 600 or heads >= 1,
        'an internal link': intl >= 1,
        'an external link': ext + ext_extra >= 1,
        'no paragraph over 120 words': long_paras == 0,
        'notes or citations (articles over 1,200 words)': words <= 1200 or notes >= 1,
        'no "(P)" or other bracketed honorific': not re.search(r'\((?:P|PBUH|SAW|SAWS|AS|RA)\)', c),
    }
    rows[slug] = r
n = len(rows)
print('own articles of 250 words or more:', n, '(guest articles left out)')
tot = collections.Counter()
for r in rows.values():
    for k, v in r.items():
        tot[k] += v
for k in list(next(iter(rows.values())).keys()):
    print('%4d / %d  %s' % (tot[k], n, k))
if len(sys.argv) > 2 and sys.argv[1] == '--list':
    crit = sys.argv[2]
    for s, r in rows.items():
        if not r.get(crit, True):
            print(s)
