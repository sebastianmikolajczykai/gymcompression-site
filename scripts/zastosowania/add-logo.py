# Znak S Gym Compression na zdjęciach kafelków sportów (wariant A, wybór Sebastiana 14.12.2026).
# Logo dodajemy tylko tam, gdzie prawdziwe produkty GC mają nadruk i jest on widoczny na zdjęciu:
#   koszulka lewa pierś, spodenki 2w1 dół lewej nogawki, legginsy damskie lewe biodro.
# Bez logo: outdoor (nogi od tyłu), walki (plecy, nie nasze spodenki), piłka (zielona koszulka nie jest produktem GC), joga (do góry nogami).
# To nakładka na zdjęcie, nie zdjęcie prawdziwego nadruku.
# Uruchomienie: python3 scripts/zastosowania/add-logo.py <katalog źródeł jak dla make-category-images.py> <plik logo IMG_7637.JPEG>
import sys
import numpy as np
from PIL import Image, ImageFilter

SRC, LOGO = sys.argv[1], sys.argv[2]
CROP = {'bieganie': .5, 'rower': .5, 'fitness': .5, 'trening': .5, 'dzieci': .5}
# miejsca w układzie 800x1000 kadru 4:5: (środek x, środek y, szerokość, obrót w stopniach, jasność nadruku)
SPOTS = {
  'bieganie': [(448, 243, 24, -6, 140)],
  'rower': [(360, 494, 24, -18, 115)],
  'fitness': [(447, 246, 24, 0, 130), (452, 552, 21, 0, 115)],
  'trening': [(478, 518, 24, -30, 130)],
  'dzieci': [(445, 520, 22, -6, 160)],
}
OUT = ['public/img/uz', 'wp-theme/gymcompression/assets/img/uz']

def crop45(im, pos):
  w, h = im.size
  if w / h > .8:
    cw = round(h * 4 / 5); l = round((w - cw) * pos); return im.crop((l, 0, l + cw, h))
  ch = round(w * 5 / 4); t = round((h - ch) * pos); return im.crop((0, t, w, t + ch))

mark = Image.open(LOGO).convert('L').crop((680, 1028, 1788, 1782))  # sam znak S, bez napisu
for name, pos in CROP.items():
  im = crop45(Image.open(f'{SRC}/{name}.jpg').convert('RGB'), pos)
  k = im.size[0] / 800
  for cx, cy, w, rot, gray in SPOTS[name]:
    lw = round(w * k)
    m = mark.resize((lw, round(lw * mark.size[1] / mark.size[0])), Image.LANCZOS)
    m = m.rotate(rot, Image.BICUBIC, expand=True).filter(ImageFilter.GaussianBlur(max(.4, .35 * k)))
    x0, y0 = round(cx * k - m.size[0] / 2), round(cy * k - m.size[1] / 2)
    box = (x0, y0, x0 + m.size[0], y0 + m.size[1])
    reg = np.asarray(im.crop(box)).astype(np.float32)
    lum = Image.fromarray(reg.mean(2).astype(np.uint8)).filter(ImageFilter.GaussianBlur(3 * k))
    bl = np.asarray(lum).astype(np.float32)
    shade = np.clip((bl + 8) / (bl.mean() + 8), .65, 1.35) ** .7  # zachowuje fałdy materiału
    col = np.clip(gray * shade, 0, 255)[..., None]
    a = (np.asarray(m).astype(np.float32) / 255)[..., None] * .88
    im.paste(Image.fromarray((reg * (1 - a) + col * a).astype(np.uint8)), box[:2])
  for wpx in (320, 640):
    out = im.resize((wpx, round(wpx * 5 / 4)), Image.LANCZOS)
    for d in OUT:
      out.save(f'{d}/{name}-{wpx}.webp', quality=76, method=6)
  print('logo', name)
