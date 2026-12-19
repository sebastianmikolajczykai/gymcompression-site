"""Zestaw favicon z oryginalnego znaku S marki Gym Compression (Site Icon ze sklepu, 512 px).
Uruchom: python3 scripts/favicon/make-icons.py  -> public/ i wp-theme/gymcompression/assets/img/icons/"""
import os
from PIL import Image

ROOT = os.path.dirname(os.path.dirname(os.path.dirname(os.path.abspath(__file__))))
src = Image.open(os.path.join(ROOT, 'scripts/favicon/znak-gc-512.webp')).convert('RGB')
outs = [os.path.join(ROOT, 'public'), os.path.join(ROOT, 'wp-theme/gymcompression/assets/img/icons')]
files = {'favicon-32.png': 32, 'icon-192.png': 192, 'icon-512.png': 512, 'apple-touch-icon.png': 180}
for d in outs:
    os.makedirs(d, exist_ok=True)
    for name, s in files.items():
        src.resize((s, s), Image.LANCZOS).save(os.path.join(d, name))
    src.save(os.path.join(d, 'favicon.ico'), sizes=[(16, 16), (32, 32), (48, 48)])
print('ok')
