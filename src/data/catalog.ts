// Architektura sklepu: nowe, krótkie adresy kategorii + mapowanie na kategorie WooCommerce.
// `woo` = slugi kategorii w obecnym sklepie, `old` = obecne adresy (do przekierowań 301).
export interface Collection {
  path: string;          // nowy adres bez ukośników na końcu, np. "zestawy-kompresyjne/5w1"
  name: string;          // nazwa w menu / okruszkach
  h1: string;            // nagłówek strony
  woo: string[];         // kategorie WooCommerce, z których bierzemy produkty
  old: string[];         // stare adresy -> 301 na `path`
  parent?: string;
  intro: string;         // krótki lead nad listą (z opisu kategorii, bez nowych twierdzeń)
  noindex?: boolean;
  title?: string;        // tytuł strony (domyślnie: H1 + „| Gym Compression”)
  desc?: string;         // opis meta (≤160 znaków); domyślnie opis z kategorii WooCommerce
  ownSeo?: boolean;      // nie bierz opisu i meta z kategorii WooCommerce (np. kolekcja łącząca kilka kategorii)
  line?: 'Spartan' | 'Gym Compression'; // tylko produkty danej linii (po nazwie produktu)
  exclude?: string[];    // kategorie WooCommerce, których produkty pomijamy (np. zestawy w „pojedynczych”)
}

// Opisy meta podkategorii zestawów (≤160 znaków, bez nowych twierdzeń względem opisów w sklepie)
const ZESTAW_DESC: Record<string, string> = {
  '2w1': 'Zestawy kompresyjne 2w1 dla mężczyzn: dwa dopasowane elementy odzieży kompresyjnej w jednym komplecie. Najprostszy start z kompresją.',
  '3w1': 'Zestawy kompresyjne 3w1 dla mężczyzn: trzy elementy odzieży treningowej w jednym komplecie. Na siłownię, crossfit i sporty walki.',
  '4w1': 'Zestawy kompresyjne 4w1 Gym Compression i Spartan: cztery elementy odzieży treningowej w jednym komplecie dla mężczyzn.',
  '5w1': 'Zestawy kompresyjne 5w1 dla mężczyzn: pięć elementów odzieży treningowej na każdy rodzaj treningu. Sprawdź kolory i rozmiary.',
  '7w1': 'Zestaw kompresyjny 7w1 to najbardziej rozbudowany komplet Gym Compression: siedem elementów odzieży treningowej w jednym zamówieniu.',
};

