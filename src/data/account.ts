// Konta klientów: ustawienia, mapowanie na WooCommerce i przykładowe dane do ekranów pokazowych.
// Prototyp jest statyczny: nikt się tu nie loguje, formularze niczego nie wysyłają.
// Po podłączeniu do sklepu te same pola i adresy obsłuży strona WooCommerce „Moje konto” ([woocommerce_my_account]).
import { products } from '../lib/shop';

export const account = {
  // Bez rabatu za założenie konta (decyzja Sebastiana 1.12.2026): konto to sama możliwość, z korzyściami jak historia zamówień i zapisany koszyk.
  // Pusty = tryb pokazowy (formularze pokazują komunikat zamiast logowania).
  live: false,
};

// Adresy w prototypie = slug strony konta + slugi punktów końcowych WooCommerce
// (WooCommerce > Ustawienia > Zaawansowane > Punkty końcowe konta). Klucz = nazwa punktu końcowego w WooCommerce.
export const ACCOUNT_BASE = 'moje-konto';
export const endpoints = {
  dashboard: 'panel',              // w WooCommerce to sam /moje-konto/ po zalogowaniu; w prototypie osobny adres, bo nie ma sesji
  orders: 'zamowienia',
  wishlist: 'ulubione',            // własny punkt końcowy motywu (wp-theme/gymcompression/inc/favorites.php)
  'view-order': 'zamowienie',      // /moje-konto/zamowienie/<numer>/
  'edit-address': 'adresy',        // /moje-konto/adresy/<rozliczeniowy|wysylkowy>/
  'edit-account': 'dane',
  'lost-password': 'zapomniane-haslo',
  'customer-logout': 'wyloguj',
} as const;
export const addressSlug = { billing: 'rozliczeniowy', shipping: 'wysylkowy' } as const;
export const accPath = (ep?: keyof typeof endpoints, extra = '') => [ACCOUNT_BASE, ep && endpoints[ep], extra].filter(Boolean).join('/');

// Menu konta w kolejności jak woocommerce-MyAccount-navigation
export const accountNav: { ep: keyof typeof endpoints; label: string }[] = [
  { ep: 'dashboard', label: 'Panel' },
  { ep: 'orders', label: 'Zamówienia' },
  { ep: 'wishlist', label: 'Ulubione' },
  { ep: 'edit-address', label: 'Adresy' },
  { ep: 'edit-account', label: 'Dane konta' },
];

// ===== Przykładowe dane (tylko do pokazu, fikcyjna osoba) =====
export const demoCustomer = {
  first: 'Jan', last: 'Kowalski', display: 'Jan', email: 'jan.kowalski@example.com', phone: '500 000 000',
  billing: { first: 'Jan', last: 'Kowalski', company: '', country: 'Polska', address1: 'ul. Przykładowa 1', address2: 'm. 2', postcode: '00-001', city: 'Warszawa', phone: '500 000 000', email: 'jan.kowalski@example.com' },
  shipping: null as null | Record<string, string>,
};

// Statusy zamówień WooCommerce (wc-pending, wc-processing, wc-completed)
export type OrderStatus = 'pending' | 'processing' | 'completed';
export const statusLabel: Record<OrderStatus, string> = { pending: 'Oczekuje na płatność', processing: 'W realizacji', completed: 'Zrealizowane' };

const bySlug = (s: string) => products.find((p) => p.slug === s)!;
// Ceny i nazwy z katalogu prototypu; dostawa: Paczkomat InPost 0 zł, kurier 9,99 zł (koszyk sklepu, sprawdzone 1.12.2026).
const mk = (number: number, date: string, status: OrderStatus, items: [string, string, number][], ship: { name: string; cost: number }) => {
  const lines = items.map(([slug, size, qty]) => { const p = bySlug(slug); return { p, size, qty, total: Math.round(p.price * qty * 100) / 100 }; });
  const sub = Math.round(lines.reduce((s, l) => s + l.total, 0) * 100) / 100;
  return { number, date, status, lines, ship, sub, total: Math.round((sub + ship.cost) * 100) / 100, payment: 'Przelewy24' };
};
export const demoOrders = [
  mk(10482, '2026-11-27', 'processing', [['5w1-gym-compression-obsidian-black', 'L', 1], ['legginsy-gym-compression-prime-black', 'L', 1]], { name: 'Paczkomat InPost', cost: 0 }),
  mk(10317, '2026-10-14', 'completed', [['rashguard-z-dlugim-rekawem-gym-compression-blue-shadow', 'L', 1]], { name: 'Kurier', cost: 9.99 }),
  mk(10155, '2026-08-30', 'completed', [['2w1-gym-compression-prime-black', 'L', 2]], { name: 'Paczkomat InPost', cost: 0 }),
];
export type DemoOrder = (typeof demoOrders)[number];
