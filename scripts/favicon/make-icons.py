"""Zestaw favicon: pełne logo GYM COMPRESSION (białe) na czarnym zaokrąglonym kwadracie (decyzja Sebastiana 15.12.2026).
Uruchom: python3 scripts/favicon/make-icons.py  -> public/ i wp-theme/gymcompression/assets/img/icons/"""
import os
from PIL import Image, ImageDraw

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
N = 512
src = Image.new('RGBA', (N, N), (0, 0, 0, 0))
ImageDraw.Draw(src).rounded_rectangle([0, 0, N - 1, N - 1], 96, fill='#101315')
logo = Image.open(os.path.join(ROOT, 'public/img/logo-white.png')).convert('RGBA')
logo = logo.crop(logo.getbbox())
w = 452
logo = logo.resize((w, round(w * logo.height / logo.width)), Image.LANCZOS)
src.paste(logo, ((N - logo.width) // 2, (N - logo.height) // 2), logo)
outs = [os.path.join(ROOT, 'public'), os.path.join(ROOT, 'wp-theme/gymcompression/assets/img/icons')]
files = {'favicon-32.png': 32, 'icon-192.png': 192, 'icon-512.png': 512, 'apple-touch-icon.png': 180}
for d in outs:
    os.makedirs(d, exist_ok=True)
    for name, s in files.items():
        src.resize((s, s), Image.LANCZOS).save(os.path.join(d, name))
    src.save(os.path.join(d, 'favicon.ico'), sizes=[(16, 16), (32, 32), (48, 48)])
print('ok')
