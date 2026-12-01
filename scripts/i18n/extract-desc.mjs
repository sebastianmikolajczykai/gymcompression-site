// Wyciąga bloki tekstu (wnętrze <p>, <li>, <h2-4>) z opisów produktów i kategorii do scripts/i18n/desc.json.
// Tłumaczenia: scripts/i18n/d*.tsv (indeks\ten\tuk), składa je merge.mjs. Ta sama funkcja blocks() jest w src/i18n/html.ts.
import fs from 'node:fs';
const read = (f) => JSON.parse(fs.readFileSync(new URL(f, import.meta.url), 'utf8'));
const pr = [...read('../../src/data/products.json'), ...read('../../src/data/allegro-products.json')];
const cats = read('../../src/data/categories.json');
const RE = /<(p|li|h[1-6])(\s[^>]*)?>((?:(?!<\/?(?:p|li|ul|ol|div|h[1-6])\b)[\s\S])*?)<\/\1>/g;
const out = [];
const seen = new Set();
for (const h of [...pr.map((p) => p.descHtml), ...cats.map((c) => c.descHtml)]) {
  for (const m of (h || '').matchAll(RE)) {
    const s = m[3].trim();
    if (!s || !/\p{L}/u.test(s.replace(/<[^>]+>/g, '')) || seen.has(s)) continue;
    seen.add(s); out.push(s);
  }
}
fs.writeFileSync(new URL('desc.json', import.meta.url), JSON.stringify(out, null, 1));
console.log('bloki:', out.length, 'znaki:', out.reduce((a, s) => a + s.length, 0));
