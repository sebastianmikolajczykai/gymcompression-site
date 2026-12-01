#!/usr/bin/env python3
"""Pierwsze zdjęcie zestawu na białym tle z oryginału Allegro (wzór Michała, 1.12.2026).

Tylko kadr, tło i rozmiar: przycina pusty biały margines, centruje na czysto białym
kwadracie 1440x1440 (jak pozostałe zestawy Gym Compression) i zapisuje 480/960/1440 webp.
Samego produktu nie zmienia. Uzupełnia src/data/allegro-images.json.

Użycie: python3 scripts/allegro/make-first-white.py <folder z oryginałami Allegro>
"""
import json, sys
from pathlib import Path
import numpy as np
from PIL import Image

ROOT = Path(__file__).resolve().parents[2]
SRC = Path(sys.argv[1])
MAP = json.loads((Path(__file__).parent / 'first-white.json').read_text())
OUT = ROOT / 'public/img/p'
IMGS = ROOT / 'src/data/allegro-images.json'
products = {p['slug']: p for p in json.loads((ROOT / 'src/data/products.json').read_text())}
images = json.loads(IMGS.read_text())
SIZE, MARGIN = 1440, 0.03

for slug, m in MAP.items():
    if slug.startswith('_'):
        continue
    im = Image.open(SRC / m['file']).convert('RGB')
    a = np.asarray(im)
    mask = a.min(axis=2) < 240           # wszystko, co nie jest tłem
    ys, xs = np.where(mask)
    im = im.crop((xs.min(), ys.min(), xs.max() + 1, ys.max() + 1))
    inner = int(SIZE * (1 - 2 * MARGIN))
    im.thumbnail((inner, inner), Image.LANCZOS)
    canvas = Image.new('RGB', (SIZE, SIZE), (255, 255, 255))
    canvas.paste(im, ((SIZE - im.width) // 2, (SIZE - im.height) // 2))
    base = f'allegro-{slug}'
    for w in (480, 960, 1440):
        canvas.resize((w, w), Image.LANCZOS).save(OUT / f'{base}-{w}.webp', 'WEBP', quality=82, method=6)
    name = products[slug]['name']
    images[slug] = {'base': base, 'w': SIZE, 'h': SIZE, 'alt': name, 'replaceFirst': True,
                    'original': f"https://a.allegroimg.com/original/{m['hash']}/{slug}", 'allegroOffer': m['offer']}
    print('ok', slug, '<-', m['file'])

IMGS.write_text(json.dumps(images, ensure_ascii=False, indent=1) + '\n')
