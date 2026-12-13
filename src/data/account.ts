// Konta klientów: ustawienia, mapowanie na WooCommerce.
// Prototyp jest statyczny: konto to sesja w localStorage tej przeglądarki (window.gcAcc w Base.astro),
// domyślnie nikt nie jest zalogowany i nie ma przykładowych danych ani zamówień.
// Po podłączeniu do sklepu te same pola i adresy obsłuży strona WooCommerce „Moje konto” ([woocommerce_my_account]).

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
