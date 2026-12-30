# Changelog – Banery sezonowe (rneo-seasonal-banners)

Wszystkie istotne zmiany wtyczki. Format: [Keep a Changelog](https://keepachangelog.com/pl/1.1.0/), wersje: [SemVer](https://semver.org/lang/pl/).

## [2.4.0] – 2026-12-30

### Dodane
- Aktualizacje z panelu WordPressa: wtyczka sprawdza nowe wersje w publicznym repozytorium https://github.com/rneo/rneo-seasonal-banners i pokazuje zwykły przycisk aktualizacji.

## [2.3.0] – 2026-12-14

### Dodane
- Ustawienia tekstu w zakładce „Wygląd”: wielkość czcionki, wysokość linii, wyrównanie, odstęp wewnętrzny, kolor i wielkość pogrubionego tekstu.
- Położenie (od góry i od prawej) i wielkość ikony zamknięcia X.
- Własne breakpointy (do 6): od jakiej szerokości ekranu zmienia się czcionka, wysokość linii, odstęp, przesunięcie i szerokość obrazka tła oraz pomijanie złamań linii.

### Zmienione
- Ustawienia wtyczki są teraz w menu Wygląd > Banery sezonowe.
- Licznik statystyk sprawdza nonce. Wyświetlenia ze starych stron z cache (ponad 12–24 h) mogą się nie liczyć.
- Import przyjmuje tylko pliki .json do 1 MB, a nierozpoznany stary CSS jest oczyszczany przed zapisem.

### Usunięte
- Zakładka „Własny CSS” (wymóg katalogu WordPress.org). Style szablonów i domyślny styl banera świątecznego (także z polskimi komentarzami) przeniesione do nowych pól. Nietypowy własny CSS z poprzednich wersji jest pokazany do skopiowania do Wygląd > Dostosuj > Dodatkowy CSS.

## [2.2.0] – 2026-12-02

### Dodane
- Pozycja banera: na górze strony albo na dole ekranu.
- Zabezpieczenie przed dwiema włączonymi kopiami wtyczki; usunięcie jednej kopii nie kasuje banerów.
- Plik readme.txt i licencja GPLv2 lub nowsza.

### Zmienione
- Nazwa wtyczki: Banery sezonowe (Rneo Seasonal Banners), folder i pliki: rneo-seasonal-banners. Ustawienia i statystyki zostają.
- Treści nowych szablonów po angielsku z polskim tłumaczeniem.

## [2.1.1] – 2026-12-02

### Zmienione
- Zabezpieczanie tekstów w panelu zgodnie z Plugin Check.

## [2.1.0] – 2026-12-02

### Dodane
- Powtarzanie banera co roku w tych samych dniach.
- Ostrzeżenie na liście, gdy banery nakładają się na siebie.
- Odliczanie do daty końca.
- Szablony: Nowy Rok, Walentynki, Urlop, Przerwa w pracy.
- Statystyki z 30 dni na liście banerów.
- Zmiana kolejności przeciąganiem.
- Ikony szablonów w „Dodaj baner”.
- Nagłówek edycji z ikoną i w kolorach banera.

## [2.0.0] – 2026-12-02

### Dodane
- Dowolna liczba banerów, każdy z własną treścią, wyglądem, stronami i datami; kolejność, duplikowanie, włączanie z listy.
- Szablony: Boże Narodzenie, Wielkanoc, Black Friday, własny.
- Statystyki osobno dla każdego banera.

### Zmienione
- Kolory panelu według schematu kolorów WordPressa, panel na całą szerokość.
- Selektory nagłówka motywu i włącznik statystyk są wspólne dla wszystkich banerów.
- Import dodaje banery do listy zamiast zastępować ustawienia.

## [1.6.1] – 2026-12-02

### Poprawione
- Statystyki starsze niż 90 dni są usuwane także bez wchodzenia w ustawienia.

## [1.6.0] – 2026-12-02

### Dodane
- Eksport i import ustawień oraz przywracanie domyślnych (zakładka „Narzędzia”).
- Ostrzeżenie o niezapisanych zmianach przy wychodzeniu z ustawień.
- Statystyki wyświetleń, zamknięć i kliknięć przycisku bez danych osobowych (domyślnie wyłączone).
- Tłumaczenie treści i przycisku w WPML i Polylang; wybrane strony obejmują też ich tłumaczenia.

## [1.5.0] – 2026-12-02

### Dodane
- Przycisk z linkiem: tekst, adres, kolory, nowa karta.
- Miejsce wyświetlania: cała strona, tylko strona główna, wybrane strony lub wszystkie oprócz wybranych.
- Liczba dni zapamiętania zamknięcia (0 = do zamknięcia przeglądarki).
- Osobny obraz tła na telefon.
- Ukrywanie na telefonach albo na tabletach i komputerach.

### Zmienione
- „Harmonogram” jest drugą zakładką.

## [1.4.1] – 2026-12-02

### Zmienione
- Podgląd banera także w zakładkach „Treść” i „Własny CSS”, odświeżany podczas pisania; przy przewijaniu zostaje na górze.

## [1.4.0] – 2026-12-02

### Dodane
- Automatyczne czyszczenie pamięci podręcznej stron po zapisie oraz w dacie „od” i „do” (WP Rocket, LiteSpeed, W3 Total Cache, WP Super Cache, WP Fastest Cache, SiteGround, Cache Enabler).
- Przełącznik „Wysuwaj po wczytaniu strony” (domyślnie wyłączony).
- Selektory nagłówka motywu w ustawieniach (przyklejony element, nagłówek o stałej wysokości, przyklejony pasek).
- Animacje wyłączone u osób z ograniczonym ruchem w systemie.

### Zmienione
- Harmonogram w osobnej zakładce za „Treść”.
- Domyślnie baner jest wstawiany od razu przy wczytywaniu strony, bez przesuwania treści; przy zamykaniu nadal się wysuwa.

## [1.3.0] – 2026-12-02

### Zmienione
- Podgląd banera w ustawieniach wczytuje prawdziwą stronę (motyw, czcionki, kontener, własne style CSS), także z niezapisanymi zmianami, w szerokościach 1920, 1200, 768 i 390 px. Gdy strony nie da się wczytać, pokazuje wersję bez stylów motywu.
- Kolory ikony X są pod włącznikiem „Zamknięcie w kontenerze” i widoczne tylko, gdy jest włączony.
- Zakładka Informacje bez danych kontaktowych (są w instrukcji PDF).
- CSS i JS panelu odświeżają się po każdej zmianie pliku.

### Dodane
- Zakładka „Zmiany” z historią wersji.

## [1.2.0] – 2026-12-02

### Zmienione
- Nowy wygląd ustawień: nagłówek ze stanem banera, zakładki (Wyświetlanie, Wygląd, Treść, Własny CSS, Informacje), karty, nowe przełączniki i pasek zapisu zawsze widoczny na dole. Po zapisie wraca ostatnio otwarta zakładka.

### Dodane
- Podgląd kolorów i tła na żywo.
- Edytor CSS z podświetlaniem składni (wbudowany w WordPress).
- Zakładka Informacje: wersja, instrukcje PDF, kontakt.

## [1.1.0] – 2026-12-02

### Dodane
- „Podgląd tylko dla mnie” – osobny dla każdego administratora; baner widać na jego koncie także przy wyłączonym banerze i poza datami, a zamknięcie nie jest zapamiętywane.
- Daty wyświetlania od / do (strefa czasowa witryny): puste „od” = od razu, puste „do” = bez końca.
- Kolor ikony zamknięcia po najechaniu (domyślnie #ffffff; puste = bez zmiany).
- Stan banera (wyłączony, zaplanowany, widoczny, zakończony, błędne daty) i komunikaty zapisu w ustawieniach.

### Zmienione
- Po instalacji baner jest domyślnie wyłączony.

### Poprawione
- Przyklejony nagłówek motywu nie chowa się pod banerem, gdy widoczny jest pasek administratora.

## [1.0.0] – 2026-12-02

Pierwsza wersja.

### Dodane
- Zamykany baner u góry strony: treść z edytora WordPressa, obraz tła, kolory, położenie ikony X i własne style CSS.
- Zamknięcie zapamiętywane na 30 dni; po zmianie treści baner pokazuje się ponownie.
- Obsługa paska administratora WordPressa i przyklejonego nagłówka motywu.
- Opcje oczyszczane przy zapisie, usuwane przy odinstalowaniu.
- Przycisk zamknięcia z etykietą dla czytników ekranu.
- Tłumaczenie polskie, instrukcje PDF (PL, EN).