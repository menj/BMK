import json,re,sys,html
W="delve realm harness unlock tapestry paradigm cutting-edge revolutionize intricate showcasing crucial pivotal surpass meticulously vibrant unparalleled underscore underscores leverage synergy innovative testament commendable meticulous highlight highlights emphasize boast groundbreaking foster showcase enhance holistic garner pioneering unleash versatile transformative redefine seamless robust empower streamline elevate unprecedented dynamic enduring interplay valuable captivate genuinely navigate bolstered nestled bustling unveiling demystify poised unravel beacon enrich multifaceted tailored utilize hone journey embark furthermore additionally moreover straightforward".split()
P=[r"\bserves as\b",r"\bstands as\b",r"\bin order to\b",r"\bthat said\b",r"\bin other words\b",r"\bin summary\b",r"\boverall\b",r"\bnot only\b",r"\bis not [^.;]{1,80}[;.,] (?:it|they|he|this) (?:is|are|was|were)\b",r"\bnot [^.;]{1,60}, but\b",r"\.\s(?:Not|No)\b[^.]{0,40}\.",r"\bisn't|n't\b",r"—",r"\bwe (?:do not|leave|claim)\b"]
for f in sys.argv[1:]:
    t=json.dumps(json.load(open(f)),ensure_ascii=False);t=html.unescape(re.sub(r'<[^>]+>','',t))
    for w in W:
        for m in re.finditer(r'\b'+w+r'\b',t,re.I): print(f.split('/')[-1][8:30],'W',t[max(0,m.start()-60):m.end()+40].replace('\\n',' '))
    for p in P:
        for m in re.finditer(p,t,re.I): print(f.split('/')[-1][8:30],'P',t[max(0,m.start()-50):m.end()+60].replace('\\n',' '))
