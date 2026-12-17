#!/usr/bin/env python3
"""Compliance check for the owner's Bible-reference rule (.claude/CLAUDE.md).

Reports (1) any visible mention of thebible.exposed or its name in publishable
text, outside link destinations, and (2) any link to another Bible text site
not listed as a kept exception. Exit status 1 when something is found.
Run from the theme root: python3 .claude/tools/bible_compliance.py
"""
import html, json, re, subprocess, sys

NAME = re.compile(r'(?i)the\s*bible\s*\.?\s*exposed')
OTHER = re.compile(r'href=\\?"(https?://(?:www\.)?(?:[a-z0-9-]+\.)*(?:blueletterbible\.org|biblegateway\.com|biblehub\.com|esv\.org|bible\.com|biblestudytools\.com|openbible\.info|bible\.cc|kingjamesbibleonline\.org|bible\.gospelcom\.net|netbible\.org|bible\.oremus\.org)[^"\\]*)')
KEEP = ('biblestudytools.com/commentaries/', 'blueletterbible.org/lang/lexicon', 'blueletterbible.org/cgi-bin/tools/printer-friendly', 'http://www.blueletterbible.org/"', 'http://www.blueletterbible.org/\\"')
# Readers' comments are their own words. Data that removes old wording or maps old links is not publishable text.
SKIP = ('seed/comments.json', 'inc/data/bible-esv-2.json', 'inc/data/bible-links.json', 'inc/site-setup/bible-esv.php')

def strings(o):
    if isinstance(o, str):
        if o.strip()[:1] in '[{':
            try:
                yield from strings(json.loads(o)); return
            except ValueError:
                pass
        yield o
    elif isinstance(o, dict):
        for v in o.values(): yield from strings(v)
    elif isinstance(o, list):
        for v in o: yield from strings(v)

def visible(s):
    # Markup escaped inside block attributes (\u003ca href=\u0022...) is markup too (3.0.334).
    s = s.replace('\\u003c', '<').replace('\\u003e', '>').replace('\\u0022', '"')
    s = re.sub(r'<!--.*?-->', '', s, flags=re.S)
    return html.unescape(re.sub(r'<[^>]+>', ' ', s))

files = [f for f in subprocess.check_output(['git', 'ls-files', '--others', '--cached', '--exclude-standard']).decode().split('\n') if f]
found = []
for f in files:
    if f in SKIP or not f.startswith(('inc/', 'seed/', 'patterns/', 'templates/', 'parts/')):
        continue
    if f.endswith('.json'):
        try:
            texts = list(strings(json.load(open(f, encoding='utf-8'))))
        except ValueError:
            continue
    elif f.endswith(('.html', '.php')):
        texts = [re.sub(r'(?:href|src)\s*=\s*["\'][^"\']*["\']', '', open(f, encoding='utf-8', errors='ignore').read())]
    else:
        continue
    for t in texts:
        if re.fullmatch(r'\s*https?://\S+\s*', t):
            continue  # a bare address is a link destination
        for m in NAME.finditer(visible(t)):
            found.append((f, 'visible name', visible(t)[max(0, m.start() - 60):m.end() + 20].replace('\n', ' ')))
    raw = open(f, encoding='utf-8', errors='ignore').read()
    for m in OTHER.finditer(raw):
        if m.group(1) != 'http://www.blueletterbible.org/' and not any(k in m.group(1) for k in KEEP):
            found.append((f, 'other Bible site', m.group(1)[:120]))
for row in found:
    print(' | '.join(row))
print('compliance:', 'FAIL, %d issue(s)' % len(found) if found else 'pass')
sys.exit(1 if found else 0)
