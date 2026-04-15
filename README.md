# Amanah — Api

Krótki opis
- REST API publiczne dla projektu Amanah oparte na Laravel. Zawiera endpointy publiczne i wewnętrzne oraz konfiguracje środowiskowe.

Wymagania
- PHP 8.x, Composer
- Baza danych: MySQL / PostgreSQL
- (opcjonalnie) Node.js + npm/yarn do budowy assetów

Szybki start (lokalnie)
1. Skopiuj środowisko: `cp .env.example .env` (Windows: `copy .env.example .env`).
2. Zainstaluj zależności: `composer install`.
3. Wygeneruj klucz aplikacji: `php artisan key:generate`.
4. Skonfiguruj połączenie z bazą w `.env` (`DB_CONNECTION`, `DB_HOST`, `DB_PORT`, `DB_DATABASE`, `DB_USERNAME`, `DB_PASSWORD`).
5. Uruchom migracje: `php artisan migrate --seed` (jeśli masz seedy).
6. Udostępnij storage: `php artisan storage:link`.
7. (Jeśli używasz assetów) `npm install` i `npm run dev` lub `npm run build`.
8. Uruchom lokalnie: `php artisan serve` lub użyj Docker Compose (patrz niżej).

Konfiguracja kluczowych zmiennych w `.env`
- `APP_URL` — adres aplikacji
- `DB_*` — połączenie do bazy danych
- `CACHE_DRIVER` — np. `file` lub `redis`
- `QUEUE_CONNECTION` — np. `sync`, `database`, `redis`
- `MAIL_MAILER`, `MAIL_HOST`, `MAIL_PORT`, `MAIL_USERNAME`, `MAIL_PASSWORD` — konfiguracja poczty

Uruchamianie w Dockerze (opcjonalnie)
- Jeśli używacie głównego `docker/docker-compose.yml`, uruchom z katalogu repo: `docker-compose up -d`.
- Aby wykonać migracje w kontenerze: `docker-compose exec api php artisan migrate --seed`.

Najczęstsze problemy
- Brak uprawnień do `storage/` i `bootstrap/cache` → ustaw prawa zapisu.
- Błąd autoload after changes → `composer dump-autoload`.

Dalsze kroki
- Uzupełnij README o specyficzne instrukcje dla CI, env.prod i integracji z zewnętrznymi serwisami.
