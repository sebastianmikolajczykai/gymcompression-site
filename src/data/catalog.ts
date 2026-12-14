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
  ids?: number[];        // strona według zastosowania: własny dobór produktów w tej kolejności (sortowanie „Polecane”)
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

// Strony według zastosowania (Sebastian 14.12.2026): każdy kafelek „Wybierz według sportu” prowadzi do innego doboru
// i innej kolejności produktów, zamiast do tej samej listy zestawów. Dobór po opisach produktów (do czego służą),
// kolejność = co najbardziej przyda się w danym sporcie. Nowe adresy, więc bez starych przekierowań.
const USE = (path: string, name: string, h1: string, desc: string, intro: string, ids: number[]): Collection =>
  ({ path: `sport/${path}`, name, h1, title: `${h1} | Gym Compression`, desc, intro, woo: [], old: [], ownSeo: true, ids });
export const useCollections: Collection[] = [
  USE('bieganie', 'Bieganie', 'Odzież kompresyjna do biegania',
    'Odzież do biegania Gym Compression: spodenki z legginsami i kieszonką na telefon, lekkie zestawy 2w1, rashguardy, legginsy i bluzy na chłodne poranki.',
    'Na bieganie najbardziej przydają się spodenki z legginsami, lekka koszulka kompresyjna i bluza na chłodniejsze poranki.',
    [9018, 9014, 565, 9017, 1259, 524, 538, 1373, 1333, 9010, 1365, 1386, 9011, 9013, 567, 9012, 9019, 9008, 599]),
  USE('rower', 'Rower', 'Odzież kompresyjna na rower',
    'Odzież na rower Gym Compression: spodenki rowerowe z legginsami, rashguardy z długim rękawem, legginsy i zestawy 3w1, które nie krępują ruchów.',
    'Na rower najlepiej sprawdzają się spodenki z wbudowanymi legginsami, rashguard z długim rękawem i legginsy kompresyjne.',
    [9016, 9017, 1259, 9018, 9013, 9012, 9010, 9001, 1321, 1416, 1365, 1298, 1428, 565, 2134, 9014, 9011]),
  USE('outdoor', 'Outdoor i góry', 'Odzież kompresyjna na outdoor i w góry',
    'Odzież na trening w terenie i w góry: zestawy z bluzą z kapturem, rashguardy z długim rękawem i legginsy do łączenia warstw.',
    'Na dwór i w góry warto mieć warstwy: bluzę z kapturem, rashguard z długim rękawem i legginsy. Najwięcej dają zestawy 4w1 do 7w1.',
    [502, 9008, 9015, 599, 569, 596, 516, 625, 9011, 1279, 1422, 1292, 9010, 9001, 1443, 1365, 2148, 2122]),
  USE('fitness', 'Fitness i siłownia', 'Odzież kompresyjna na fitness i siłownię',
    'Odzież na siłownię i fitness: rashguardy z krótkim rękawem, szorty treningowe, zestawy 2w1 i 3w1 oraz komplety 5w1 Gym Compression i Spartan.',
    'Na siłownię wystarczy koszulka kompresyjna i szorty, a zestawy 3w1 i 5w1 dają strój na każdy trening.',
    [1373, 9009, 1333, 1345, 9019, 539, 523, 537, 567, 9014, 1259, 2161, 1982, 9008, 595, 598, 2122, 1404, 1365]),
  USE('pilka-nozna', 'Piłka nożna', 'Odzież kompresyjna do piłki nożnej',
    'Odzież do piłki nożnej: koszulki kompresyjne, spodenki z legginsami, zestawy 2w1 na trening oraz dziecięce komplety Spartan na WF i trening piłkarski.',
    'Na trening piłkarski przydaje się koszulka kompresyjna, spodenki z legginsami i legginsy na chłodniejsze dni. Są też komplety dla dzieci.',
    [539, 537, 535, 523, 9017, 1259, 1373, 1345, 1365, 9019, 9003, 9004, 9005, 9006, 9002]),
  USE('sporty-walki', 'Sporty walki', 'Odzież kompresyjna do sportów walki i MMA',
    'Odzież do sportów walki i MMA: rashguardy z długim i krótkim rękawem, zestawy Spartan z rashguardem, legginsami i szortami oraz spodenki z legginsami.',
    'Na sparing i trening MMA najważniejszy jest rashguard. Do niego legginsy i szorty, najlepiej w zestawie.',
    [9001, 9010, 1321, 1416, 1469, 1410, 1392, 1443, 1982, 2161, 2180, 2171, 2191, 2108, 9009, 1373, 1339, 1259, 1365]),
  USE('joga', 'Joga i stretching', 'Odzież na jogę i stretching',
    'Damska odzież na jogę, pilates i stretching Noir Fit: legginsy, topy sportowe, koszulki, longsleeve’y oraz zestawy z legginsami.',
    'Na jogę i stretching najlepiej sprawdzają się dopasowane legginsy i top albo koszulka, które nie przesuwają się przy ruchu.',
    [401, 403, 402, 411, 407, 410, 409, 404, 405, 406, 408, 626]),
  USE('trening-funkcjonalny', 'Trening funkcjonalny', 'Odzież kompresyjna na trening funkcjonalny i crossfit',
    'Odzież na trening funkcjonalny i crossfit: zestawy 3w1 i 4w1, rashguardy z taśmą Slip-Stop, spodenki z legginsami i szorty treningowe.',
    'Na trening funkcjonalny i crossfit przydaje się strój, który się nie podwija: rashguard z taśmą Slip-Stop, spodenki z legginsami i legginsy.',
    [567, 9013, 568, 9015, 1373, 9009, 1436, 1461, 9017, 1259, 9019, 1365, 2180, 2161, 9008, 597]),
];
collections.push(...useCollections);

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

// Próg darmowej dostawy kurierem i za pobraniem (12.12.2026 na prośbę Sebastiana, 13.12 zgoda Daniela; ten sam co w motywie Woo, gc_free_shipping_min).
// Paczkomat i punkt DPD za 0 zł od każdej kwoty.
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
