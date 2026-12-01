// Indeks wyszukiwarki (statyczny plik JSON): produkty i kategorie we wszystkich językach.
// Wyszukiwanie działa w przeglądarce (src/components/Search.astro, strona /szukaj/).
import { collections } from '../data/catalog';
import { products, inCollection, href, productPath, imgSrc, kind, line } from '../lib/shop';
import { LANGS, t, pname } from '../i18n';

const per = <T,>(f: (l: (typeof LANGS)[number]) => T) => Object.fromEntries(LANGS.map((l) => [l, f(l)]));

export function GET() {
  const data = {
    p: products.map((p) => ({
      n: per((l) => pname(l, p.name)),
      k: per((l) => t(l, kind(p))),
      c: per((l) => [...new Set(collections.filter((c) => c.path !== 'sklep' && inCollection(c).some((x) => x.id === p.id)).map((c) => t(l, c.name)))].join(' ')),
      u: per((l) => href(productPath(p), l)),
      i: imgSrc(p.images[0].base, 480),
      pr: p.price,
      s: `${p.sizes[0]}–${p.sizes.at(-1)}`,
      o: p.inStock ? 1 : 0,
      ln: line(p),
    })),
    c: collections.filter((c) => !c.noindex && inCollection(c).length).map((c) => ({
      n: per((l) => t(l, c.name)),
      h: per((l) => t(l, c.h1)),
      u: per((l) => href(c.path, l)),
      q: inCollection(c).length,
    })),
  };
  return new Response(JSON.stringify(data), { headers: { 'Content-Type': 'application/json; charset=utf-8' } });
}
