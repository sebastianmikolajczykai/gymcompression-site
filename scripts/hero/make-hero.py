# Poziome kadry do banera ze zdjęć pionowych (sesje Daniela, 1440x1800).
# Tło: to samo zdjęcie powiększone, rozmyte i przyciemnione; na nim zdjęcie w pełnej wysokości z miękkimi krawędziami.
# Samo zdjęcie (osoba, produkt) nie jest zmieniane, tylko skalowane.
# Uruchomienie: python3 scripts/hero/make-hero.py  -> public/img/hero/<nazwa>-{2400,1600,960}.webp
import sys
from PIL import Image, ImageFilter, ImageEnhance, ImageDraw
SRC = 'public/img/p/'
OUT = 'public/img/hero/'
W, H = 2400, 1000
# (plik źródłowy, nazwa wyjściowa, środek zdjęcia w poziomie jako ułamek szerokości banera, przesunięcie w pionie)
SLIDES = [
  ('2026-04-spartan-black-and-grey-rashguard-1', 'spartan', .70, 0, 1.05),
  ('2025-11-gymcompression-zestaw-meski-5w1-obsidian-black-bluza-2', 'zestawy', .70, 0, 1.0),
  ('2026-04-spartan-blue-and-black-koszulka2', 'sporty-walki', .70, .02, 1.0),
  ('allegro-3w1-gym-compression-noir-fit-bluza-top-legginsy-3', 'damskie', .70, .02, 1.04),
]
def feather(w, h, edge):
  m = Image.new('L', (w, h), 255); d = ImageDraw.Draw(m)
  for i in range(edge):
    a = int(255 * (i / edge) ** 1.6)
    d.line([(i, 0), (i, h)], fill=a); d.line([(w - 1 - i, 0), (w - 1 - i, h)], fill=a)
  return m
for src, name, cx, dy, sc in SLIDES:
  im = Image.open(f'{SRC}{src}-1440.webp').convert('RGB')
  # tło
  s = W / im.width; bg = im.resize((W, int(im.height * s)), Image.LANCZOS)
  top = int((bg.height - H) * .3); bg = bg.crop((0, top, W, top + H))
  bg = bg.filter(ImageFilter.GaussianBlur(60)); bg = ImageEnhance.Brightness(bg).enhance(.3)
  # zdjęcie na pełną wysokość z zapasem (kadr od góry z przesunięciem dy)
  fh = int(H * sc); fw = int(im.width * fh / im.height)
  fg = im.resize((fw, fh), Image.LANCZOS)
  off = int(fh * dy); fg = fg.crop((0, off, fw, off + H))
  x = int(W * cx - fw / 2); x = min(x, W - fw)
  bg.paste(fg, (x, 0), feather(fw, H, 150))
  # ciemniejsza lewa strona pod tekst
  grad = Image.new('L', (W, 1)); 
  for i in range(W): grad.putpixel((i, 0), int(max(max(0, 1 - i / (W * .55)) ** 1.3 * 190, max(0, (i - W * .86) / (W * .14)) * 170)))
  bg = Image.composite(Image.new('RGB', (W, H), (24, 21, 22)), bg, grad.resize((W, H)))
  for w in (2400, 1600, 960):
    bg.resize((w, int(H * w / W)), Image.LANCZOS).save(f'{OUT}{name}-{w}.webp', quality=82)
  print(name)
