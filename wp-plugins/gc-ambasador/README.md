# Gym Compression Ambasadorzy

Lekka wtyczka (3 pliki PHP, bez bazy danych i bez skryptów JS). Działa z WooCommerce i HPOS.

## Co robi
- Rola **Ambasador**: konto bez dostępu do wp-admin (każda strona panelu wraca do „Moja sprzedaż”), bez paska administracyjnego.
- Kod rabatowy przypisany do ambasadora (pole „Ambasador” i „Prowizja %” w edycji kuponu).
- Każde zamówienie z takim kodem dostaje zapis: ambasador, kod, stawka z chwili zakupu.
- Moje konto > **Moja sprzedaż**: kod, do wypłaty, ten miesiąc, w realizacji, wypłacono, podsumowanie miesięcy, lista zamówień (data, numer, status, kwota, prowizja), wypłaty. Bez nazwisk, maili, adresów i telefonów klientów.
- WooCommerce > **Ambasadorzy**: lista z sumami, szybkie dodanie ambasadora z kodem, zapis ręcznych wypłat, ustawienia.

## Ustawienia (do potwierdzenia z Danielem)
- domyślna prowizja (15%), własna stawka na kodzie,
- podstawa: produkty po rabacie, z VAT albo bez VAT, z dostawą albo bez,
- zwroty zmniejszają prowizję (tak/nie),
- statusy, przy których prowizja jest naliczona (domyślnie Zrealizowane) i pokazywana jako w realizacji,
- czy ambasador widzi numer zamówienia i imię klienta (domyślnie imię wyłączone).

## Instalacja
Wtyczki > Dodaj nową > Wyślij wtyczkę na serwer > gc-ambasador.zip > Włącz. Potem WooCommerce > Ambasadorzy.
