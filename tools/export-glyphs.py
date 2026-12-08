"""Exporte les contours de Geist Mono (OFL) en JSON, pour écrire du texte en SVG sans police."""
import json, sys
from fontTools.ttLib import TTFont
from fontTools.pens.svgPathPen import SVGPathPen
from fontTools.pens.transformPen import TransformPen

src = sys.argv[1]
chars = [chr(c) for c in range(32, 127)] + list('×→…·°')
out = {'unitsPerEm': None, 'advance': None, 'weights': {}}
for weight, name in (('400', 'GeistMono-Regular.ttf'), ('700', 'GeistMono-Bold.ttf')):
    f = TTFont(f'{src}/{name}')
    upem = f['head'].unitsPerEm
    cmap = f.getBestCmap(); gs = f.getGlyphSet()
    out['unitsPerEm'] = upem
    glyphs = {}
    for ch in chars:
        g = cmap.get(ord(ch))
        if g is None: continue
        out['advance'] = gs[g].width
        pen = SVGPathPen(gs, ntos=lambda v: str(int(round(v))))
        gs[g].draw(TransformPen(pen, (1, 0, 0, -1, 0, 0)))
        glyphs[ch] = pen.getCommands()
    out['weights'][weight] = glyphs
json.dump(out, open('data/glyphs.json', 'w'), ensure_ascii=False, separators=(',', ':'))
print(out['unitsPerEm'], out['advance'], {w: len(g) for w, g in out['weights'].items()})
