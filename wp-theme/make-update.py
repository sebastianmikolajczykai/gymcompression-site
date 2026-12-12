#!/usr/bin/env python3
"""Paczka zmienionych plików motywu (JSON, base64 całości) do wgrania przez edytor motywu na kopii testowej.
Użycie: python3 wp-theme/make-update.py plik1 plik2 ... (ścieżki względem wp-theme/gymcompression)"""
import json, sys, base64, pathlib
root = pathlib.Path(__file__).parent / 'gymcompression'
data = {f: (root / f).read_text(encoding='utf-8') for f in sys.argv[1:]}
raw = json.dumps(data, ensure_ascii=False).encode('utf-8')
(pathlib.Path(__file__).parent / 'paczka' / 'update.b64.txt').write_text(base64.b64encode(raw).decode())
print(len(raw), list(data))
