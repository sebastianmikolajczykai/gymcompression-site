// Poprawki danych pobranych z WooCommerce (fetch-data.mjs nadpisuje products.json, więc poprawki trzymamy tutaj).
// Źródło: analiza SEO sklepu z 23.11.2026 (projekt: wdrozenie-seo-sklep/produkty-tytuly.csv). Te same zmiany są do wprowadzenia w WooCommerce.
// - seoTitle: bez podwójnej marki „Gym Compression … | Gym Compression”, słowo „kompresyjne” przy bluzach i legginsach, rozdzielone tytuły Street Hood.
// - seoDesc: tylko poprawki literówek („meżczyzn”, „material”).
// - 5w1-spartan-black.short: w sklepie był opis zestawu 2w1 Spartan Blitz; skład z długiego opisu tego produktu.
// - name: tylko literówka „Streed” → „Street” (zmiany nazw produktów są decyzją Daniela).
export const productOverrides: Record<string, { short?: string; seoTitle?: string; seoDesc?: string; name?: string; lowest30?: number }> = {
  '2w1-gym-compression-active-graphite-plus': {"seoTitle": "Zestaw kompresyjny 2w1 Active Graphite Plus – Gym Compression"},
  '2w1-gym-compression-prime-black-plus': {"seoTitle": "Zestaw sportowy męski 2w1 Prime Black Plus – Gym Compression", "seoDesc": "Zestaw sportowy męski 2w1 Prime Black Plus – rozbudowany strój kompresyjny. Termoaktywny materiał, spodenki kompresyjne. Idealny na siłownię i rower. Sprawdź!"},
  '2w1-gym-compression-street-hood': {"seoTitle": "Zestaw kompresyjny 2w1 Street Hood – Gym Compression"},
  '2w1-gym-compression-street-hood-plus': {"seoTitle": "Zestaw kompresyjny 2w1 Street Hood Plus – Gym Compression"},
  '3w1-spartan-black-grey': {"seoTitle": "Spartan komplet treningowy 3w1 Black & Grey – Gym Compression"},
  '3w1-spartan-grey-camo': {"seoTitle": "Spartan odzież kompresyjna 3w1 Grey & Camo – Gym Compression"},
  '3w1-spartan-titanic-black': {"seoDesc": "Spartan zestaw 3w1 kompresyjny Titanic Black – trzy elementy odzieży męskiej na siłownię i sporty walki. Termoaktywny materiał. Rozmiary M-3XL. Sprawdź teraz!"},
  '4w1-gym-compression-eclipse-grey': {"seoTitle": "Zestaw kompresyjny 4w1 siłownia Eclipse Grey – Gym Compression"},
  '5w1-gym-compression-black-white': {"seoTitle": "Kompresyjny strój treningowy 5w1 Black & White – Gym Compression"},
  '5w1-gym-compression-noir-fit': {"seoTitle": "Zestaw kompresyjny 5w1 Noir Fit – Gym Compression"},
  '5w1-gym-compression-obsidian-black': {"seoDesc": "Odzież sportowa 5w1 Obsidian Black dla mężczyzn – 5 elementów, termoaktywny materiał, szybkie schnięcie. Na siłownię i sporty walki. Kup!"},
  '5w1-gym-compression-olive-black': {"seoTitle": "Zestaw kompresyjny 5w1 crossfit Olive Black – Gym Compression"},
  '5w1-spartan-black': {"short": "Zestaw kompresyjny 5w1 Spartan Black – bluza z kapturem, rashguard z krótkim rękawem, rashguard z długim rękawem, spodnie kompresyjne i spodenki sportowe. Oddychający, szybkoschnący materiał i wsparcie mięśni podczas każdego treningu."},
  '5w1-spartan-black-grey': {"seoDesc": "Spartan komplet treningowy 5w1 Black Grey – kompresyjna odzież męska na siłowni i crossfit. 5 elementów, termoaktywny materiał. Rozmiary M-3XL. Kup!"},
  '5w1-spartan-grey-camo': {"seoTitle": "Spartan strój sportowy 5w1 Grey & Camo – Gym Compression"},
  'bluza-gym-compression-black-pixel': {"seoTitle": "Bluza kompresyjna z kapturem Black Pixel | Gym Compression"},
  'bluza-gym-compression-blackwhite': {"seoTitle": "Bluza kompresyjna z kapturem Black & White | Gym Compression"},
  'bluza-gym-compression-obsidian-black': {"seoTitle": "Bluza kompresyjna z kapturem Obsidian Black | Gym Compression"},
  'bluza-gym-compression-olive-black': {"seoTitle": "Bluza kompresyjna z kapturem Olive Black | Gym Compression"},
  'bluza-gym-compression-shadow-matrix': {"seoTitle": "Bluza kompresyjna z kapturem Shadow Matrix | Gym Compression"},
  'bluza-gym-compression-urban-grey': {"seoTitle": "Bluza kompresyjna z kapturem Urban Grey | Gym Compression"},
  'bluza-kompresyjna-gym-compression-blue-shadow': {"seoTitle": "Bluza kompresyjna z kapturem Blue Shadow | Gym Compression"},
  'legginsy-gym-compression-blue-shadow': {"seoTitle": "Legginsy kompresyjne męskie Blue Shadow | Gym Compression"},
  'legginsy-gym-compression-eclipse-grey': {"seoTitle": "Legginsy kompresyjne męskie Eclipse Grey | Gym Compression"},
  'legginsy-gym-compression-prime-black': {"seoTitle": "Legginsy kompresyjne męskie Prime Black | Gym Compression"},
  'legginsy-gym-compression-shadow-matrix': {"seoTitle": "Legginsy kompresyjne męskie Shadow Matrix | Gym Compression"},
  'rashguard-z-dlugim-rekawem-gym-compression-black-pixel': {"seoTitle": "Rashguard z długim rękawem Black Pixel | Gym Compression"},
  'rashguard-z-dlugim-rekawem-gym-compression-blackwhite': {"seoTitle": "Rashguard z długim rękawem Black & White | Gym Compression"},
  'rashguard-z-dlugim-rekawem-gym-compression-blue-shadow': {"seoTitle": "Rashguard z długim rękawem Blue Shadow | Gym Compression"},
  'rashguard-z-dlugim-rekawem-gym-compression-eclipse-grey': {"seoTitle": "Rashguard z długim rękawem Eclipse Grey | Gym Compression"},
  'rashguard-z-dlugim-rekawem-gym-compression-olive-black': {"seoTitle": "Rashguard z długim rękawem Olive Black | Gym Compression"},
  'rashguard-z-dlugim-rekawem-gym-compression-shadow-matrix': {"seoTitle": "Rashguard z długim rękawem Shadow Matrix | Gym Compression"},
  'rashguard-z-kapturem-gym-compression-streed-hood': {"seoTitle": "Rashguard z kapturem Street Hood | Gym Compression", "name": "Rashguard z kapturem Gym Compression Street Hood"},
  'rashguard-z-krotkim-rekawem-gym-compression-active-graphite': {"seoTitle": "Rashguard z krótkim rękawem Active Graphite | Gym Compression"},
  'rashguard-z-krotkim-rekawem-gym-compression-air-mesh-black': {"seoTitle": "Rashguard z krótkim rękawem Air Mesh Black | Gym Compression"},
  'rashguard-z-krotkim-rekawem-gym-compression-black-pixel': {"seoTitle": "Rashguard z krótkim rękawem Black Pixel | Gym Compression"},
  'rashguard-z-krotkim-rekawem-gym-compression-blackwhite': {"seoTitle": "Rashguard z krótkim rękawem Black & White | Gym Compression"},
  'rashguard-z-krotkim-rekawem-gym-compression-blue-shadow': {"seoTitle": "Rashguard z krótkim rękawem Blue Shadow | Gym Compression"},
  'rashguard-z-krotkim-rekawem-gym-compression-olive-black': {"seoTitle": "Rashguard z krótkim rękawem Olive Black | Gym Compression"},
  'rashguard-z-krotkim-rekawem-gym-compression-prime-black': {"seoTitle": "Rashguard z krótkim rękawem Prime Black | Gym Compression"},
  'rashguard-z-krotkim-rekawem-gym-compression-prime-green': {"seoTitle": "Rashguard z krótkim rękawem Prime Green | Gym Compression"},
  'rashguard-z-krotkim-rekawem-gym-compression-shadow-matrix': {"seoTitle": "Rashguard z krótkim rękawem Shadow Matrix | Gym Compression"},
  'spodenki-z-legginsami-gym-compression': {"seoTitle": "Spodenki męskie z legginsami kompresyjnymi | Gym Compression"},
};

