# Zdjęcia kafelków „Na co trenujesz?” i nowych slajdów banera (7.12.2026, po rozmowie z Danielem).
# Źródło: zdjęcia z aukcji Allegro Daniela (konto Sportodziez_GC), oryginały w
# /mnt/project-files/zdjecia-allegro/zastosowania-2026-12-07/ (nazwa = oferta-numer zdjęcia-hash).
# Zmieniamy tylko kadr (proporcje 4:5), rozmiar i kompresję. Samego produktu ani osoby nie ruszamy.
# Uruchomienie: python3 scripts/zastosowania/make-images.py <katalog z oryginałami>
#   kafelki -> public/img/uz/<nazwa>-320.webp i -640.webp
#   banery  -> public/img/p/<nazwa>-480/960/1440.webp (ten sam format co reszta zdjęć, srcset z lib/shop.ts)
import sys
from PIL import Image

SRC = sys.argv[1].rstrip('/') + '/'
# (plik źródłowy, nazwa, położenie kadru 4:5 w pionie: 0 = od góry, 1 = od dołu)
TILES_DAWNE = [  # nieużywane od 11.12.2026
  ('19035600683-15-055113be42.jpg', 'bieganie', .55),
  ('17897867169-12-8caf262348.jpg', 'rower', .5),
  ('19134039793-06-2e2ebedb45.jpg', 'outdoor', .4),
  ('19139968035-06-18ea0dba41.jpg', 'fitness', .6),
  ('18076015817-01-373767a546.jpg', 'trening', .55),
]
HERO = [
  ('18076512682-04-1bc2b7884d.jpg', 'hero-zestaw-meski-caly', .6),
  ('19058706073-05-ab69316e4f.jpg', 'hero-bieganie-park', .6),
  ('19113156372-03-887646b441.jpg', 'hero-damski-zestaw-caly', .3),
]

def crop45(im, pos):
  w, h = im.size
  ch = round(w * 5 / 4)
  if ch > h:  # za szerokie: tniemy boki
    cw = round(h * 4 / 5); left = (w - cw) // 2
    return im.crop((left, 0, left + cw, h))
  top = round((h - ch) * pos)
  return im.crop((0, top, w, top + ch))

# Kafelki od 11.12.2026 robi make-category-images.py (nowe zdjęcia wybrane przez Sebastiana). Tu zostają banery.

for f, name, pos in HERO:
  im = crop45(Image.open(SRC + f).convert('RGB'), pos)
  for w in (480, 960, 1440):
    im.resize((w, round(w * 5 / 4)), Image.LANCZOS).save(f'public/img/p/{name}-{w}.webp', quality=76, method=6)
  print('baner', name)
