// Tłumaczenie opisów HTML (produkty, kategorie): każdy blok <p>, <li>, <h1-6> zamieniamy na tłumaczenie ze słownika.
// Klucze to wnętrze bloku z surowego opisu (przed fixHtml), wyciągnięte przez scripts/i18n/extract-desc.mjs.
import { t, type Lang } from './index';

const RE = /<(p|li|h[1-6])(\s[^>]*)?>((?:(?!<\/?(?:p|li|ul|ol|div|h[1-6])\b)[\s\S])*?)<\/\1>/g;

export function trHtml(lang: Lang, html = ''): string {
  if (lang === 'pl' || !html) return html;
  // Część opisów kategorii to sam tekst bez znaczników: tłumaczymy całość
  if (!html.includes('<')) return t(lang, html.trim());
  return html.replace(RE, (m, tag: string, attrs = '', inner: string) => {
    const s = inner.trim();
    if (!s) return m;
    return `<${tag}${attrs}>${t(lang, s)}</${tag}>`;
  });
}