export const collections: Collection[] = [
  {
    path: 'sklep',
    name: 'Wszystkie produkty',
    h1: 'Odzież kompresyjna',
    title: 'Odzież kompresyjna męska i damska | Gym Compression',
    desc: 'Odzież kompresyjna Gym Compression: zestawy, rashguardy, legginsy, spodenki i bluzy na siłownię, crossfit i sporty walki. Sprawdź ofertę.',
    woo: ['odziez-kompresyjna', 'odziez-meska', 'odziez-damska', 'odziez-dziecieca'],
    old: ['/shop/', '/product-category/odziez-kompresyjna/'],
    intro: 'Zestawy, rashguardy, legginsy, spodenki i bluzy kompresyjne Gym Compression.',
  },
  {
    path: 'odziez-kompresyjna-meska',
    name: 'Mężczyźni',
    h1: 'Odzież kompresyjna męska',
    title: 'Odzież kompresyjna męska na siłownię | Gym Compression',
    desc: 'Męska odzież kompresyjna: rashguardy, legginsy, spodenki, bluzy i zestawy od 2w1 do 7w1. Wsparcie mięśni i swoboda ruchu na każdym treningu.',
    woo: ['odziez-meska'],
    old: ['/product-category/odziez-kompresyjna/odziez-meska/'],
    intro: 'Męska odzież kompresyjna i termoaktywna na siłownię, sporty walki, crossfit i bieganie.',
  },
  {
    path: 'zestawy-kompresyjne',
    name: 'Zestawy',
    h1: 'Zestawy kompresyjne męskie',
    title: 'Zestawy kompresyjne męskie 2w1–7w1 | Gym Compression',
    desc: 'Zestawy kompresyjne męskie od 2w1 do 7w1: kompletny strój treningowy w jednym zamówieniu. Na siłownię, crossfit i MMA.',
    woo: ['zestawy-kompresyjne-meskie', 'zestawy-kompresyjne-meskie-2w1', 'zestawy-kompresyjne-meskie-3w1', 'zestawy-kompresyjne-meskie-4w1', 'zestawy-kompresyjne-meskie-5w1', 'zestawy-kompresyjne-meskie-7w1'],
    old: ['/product-category/odziez-kompresyjna/odziez-meska/zestawy-kompresyjne-meskie/'],
    parent: 'odziez-kompresyjna-meska',
    intro: 'Komplety od 2 do 7 elementów. Im więcej elementów, tym więcej konfiguracji na różne warunki i intensywność treningu.',
  },
  ...(['2w1', '3w1', '4w1', '5w1', '7w1'] as const).map((n) => ({
    path: `zestawy-kompresyjne/${n}`,
    name: `Zestawy ${n}`,
    h1: `Zestawy kompresyjne ${n}`,
    title: `Zestaw kompresyjny ${n} męski | Gym Compression`,
    desc: ZESTAW_DESC[n],
    woo: [`zestawy-kompresyjne-meskie-${n}`],
    old: [`/product-category/odziez-kompresyjna/odziez-meska/zestawy-kompresyjne-meskie/zestawy-kompresyjne-meskie-${n}/`],
    parent: 'zestawy-kompresyjne',
    intro: `Męskie zestawy kompresyjne ${n}: ${n.charAt(0)} ${n.charAt(0) === '2' || n.charAt(0) === '3' || n.charAt(0) === '4' ? 'elementy' : 'elementów'} w jednym komplecie.`,
  })),
  // Linia Spartan jako osobna zakładka (uwaga Michała 26.11.2026). Na liście „Wszystkie” zestawy Spartan są razem z Gym Compression.
  {
    path: 'zestawy-kompresyjne/spartan',
    name: 'Edycja Spartan',
    h1: 'Zestawy kompresyjne Spartan',
    title: 'Zestawy kompresyjne Spartan męskie | Gym Compression',
    desc: 'Zestawy kompresyjne z linii Spartan: komplety 2w1, 3w1, 4w1 i 5w1 dla mężczyzn na siłownię, crossfit i sporty walki. Rozmiary M–3XL.',
    woo: ['zestawy-kompresyjne-meskie', 'zestawy-kompresyjne-meskie-2w1', 'zestawy-kompresyjne-meskie-3w1', 'zestawy-kompresyjne-meskie-4w1', 'zestawy-kompresyjne-meskie-5w1', 'zestawy-kompresyjne-meskie-7w1'],
    old: [],
    ownSeo: true,
    line: 'Spartan',
    parent: 'zestawy-kompresyjne',
    intro: 'Zestawy z linii Spartan: od 2 do 5 elementów w jednym komplecie.',
  },
  // Linia Gym Compression jako druga marka obok Spartan (Sebastian 12.12.2026: na stronie głównej dwie marki zamiast 2w1 do 7w1).
  {
    path: 'zestawy-kompresyjne/gym-compression',
    name: 'Gym Compression',
    h1: 'Zestawy kompresyjne Gym Compression',
    title: 'Zestawy kompresyjne Gym Compression męskie | Gym Compression',
    desc: 'Zestawy kompresyjne z linii Gym Compression: komplety 2w1, 3w1, 4w1, 5w1 i 7w1 dla mężczyzn na siłownię, bieganie i sporty walki.',
    woo: ['zestawy-kompresyjne-meskie', 'zestawy-kompresyjne-meskie-2w1', 'zestawy-kompresyjne-meskie-3w1', 'zestawy-kompresyjne-meskie-4w1', 'zestawy-kompresyjne-meskie-5w1', 'zestawy-kompresyjne-meskie-7w1'],
    old: [],
    ownSeo: true,
    line: 'Gym Compression',
    parent: 'zestawy-kompresyjne',
    intro: 'Zestawy z linii Gym Compression: od 2 do 7 elementów w jednym komplecie.',
  },
  {
    path: 'rashguardy',
    name: 'Rashguardy',
    h1: 'Rashguardy kompresyjne',
    title: 'Rashguardy kompresyjne męskie | Gym Compression',
    desc: 'Rashguardy kompresyjne z krótkim i długim rękawem dla mężczyzn: na siłownię, BJJ, MMA i trening funkcjonalny.',
    woo: ['rashguardy-dlugi-rekaw', 'rashguardy-krotki-rekaw'],
    old: [],
    ownSeo: true,
    parent: 'odziez-kompresyjna-meska',
    intro: 'Rashguardy z krótkim i długim rękawem na siłownię, BJJ, MMA i trening funkcjonalny.',
  },
  {
    path: 'rashguardy/dlugi-rekaw',
    name: 'Długi rękaw',
    h1: 'Rashguardy z długim rękawem',
    title: 'Rashguard z długim rękawem męski na MMA i BJJ | Gym Compression',
    desc: 'Rashguardy z długim rękawem dla mężczyzn: kompresyjna koszulka na MMA, BJJ, kickboxing i crossfit. Chroni skórę i wspiera mięśnie.',
    woo: ['rashguardy-dlugi-rekaw'],
    old: ['/product-category/odziez-kompresyjna/odziez-meska/rashguardy-dlugi-rekaw/'],
    parent: 'rashguardy',
    intro: 'Rashguardy kompresyjne z długim rękawem.',
  },
  {
    path: 'rashguardy/krotki-rekaw',
    name: 'Krótki rękaw',
    h1: 'Rashguardy z krótkim rękawem',
    title: 'Rashguard z krótkim rękawem męski | Gym Compression',
    desc: 'Rashguardy z krótkim rękawem dla mężczyzn: lżejsza koszulka kompresyjna na siłownię, crossfit i cieplejsze treningi.',
    woo: ['rashguardy-krotki-rekaw'],
    old: ['/product-category/odziez-kompresyjna/odziez-meska/rashguardy-krotki-rekaw/'],
    parent: 'rashguardy',
    intro: 'Rashguardy kompresyjne z krótkim rękawem.',
  },
  {
    path: 'legginsy-kompresyjne',
    name: 'Legginsy',
    h1: 'Legginsy kompresyjne męskie',
    desc: 'Męskie legginsy kompresyjne Gym Compression: stabilizacja mięśni i komfort na siłowni, w bieganiu i sportach walki.',
    woo: ['legginsy'],
    old: ['/product-category/odziez-kompresyjna/odziez-meska/legginsy/'],
    parent: 'odziez-kompresyjna-meska',
    intro: 'Męskie legginsy i spodnie kompresyjne.',
  },
  {
    path: 'spodenki-kompresyjne',
    name: 'Spodenki',
    h1: 'Spodenki kompresyjne męskie',
    title: 'Spodenki kompresyjne i sportowe męskie | Gym Compression',
    desc: 'Spodenki kompresyjne i sportowe dla mężczyzn: swoboda ruchu i wsparcie mięśni na siłowni, w crossficie i sportach walki.',
    woo: ['spodenki'],
    old: ['/product-category/odziez-kompresyjna/odziez-meska/spodenki/'],
    parent: 'odziez-kompresyjna-meska',
    intro: 'Spodenki sportowe z wbudowanymi legginsami kompresyjnymi.',
  },
  {
    path: 'bluzy-kompresyjne',
    name: 'Bluzy',
    h1: 'Bluzy kompresyjne męskie',
    title: 'Bluzy kompresyjne męskie z kapturem | Gym Compression',
    desc: 'Męskie bluzy kompresyjne z kapturem, termoaktywne, na trening i na co dzień. Łączą styl streetwear z funkcjonalnością.',
    woo: ['bluzy'],
    old: ['/product-category/odziez-kompresyjna/odziez-meska/bluzy/'],
    parent: 'odziez-kompresyjna-meska',
    intro: 'Bluzy kompresyjne z kapturem.',
  },
  {
    path: 'odziez-kompresyjna-damska',
    name: 'Kobiety',
    h1: 'Odzież kompresyjna damska',
    desc: 'Damska odzież kompresyjna Gym Compression do treningu, sportu i aktywnego stylu życia. Sprawdź zestawy dla kobiet.',
    woo: ['odziez-damska', 'zestawy-kompresyjne-damskie', 'zestawy-kompresyjne-damskie-5w1'],
    old: ['/product-category/odziez-kompresyjna/odziez-damska/'],
    intro: 'Damska odzież kompresyjna: zestawy oraz pojedyncze legginsy, koszulki, longsleeve’y, topy i bluzy.',
  },
  {
    path: 'odziez-kompresyjna-damska/zestawy',
    name: 'Zestawy damskie',
    h1: 'Zestawy kompresyjne damskie',
    title: 'Zestawy kompresyjne damskie 2w1–5w1 | Gym Compression',
    desc: 'Damskie zestawy kompresyjne Gym Compression: komplety 2w1, 3w1 i 5w1 z legginsami, koszulką, longsleeve’em, topem lub bluzą.',
    woo: ['zestawy-kompresyjne-damskie', 'zestawy-kompresyjne-damskie-5w1'],
    old: [
      '/product-category/odziez-kompresyjna/odziez-damska/zestawy-kompresyjne-damskie/',
      '/product-category/odziez-kompresyjna/odziez-damska/zestawy-kompresyjne-damskie/zestawy-kompresyjne-damskie-5w1/',
    ],
    ownSeo: true,
    parent: 'odziez-kompresyjna-damska',
    intro: 'Damskie komplety kompresyjne: kilka elementów w jednym zamówieniu.',
  },
  {
    path: 'odziez-kompresyjna-damska/pojedyncze',
    name: 'Pojedyncze elementy',
    h1: 'Damska odzież kompresyjna: pojedyncze elementy',
    title: 'Legginsy, koszulki i bluzy kompresyjne damskie | Gym Compression',
    desc: 'Pojedyncza damska odzież kompresyjna Gym Compression: legginsy, koszulka, longsleeve, top sportowy i bluza z kapturem.',
    woo: ['odziez-damska'],
    exclude: ['zestawy-kompresyjne-damskie', 'zestawy-kompresyjne-damskie-5w1'],
    old: [],
    ownSeo: true,
    parent: 'odziez-kompresyjna-damska',
    intro: 'Legginsy, koszulki, longsleeve’y, topy i bluzy do skompletowania po swojemu.',
  },
  // Zestaw dziecięcy 5w1 Spartan z aukcji Allegro Daniela (29.11.2026). Kategorii nie ma w obecnym sklepie, więc bez starych adresów.
  {
    path: 'odziez-kompresyjna-dziecieca',
    name: 'Dzieci',
    h1: 'Odzież kompresyjna dla dzieci',
    title: 'Zestaw kompresyjny dla dzieci na WF i trening | Gym Compression',
    desc: 'Dziecięca odzież kompresyjna Gym Compression: zestaw 5w1 Spartan na WF, piłkę nożną i bieganie. Rozmiary S–XL dla dzieci 132–164 cm.',
    woo: ['odziez-dziecieca'],
    old: [],
    ownSeo: true,
    intro: 'Komplety sportowe dla dzieci na WF, trening piłkarski i bieganie. Rozmiar dobierzesz po wzroście i wadze dziecka.',
  },
];