// Strony informacyjne: poprawki treści pobranej ze sklepu (fetch-data.mjs nadpisuje pages.json).
// - wysylka-i-dostawa: przy pobieraniu zgubiły się logotypy InPost/DPD, więc zostały same „– do godziny 15:30 / 13:30”.
//   Godziny potwierdzone przez Sebastiana 29.11.2026 (tak jak w sklepie): InPost do 13:30, DPD do 15:30. Tekst zwykłymi zdaniami (uwaga Michała).
// - kontakt: w sklepie numer był rozbity na 3 linki tel: (jeden do 502282026), puste ikony SVG i podwójna linia; {{TEL}} i {{PHONE}} wstawia shop.ts z company.phone.
export const pageOverrides: Record<string, { title?: string; html?: string; seoDesc?: string }> = {
  kontakt: {
    html: `<p>Skontaktuj się z nami. Chętnie odpowiemy na pytania o produkty, zamówienia i współpracę.</p>
<p><strong>Domarko Plus Sp. z o.o.</strong><br>NIP: 6852352224<br>ul. Karola Szajnochy 3a<br>38-200 Jasło</p>
<<<<<<< HEAD
<p>Telefon: <a href="tel:{{TEL}}">{{PHONE}}</a> (także <a href="https://wa.me/{{WA}}" rel="noopener">WhatsApp</a>)<br>E-mail: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
=======
<p>Telefon: <a href="tel:{{TEL}}">{{PHONE}}</a><br>E-mail: <a href="mailto:gymcompression@gmail.com">gymcompression@gmail.com</a></p>
>>>>>>> origin/claude/project-thread-29btrj
<p>Znajdziesz nas też na <a href="https://www.facebook.com/p/Gym-Compression-61557335297718/" rel="noopener">Facebooku</a> i <a href="https://www.instagram.com/gymcompression/" rel="noopener">Instagramie</a>.</p>
<hr>
<p>Zwroty i reklamacje prosimy kierować na adres:</p>
<p><strong>Domarko Plus Sp. z o.o.</strong><br>ul. Karola Szajnochy 3A<br>38-200 Jasło, Polska</p>`,
  },
  'wysylka-i-dostawa': {
    title: 'Wysyłka i dostawa: koszty i czas realizacji',
    html: `<p>Wysyłamy na terenie całej Polski przez InPost i DPD.</p>
<h4>InPost</h4>
<ul><li>Paczkomat: <strong>0 zł</strong></li><li>Kurier: <strong>9,99 zł</strong></li><li>Za pobraniem: <strong>14,99 zł</strong></li></ul>
<h4>DPD</h4>
<ul><li>Punkt odbioru: <strong>0 zł</strong></li><li>Kurier: <strong>9,99 zł</strong></li><li>Za pobraniem: <strong>14,99 zł</strong></li></ul>
<hr>
<h4>Wysyłka tego samego dnia</h4>
<p>Wysyłamy tego samego dnia roboczego, jeśli złożysz i opłacisz zamówienie do <strong>13:30</strong> przy dostawie InPost albo do <strong>15:30</strong> przy dostawie DPD. Zamówienia złożone później wysyłamy następnego dnia roboczego.</p>
<hr>
<h4>Czas dostawy</h4>
<p>Paczki docierają zazwyczaj w ciągu jednego lub dwóch dni roboczych od nadania. W okresach większego ruchu, na przykład w czasie promocji i przed świętami, dostawa może potrwać dłużej.</p>`,
    seoDesc: 'Wysyłka InPost i DPD na terenie Polski, do Paczkomatu i punktu DPD za darmo. Wysyłamy tego samego dnia przy zamówieniu do 13:30 (InPost) lub 15:30 (DPD).',
  },
};

// Literówki w treściach pobranych ze sklepu (audyt 29.11.2026, słownik pl_PL). Do poprawienia także w WooCommerce.
export const typoFixes: [RegExp, string][] = [
  [/łączącący/g, 'łączący'],
  [/treninngów/g, 'treningów'],
  [/treningu mieszkanego/g, 'treningu mieszanego'],
];
export const fixTypos = (s = ''): string => typoFixes.reduce((a, [re, to]) => a.replace(re, to), s);
