# Tła banera na komputerze: to samo zdjęcie z sesji Daniela powiększone, rozmyte i przyciemnione.
# Ostre zdjęcie osoby leży na tle jako osobna warstwa (cały pionowy kadr, wysokość 100% banera),
# więc żadna szerokość ekranu nie ucina twarzy. Samo zdjęcie (osoba, produkt) nie jest zmieniane.
# Lepsza jakość zdjęcia sparingu (hero-sporty-walki-hq-*.webp): oryginał 1600x2000 z gymcompression.pl
# (wp-content/uploads/2026/04/spartan-blue-and-black-koszulka2.webp) -> LANCZOS 2000x2500, UnsharpMask(1.8, 75, 2), kontrast 1.04.
# Uruchomienie: python3 scripts/hero/make-hero.py  -> public/img/hero/<nazwa>-bg.webp
from PIL import Image, ImageFilter, ImageEnhance
SRC = 'public/img/p/'
OUT = 'public/img/hero/'
W, H = 1200, 500
SLIDES = [
  ('2026-03-spartan-black-and-white-rashguard-dlugi-rekaw3', 'spartan'),
  ('2025-11-gymcompression-zestaw-meski-5w1-obsidian-black-koszulka-2', 'zestawy'),
  ('hero-sporty-walki-hq', 'sporty-walki'),
  ('allegro-3w1-gym-compression-noir-fit-bluza-top-legginsy-2', 'damskie'),
]
for src, name in SLIDES:
  im = Image.open(f'{SRC}{src}-1440.webp').convert('RGB')
  s = W / im.width; bg = im.resize((W, int(im.height * s)), Image.LANCZOS)
  top = int((bg.height - H) * .3); bg = bg.crop((0, top, W, top + H))
  bg = bg.filter(ImageFilter.GaussianBlur(30)); bg = ImageEnhance.Brightness(bg).enhance(.32)
  bg.save(f'{OUT}{name}-bg.webp', quality=70)
  print(name)
