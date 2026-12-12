# Kafelki płci na górze strony głównej (Mężczyźni, Kobiety, Dzieci), wzorem sport2000.pl.
# Zdjęcia z sesji produktowych Daniela (sklep i Allegro), tylko kadr 4:5 i rozmiar, produkt bez zmian.
# Wynik: public/img/plec/<nazwa>-320/640.webp oraz kopia w motywie wp-theme/gymcompression/assets/img/plec/.
import sys
from pathlib import Path
from PIL import Image

ROOT = Path(__file__).resolve().parents[2]
SRC = ROOT / 'public/img/p'
OUT = [ROOT / 'public/img/plec', ROOT / 'wp-theme/gymcompression/assets/img/plec']
# nazwa: (plik źródłowy bez -1440.webp, pionowe położenie kadru 0..1)
TILES = {
    'mezczyzni': ('2025-10-gymcompression-zestaw-meski-4w1-eclipse-grey-legginsy', 0.35),
    'kobiety': ('allegro-2w1-gym-compression-noir-fit-koszulka-legginsy-3', 0.35),
    'dzieci': ('allegro-5w1-spartan-dzieciecy-7', 0.3),
}
for name, (base, ypos) in TILES.items():
    im = Image.open(SRC / f'{base}-1440.webp').convert('RGB')
    w, h = im.size
    tw, th = (w, round(w * 5 / 4)) if w * 5 / 4 <= h else (round(h * 4 / 5), h)
    x = (w - tw) // 2
    y = round((h - th) * ypos)
    crop = im.crop((x, y, x + tw, y + th))
    for o in OUT:
        o.mkdir(parents=True, exist_ok=True)
        for size in (320, 640):
            crop.resize((size, size * 5 // 4), Image.LANCZOS).save(o / f'{name}-{size}.webp', 'WEBP', quality=80, method=6)
    print(name, im.size, '->', crop.size)
