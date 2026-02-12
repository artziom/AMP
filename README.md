# Środowisko AMP + phpMyAdmin (Docker)

Ten projekt zawiera konfigurację Docker Compose dla lokalnego środowiska programistycznego PHP z serwerem Apache, bazą danych MySQL oraz narzędziem phpMyAdmin.

## Składniki
- **Apache 2.4** + **PHP 8.2** (Port 8080)
- **MySQL 8.0** (Port 3306)
- **phpMyAdmin** (Port 8081)

## Uruchomienie
1. Upewnij się, że masz zainstalowany Docker i Docker Compose.
2. Skopiuj plik `.env.example` do `.env` (jeśli nie istnieje) i dostosuj hasła.
3. Uruchom kontenery poleceniem:
   ```bash
   docker-compose up -d
   ```

## Dostęp
- Projekt PHP: [http://localhost:8080](http://localhost:8080)
- phpMyAdmin: [http://localhost:8081](http://localhost:8081) (użytkownik: `root`, hasło z pliku `.env`)

## Struktura katalogów
- `src/` - Tu umieść swoje pliki PHP.
- `docker/` - Pliki konfiguracyjne Docker.
- `todo.md` - Lista zadań projektu.
