#!/usr/bin/env python3
"""Google SEO Starter Guide check for article seeds (inc/data/articles/*.json).

Usage: python3 .claude/tools/seo_check.py [seed.json ...]   (no argument: every seed)
Rank Math's values are what the site prints, so the check reads rank_math_title and
rank_math_description. A seed with neither is covered by the theme defaults
(inc/seo-defaults.php); the check says so but does not fail it.
"""
import glob, json, re, sys, html

SITE = ' · Bismika Allahuma'          # separator and site name after %sep% %sitename%
GENERIC = {'here', 'click here', 'read more', 'more', 'this', 'link', 'article', 'page', 'this article', 'this page'}
files = sys.argv[1:] or sorted(glob.glob('inc/data/articles/*.json'))
bad = 0
for f in files:
    for p in json.load(open(f)).get('posts', []):
        slug, meta, body = p.get('slug', ''), p.get('meta', {}) or {}, p.get('content', '') or ''
        out = []
        t = (meta.get('rank_math_title') or '').replace(' %sep% %sitename%', SITE).replace('%sep% %sitename%', SITE.strip())
        d = (meta.get('rank_math_description') or '').strip()
        if t and len(t) > 60:
            out.append(f'title {len(t)} chars (60 shown whole): {t}')
        if d and not 70 <= len(d) <= 155:
            out.append(f'description {len(d)} chars (aim 70 to 155)')
        if len(slug) > 35:
            out.append(f'slug {len(slug)} chars (35 or fewer): {slug}')
        if not p.get('excerpt') and not d:
            out.append('no excerpt and no description: the first paragraph becomes the description')
        hs = [int(x) for x in re.findall(r'<h([1-6])\b', body)]
        if 1 in hs:
            out.append('an h1 in the body (the title is the h1)')
        if hs and hs[0] > 2:
            out.append('the first heading is below h2')
        if any(b - a > 1 for a, b in zip(hs, hs[1:])):
            out.append('a heading level is skipped')
        for m in re.finditer(r'<img\b[^>]*>', body):
            if not re.search(r'\balt="[^"]+"', m.group(0)):
                out.append('picture without alt text: ' + m.group(0)[:80])
        for pic in p.get('pictures', []) or []:
            if not pic.get('alt'):
                out.append('picture record without alt: ' + str(pic.get('file')))
        if p.get('featured') and not (p['featured'].get('alt') or p['featured'].get('title')):
            out.append('featured picture without alt or title')
        for m in re.finditer(r'<a\b[^>]*>(.*?)</a>', body, re.S):
            a = html.unescape(re.sub(r'<[^>]+>', '', m.group(1))).strip().lower()
            if a in GENERIC:
                out.append(f'generic anchor text "{a}"')
            elif len(a) > 100:
                out.append('anchor text over 100 characters')
        for o in out:
            print(f'{slug}: {o}')
        bad += bool(out)
print(f'{bad} seed articles with findings out of {sum(len(json.load(open(f)).get("posts", [])) for f in files)}')
