# Zdjęcia kafelków kategorii według zastosowania (wybór Sebastiana 11.12.2026, makieta zdjecia-kategorii-2026-12-11, wersja 6).
# Źródła i licencje: scripts/zastosowania/ZRODLA.md. Zmieniamy tylko kadr 4:5, rozmiar i kompresję.
# Uruchomienie: python3 scripts/zastosowania/make-category-images.py <katalog z plikami źródłowymi>
#   w katalogu pliki <nazwa>.jpg|png|webp, nazwy jak w NAMES
#   wynik: public/img/uz/<nazwa>-320/640.webp (prototyp) i wp-theme/gymcompression/assets/img/uz/ (motyw sklepu)
import sys, os, glob
from PIL import Image

SRC = sys.argv[1]
# nazwa -> położenie kadru 4:5 (0 = od lewej/góry, 1 = od prawej/dołu), jak w makiecie
NAMES = {
  'bieganie': .5, 'rower': .5, 'outdoor': .5, 'fitness': .5, 'trening': .5,
  'walki': .5, 'pilka': .5, 'zima': .5, 'joga': .44, 'dzieci': .5,
}
OUT = ['public/img/uz', 'wp-theme/gymcompression/assets/img/uz']

def crop45(im, pos):
  w, h = im.size
  if w / h > .8:  # za szerokie: tniemy boki
    cw = round(h * 4 / 5); left = round((w - cw) * pos)
    return im.crop((left, 0, left + cw, h))
  ch = round(w * 5 / 4); top = round((h - ch) * pos)
  return im.crop((0, top, w, top + ch))

for d in OUT:
  os.makedirs(d, exist_ok=True)
for name, pos in NAMES.items():
  f = [p for p in glob.glob(os.path.join(SRC, name + '.*'))]
  if not f:
    print('BRAK', name); continue
  im = crop45(Image.open(f[0]).convert('RGB'), pos)
  for w in (320, 640):
    out = im.resize((w, round(w * 5 / 4)), Image.LANCZOS)
    for d in OUT:
      out.save(f'{d}/{name}-{w}.webp', quality=76, method=6)
  print('kafelek', name, im.size)
