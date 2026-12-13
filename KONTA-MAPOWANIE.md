# Konta klientów: ekrany w prototypie i jak je podłączyć

Stan: 1.12.2026. Ekrany są pokazowe. Prototyp jest statyczny, więc nie ma logowania, sesji ani zapisu danych.
Od 13.12.2026 domyślnie nikt nie jest zalogowany. Rejestracja lub logowanie dowolnym e-mailem zakłada sesję w localStorage tej przeglądarki (window.gcAcc w Base.astro): panel, adresy i dane konta działają i zapisują się lokalnie, nowe konto nie ma zamówień ani adresów. Gość wchodzący na ekran panelu trafia na logowanie, jak w WooCommerce. Nagłówek pokazuje nazwę i zieloną kropkę po zalogowaniu. Przykładowe dane (Jan Kowalski, zamówienia) usunięte.

## Ekrany i adresy (PL, EN pod /en/, UA pod /uk/)

| Ekran | Adres w prototypie | WooCommerce (szablon / punkt końcowy) | PrestaShop 8 (szablon motywu) |
|---|---|---|---|
| Logowanie + rejestracja | /moje-konto/ (zakładki na telefonie, dwie kolumny na komputerze) | myaccount/form-login.php, strona z [woocommerce_my_account] | customer/authentication.tpl, customer/registration.tpl |
| Reset hasła, krok 1 | /moje-konto/zapomniane-haslo/ | myaccount/form-lost-password.php, `lost-password` | customer/password-email.tpl |
| Reset hasła, krok 2 | ta sama strona, po wysłaniu e-maila | myaccount/form-reset-password.php | customer/password-new.tpl |
| Panel | /moje-konto/panel/ (w sklepie: /moje-konto/ po zalogowaniu) | myaccount/dashboard.php | customer/my-account.tpl |
| Zamówienia | /moje-konto/zamowienia/ | myaccount/orders.php, `orders` | customer/history.tpl |
| Szczegóły zamówienia | brak w prototypie (bez zamówień) | myaccount/view-order.php, `view-order` | customer/order-detail.tpl |
| Adresy | /moje-konto/adresy/ | myaccount/my-address.php, `edit-address` | customer/addresses.tpl |
| Edycja adresu | /moje-konto/adresy/rozliczeniowy/ i /wysylkowy/ | myaccount/form-edit-address.php | customer/address.tpl |
| Dane konta | /moje-konto/dane/ | myaccount/form-edit-account.php, `edit-account` | customer/identity.tpl |

Slugi punktów końcowych ustawia się w WooCommerce > Ustawienia > Zaawansowane (zamowienia, zamowienie, adresy, dane, zapomniane-haslo, wyloguj). Są w `src/data/account.ts` (`endpoints`). Slugi `rozliczeniowy` / `wysylkowy` w WooCommerce pochodzą z tłumaczenia (kontekst `edit-address-slug`), do sprawdzenia na stagingu.

## Nazwy pól (takie jak w WooCommerce)

- Logowanie: `username` (e-mail), `password`, `rememberme`, przycisk `login`.
- Rejestracja: `email` (#reg_email), `password` (#reg_password), przycisk `register`. Dodatkowe pola, których WooCommerce nie ma w standardzie: `gc_terms` (wymagana akceptacja regulaminu) i `gc_marketing` (dobrowolna zgoda na e-maile, domyślnie odznaczona). Do dodania w motywie potomnym (hook `woocommerce_register_form` + walidacja `woocommerce_registration_errors`) albo wtyczką od zgód.
- Reset: `user_login`, potem `password_1`, `password_2`, `reset_key`, `reset_login`.
- Dane konta: `account_first_name`, `account_last_name`, `account_display_name`, `account_email`, `password_current`, `password_1`, `password_2`, przycisk `save_account_details`.
- Adres: `billing_first_name`, `billing_last_name`, `billing_company`, `billing_country`, `billing_address_1`, `billing_address_2`, `billing_postcode`, `billing_city`, `billing_phone`, `billing_email`; analogicznie `shipping_*` bez telefonu i e-maila. Przycisk `save_address`.
- Klasy WooCommerce są w HTML (woocommerce-form-login, woocommerce-MyAccount-navigation, woocommerce-orders-table itd.), wygląd trzyma się na klasach `acc-*` w `src/styles/account.css`, więc nie zależy od stylów motywu Astra.

## Koszyk zapisany na koncie

WooCommerce w standardzie zapisuje koszyk zalogowanego klienta na koncie i przywraca go po zalogowaniu, także na innym urządzeniu. W prototypie koszyk jest tylko w pamięci przeglądarki, więc ekrany opisują tę korzyść, ale jej nie udają.

## Zakup bez konta

Zostaje. W koszyku jest blok „Zamówienie bez zakładania konta” z linkami do logowania i rejestracji. Strony kasy (checkout) w prototypie jeszcze nie ma. Przy wdrożeniu w WooCommerce > Ustawienia > Konta i prywatność włączyć: zamówienia bez konta, logowanie w trakcie zamówienia, zakładanie konta w trakcie zamówienia (pole `createaccount`).

## Do decyzji lub potwierdzenia z Danielem

1. Rabatu za założenie konta na razie nie ma (decyzja Sebastiana 1.12.2026). Konto jest opcjonalne, korzyści: zapisany koszyk, historia zamówień, zapisane adresy.
2. Regulamin wspomina „obsługę konta Klienta”, ale nie opisuje usługi konta (założenie, usunięcie, warunki). Przed włączeniem kont warto go uzupełnić.
3. Zgoda marketingowa ma sens dopiero po wyborze narzędzia mailingowego (ta sama decyzja co przy newsletterze).
4. Kraje sprzedaży: w formularzu adresu na razie tylko Polska.
5. Faktura na firmę (NIP): WooCommerce nie ma tego pola w standardzie. Jeśli potrzebne, dodać pole `billing_nip`.
6. Usunięcie konta: na razie przez kontakt. WooCommerce ma narzędzia RODO (eksport i usuwanie danych) w panelu administratora.

## Pliki

- `src/data/account.ts` ustawienia i slugi
- `src/components/AccountShell.astro` układ, menu konta, skrypt formularzy pokazowych
- `src/components/AccField.astro` pole formularza w strukturze WooCommerce
- `src/pages/moje-konto/**` ekrany, `src/pages/[lang]/moje-konto/**` wersje EN/UA
- `src/styles/account.css` wygląd
- Nagłówek: ikona konta, w menu na telefonie wiersz „Zaloguj się lub załóż konto”, w stopce link „Moje konto”
