// Tabela rozmiarów przepisana z grafiki sklepu (wp-content/uploads/2025/12/tabela-rozmiarow.webp)
// oraz macierz z obecnego kalkulatora rozmiaru na kartach produktów. Bez zmian merytorycznych.
export const sizeTable = [
  { size: 'M', height: '155–175', chest: '85–105', weight: '60–75' },
  { size: 'L', height: '175–185', chest: '94–110', weight: '75–85' },
  { size: 'XL', height: '185–195', chest: '100–115', weight: '85–95' },
  { size: 'XXL', height: '185–200', chest: '104–120', weight: '95–105' },
  { size: '3XL', height: '190–215', chest: '115–145', weight: '105–150' },
];

export const heights = [155, 165, 170, 175, 180, 185, 190, 200, 215];
export const weights = [50, 55, 60, 65, 70, 75, 80, 85, 90, 95, 100, 105, 150];
// Wiersz = wzrost, kolumna = waga. W oryginale wiersz 200 cm używa zapisu "2XL" = XXL.
export const matrix = [
  ['M', 'M', 'M', 'M', 'M', 'L', 'L', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL'],
  ['M', 'M', 'M', 'M', 'M', 'L', 'L', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL'],
  ['M', 'M', 'M', 'M', 'M', 'L', 'L', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL'],
  ['M', 'M', 'M', 'M', 'L', 'L', 'L', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL'],
  ['M', 'M', 'L', 'L', 'L', 'L', 'L', 'XL', 'XL', 'XL', 'XXL', '3XL', '3XL'],
  ['L', 'L', 'L', 'L', 'L', 'L', 'L', 'XL', 'XL', 'XL', 'XXL', '3XL', '3XL'],
  ['XL', 'XL', 'XL', 'XL', 'XL', 'XL', 'XL', 'XL', 'XL', 'XXL', 'XXL', '3XL', '3XL'],
  ['XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', 'XXL', '3XL', '3XL', '3XL'],
  ['3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL', '3XL'],
];

// Zestaw dziecięcy 5w1 Spartan: tabela doboru z opisu aukcji Allegro Daniela (29.11.2026). Wiek orientacyjny, decyduje wzrost i waga.
export const kidsSizeTable = [
  { size: 'S', age: '7+', height: '132–140', weight: '25–30' },
  { size: 'M', age: '8+', height: '140–146', weight: '30–35' },
  { size: 'L', age: '9+', height: '146–152', weight: '35–40' },
  { size: 'XL', age: '10+', height: '152–164', weight: 'ok. 40–45' },
];

// Odzież damska Noir Fit (S–XL).
// 1) Wymiary ubrań: przepisane z grafiki obecnego sklepu (wp-content/uploads/2025/10/noirfit-rozmiar.jpeg), cm, mierzone na płasko.
//    Uwaga: w grafice longsleeve XL ma szerokość 48 cm (mniej niż L 54), prawdopodobnie literówka; do potwierdzenia z Michałem.
export const womenGarments = [
  { item: 'Bluza z kapturem', cols: ['A: szerokość', 'B: długość'], rows: { S: [48, 62], M: [52, 64], L: [56, 66], XL: [60, 68] } },
  { item: 'Top sportowy', cols: ['A: szerokość', 'C: obwód pod biustem'], rows: { S: ['30', '64–70'], M: ['32', '70–75'], L: ['34', '75–80'], XL: ['36', '80–86'] } },
  { item: 'Longsleeve', cols: ['A: szerokość', 'B: długość rękawa'], rows: { S: [46, 50], M: [50, 52], L: [54, 54], XL: [48, 56] } },
  { item: 'Koszulka z krótkim rękawem', cols: ['A: szerokość'], rows: { S: [46], M: [50], L: [54], XL: [58] } },
  { item: 'Legginsy', cols: ['A: szerokość w pasie', 'D: długość wewnętrzna', 'E: długość zewnętrzna'], rows: { S: [34, 65, 87], M: [36, 67, 89], L: [38, 69, 91], XL: [40, 71, 93] } },
] as const;
// 2) Wymiary ciała do kalkulatora damskiego (decyzja Sebastiana 29.11.2026: na Allegro nie ma damskiej tabeli, więc bierzemy standardową).
//    Pod biustem: z tabeli topu Noir Fit (kolumna C, dane sklepu).
//    Talia i biodra: typowa tabela damskiej odzieży sportowej (założenie, nie dane Daniela). Zgadza się z legginsami Noir Fit:
//    szerokość w pasie ×2 = 68/72/76/80 cm, czyli środek zakresu talii przy rozciągliwości materiału 10–20%.
export const womenBodyTable = [
  { size: 'S', underbust: [64, 70], waist: [66, 70], hips: [92, 96] },
  { size: 'M', underbust: [70, 75], waist: [70, 74], hips: [96, 100] },
  { size: 'L', underbust: [75, 80], waist: [74, 78], hips: [100, 104] },
  { size: 'XL', underbust: [80, 86], waist: [78, 84], hips: [104, 110] },
];