export const byPath = (p: string) => collections.find((c) => c.path === p);

// Główne menu wzorem sport2000.pl (zrzut od Sebastiana 1.12.2026): Nowości, Męskie, Damskie, Dziecięce.
// Rodzaje odzieży są w podmenu (na komputerze panel z kolumnami, na telefonie drugi ekran ze strzałką).
// „Nowości” prowadzą do wszystkich produktów, które domyślnie są sortowane od najnowszych.
export interface NavLink { path: string; label?: string; sub?: boolean }
export interface NavItem { label: string; path: string; cols?: { title: string; links: NavLink[] }[]; all?: string; hot?: boolean }
const SETS: NavLink[] = [
  { path: 'zestawy-kompresyjne', label: 'Wszystkie zestawy' },
  ...['2w1', '3w1', '4w1', '5w1', '7w1'].map((n) => ({ path: `zestawy-kompresyjne/${n}` })),
  { path: 'zestawy-kompresyjne/gym-compression' },
  { path: 'zestawy-kompresyjne/spartan' },
];
export const mainNav: NavItem[] = [
  { label: 'Nowości', path: 'sklep' },
  {
    label: 'Męskie', path: 'odziez-kompresyjna-meska', all: 'Cała odzież męska',
    cols: [
      { title: 'Zestawy', links: SETS },
      { title: 'Odzież', links: [
        { path: 'rashguardy' },
        { path: 'rashguardy/krotki-rekaw', sub: true },
        { path: 'rashguardy/dlugi-rekaw', sub: true },
        { path: 'legginsy-kompresyjne' },
        { path: 'spodenki-kompresyjne' },
        { path: 'bluzy-kompresyjne' },
      ] },
    ],
  },
  {
    label: 'Damskie', path: 'odziez-kompresyjna-damska', all: 'Cała odzież damska',
    cols: [{ title: 'Odzież', links: [{ path: 'odziez-kompresyjna-damska/zestawy' }, { path: 'odziez-kompresyjna-damska/pojedyncze' }] }],
  },
  // Dziecięce mają jedną kategorię, więc bez rozwijanego panelu (wcześniej dwa linki prowadziły na tę samą stronę).
  { label: 'Dziecięce', path: 'odziez-kompresyjna-dziecieca' },
  // Wyróżniona na czerwono ostatnia pozycja (na sport2000.pl to „Marki”, u nas zestawy, główny produkt sklepu).
  { label: 'Zestawy', path: 'zestawy-kompresyjne', all: 'Wszystkie zestawy', hot: true, cols: [{ title: 'Zestawy', links: SETS.slice(1) }] },
];

// Dostawa: ceny ze strony „Wysyłka i dostawa” obecnego sklepu (gymcompression.pl/wysylka-i-dostawa/, sprawdzone 26.11.2026).
// Darmowa dostawa do Paczkomatu i punktu DPD bez progu kwotowego (strona nie podaje progu).
export const shipping = [
  { name: 'InPost Paczkomat', price: 0 },
  { name: 'DPD Punkt odbioru', price: 0 },
  { name: 'Kurier InPost lub DPD', price: 9.99 },
  { name: 'Za pobraniem (InPost lub DPD)', price: 14.99 },
];

// Próg darmowej dostawy kurierem (12.12.2026 na prośbę Sebastiana; ten sam co w motywie Woo, gc_free_shipping_min).
// Paczkomat i punkt DPD są dziś za 0 zł od każdej kwoty; czy tak zostaje, decyduje Daniel.
export const FREE_SHIP_MIN = 300;

// Dane firmy z obecnej stopki gymcompression.pl
export const company = {
  name: 'Gym Compression',
  street: 'ul. Karola Szajnochy 3a',
  postal: '38-200',
  city: 'Jasło',
  phone: '+48 888 269 999',
  email: 'gymcompression@gmail.com',
};
