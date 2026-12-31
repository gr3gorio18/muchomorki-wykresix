 Wykresix

Wymagania
- PHP 8.2+
- Composer
- Włączone SQLite w `php.ini` (usuń `;` z początku tych 3 linijek, inaczej przy migracjach wywali błąd `could not find driver`):
  extension_dir = "ext"
  extension=pdo_sqlite
  extension=sqlite3

Jak to odpalić u siebie

1. Sklonuj repo i wejdź do folderu:
   git clone https://github.com/gr3gorio18/muchomorki-wykresix
   cd wykresix

2. Zainstaluj paczki:
   composer install
   

3. Utwórz tabele w bazie:
   php bin/console doctrine:migrations:migrate

4. Załaduj dane testowe (30 dni pomiarów):
   php bin/console doctrine:fixtures:load
   

5. Odpal serwer:
   php -S 127.0.0.1:8000 -t public

Aplikacja działa pod adresem: `http://127.0.0.1:8000`

Konto testowe (po seedowaniu)
- **Email:** `test@wykresix.pl`
- **Hasło:** `Haslo123!`

Tip do bazy danych
- Plik bazy (`var/data.db`) i `vendor/` są w `.gitignore` – nie commitujemy ich.
- Jak ktoś dorzuci zmiany w bazie, po `git pull` wystarczy odpalić u siebie:
  php bin/console doctrine:migrations:migrate
