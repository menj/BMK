#!/usr/bin/env python3
"""Footnote rules (owner's rule, 2026-12-12).

1. One statement, one footnote number: footnote numbers that stand together
   (nothing but punctuation or space between them, "1, 2" or "12") are
   merged into one, at the later position, with the notes' texts joined in
   that one note. Numbers that follow separate clauses keep their own.
2. Footnotes run 1, 2, 3 ... in the order they appear in the text, and the
   notes list is in the same order.

Usage:
  python3 .claude/tools/footnote_fix.py            # check the seed data, exit 1 on any hit
  python3 .claude/tools/footnote_fix.py --apply    # rewrite the seed data in place

The same algorithm runs on the live site in the Site Setup step
`footnote_order` (inc/site-setup/footnote-order.php); keep them in step.
"""
import glob
import json
import re
import sys

REF = re.compile(r'<sup data-fn="([^"]+)"[^>]*><a[^>]*>(\d+)</a></sup>')
STOP = re.compile(r'[.!?…][”"’\')\]]*(?:\s|$)')
BREAK = re.compile(r'</(?:p|li|td|th|h[1-6]|blockquote|figcaption|ul|ol|table|tr)>|<br\s*/?>|<!--')


TAIL = re.compile(r'[.!?…][”"’\')\]]*\s*$')
WORD = re.compile(r'\w')


def closed(content, pos):
    """True when the text just before pos ends a sentence."""
    tail = re.sub(r'<[^>]+>', '', content[max(0, pos - 600):pos])
    return bool(TAIL.search(tail))


def same_statement(content, a, b):
    """Refs a and b (regex matches) stand at one spot: only punctuation or
    space lies between them, so they cite the same statement."""
    between = content[a.end():b.start()]
    if BREAK.search(between):
        return False
    return not WORD.search(re.sub(r'<[^>]+>', '', between))


def fix(content, notes):
    """Return (content, notes, merged, renumbered)."""
    by = {n['id']: n for n in notes if isinstance(n, dict) and 'id' in n}
    toks = list(REF.finditer(content))
    if not toks:
        return content, notes, 0, 0
    # group refs that share a statement
    groups, cur = [], [toks[0]]
    for a, b in zip(toks, toks[1:]):
        if same_statement(content, a, b):
            cur.append(b)
        else:
            groups.append(cur)
            cur = [b]
    groups.append(cur)
    merged = 0
    drop = []  # spans to delete
    for g in groups:
        ids = []
        for t in g:
            if t.group(1) not in ids:
                ids.append(t.group(1))
        if len(ids) < 2:
            # same note cited twice in one sentence: keep only the last
            for t in g[:-1]:
                drop.append((t.start(), t.end()))
            continue
        last = g[-1]
        keep = last.group(1)
        parts = [str(by[i]['content']).strip() for i in ids if i in by]
        if keep in by:
            by[keep] = dict(by[keep], content=' '.join(parts))
        for t in g[:-1]:
            drop.append((t.start(), t.end()))
        for i in ids:
            if i != keep:
                by.pop(i, None)
        merged += len(ids) - 1
    out, pos = [], 0
    for s, e in sorted(drop):
        out.append(content[pos:s])
        pos = e
    out.append(content[pos:])
    content = ''.join(out)
    # renumber in order of first appearance
    order, renum = [], 0

    def num(m):
        nonlocal renum
        i = m.group(1)
        if i not in order:
            order.append(i)
        n = order.index(i) + 1
        if str(n) != m.group(2):
            renum += 1
        return m.group(0).replace('>' + m.group(2) + '</a>', '>' + str(n) + '</a>')

    content = REF.sub(num, content)
    new_notes = [by[i] for i in order if i in by]
    new_notes += [n for i, n in by.items() if i not in order]
    return content, new_notes, merged, renum


def posts(path):
    d = json.load(open(path))
    return d.get('posts', [d] if 'content' in d else [])


def main():
    apply = '--apply' in sys.argv
    files = sorted(glob.glob('inc/data/articles/*.json') + glob.glob('inc/data/revisions/*.json'))
    hits = 0
    for f in files:
        d = json.load(open(f))
        changed = False
        for p in d.get('posts', [d] if 'content' in d else []):
            raw = (p.get('meta') or {}).get('footnotes')
            if raw is None:
                raw = p.get('footnotes')
            is_str = isinstance(raw, str)
            notes = json.loads(raw) if is_str else (raw or [])
            c, n, merged, renum = fix(p.get('content', ''), notes)
            if n and 'data-fn="' in c and '<!-- wp:footnotes' not in c:
                c = c.rstrip() + '\n\n<!-- wp:footnotes /-->'  # Without the block the page has no list.
                print(f"{p.get('slug')}: no Footnotes block")
            if merged or renum or n != notes or c != p.get('content', ''):
                hits += 1
                print(f"{f.split('/')[-1]} {p.get('slug')}: {merged} merged, {renum} renumbered")
                if apply:
                    p['content'] = c
                    val = json.dumps(n, ensure_ascii=False) if is_str else n
                    if (p.get('meta') or {}).get('footnotes') is not None:
                        p['meta']['footnotes'] = val
                    else:
                        p['footnotes'] = val
                    changed = True
        if changed:
            open(f, 'w').write(json.dumps(d, indent=1, ensure_ascii=False) + '\n')
    print(f"{hits} post(s) {'fixed' if apply else 'need fixing'}")
    return 0 if (apply or not hits) else 1


if __name__ == '__main__':
    sys.exit(main())
