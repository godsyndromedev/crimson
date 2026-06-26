# HANDOFF — состояние проекта CRIMSON

> Этот файл — «точка восстановления» для продолжения работы (в т.ч. на другом ПК / в новом чате).
> Если ты ИИ-ассистент и читаешь это: прочитай также `README.md`, затем `git log --oneline` и текущий код.

## Что это
**CRIMSON** — веб-приложение аналитики киберспортивных матчей **CS2 + Dota 2**.
Стек: **PHP 8.3 · Laravel 13 · Livewire 4 (single-file components) · Tailwind 4 · Alpine.js · ApexCharts · SQLite (локально)**.
Дизайн: тёмно-красный минимализм, адаптивный.

## Статус: ✅ MVP готов и проверен
Работает и протестировано (все маршруты 200, графики рисуются, парсер проверен вживую на OpenDota).

Сделано:
- Экраны: Главная, Матчи (фильтры/поиск + страница матча с табло/картами/статами), Аналитика (дашборд: 3 графика ApexCharts + KPI + топ игроков), Команды (рейтинг/составы/форма), Профиль (избранные команды, настройки), вход/регистрация.
- БД: миграции `games, teams, players, matches, match_maps, match_player_stats, users(+профиль), user_team`.
- Демо-сид (`database/seeders/EsportsSeeder.php`): 2 игры, 16 команд, 80 игроков, 50 матчей, статистика.
- Парсеры API (работают, при отсутствии ключа тихо пропускаются):
  - `app/Services/OpenDota/OpenDotaClient.php` + команда `crimson:sync-opendota` (Dota2, **без ключа**).
  - `app/Services/PandaScore/PandaScoreClient.php` + команда `crimson:sync-pandascore` (CS2+Dota2, нужен токен).
  - Планировщик в `routes/console.php` (hourly / every 4h).

## Окружение (важно — НЕ в репозитории)
- **PHP 8.3** на этой машине лежит в `C:\php83\php.exe` (системный php = 8.1, для Laravel 13 не годится). На новом ПК нужен PHP ≥ 8.3.
- Composer: `C:\Users\bsi\AppData\Local\ComposerSetup\bin\composer.phar`.
- Для исходящего HTTPS (sync-команды) нужен CA-бандл: в `C:\php83\php.ini` прописаны `curl.cainfo` / `openssl.cafile` → `C:\php83\extras\ssl\cacert.pem` (иначе cURL error 60).
- Демо-вход: `demo@crimson.gg` / `password`.

## Запуск с нуля (после `git clone`)
```bash
composer install
npm install
cp .env.example .env          # Windows: copy .env.example .env
php artisan key:generate
php artisan migrate --seed
npm run build                 # или npm run dev
php artisan serve             # http://127.0.0.1:8000
```
(на этой машине вместо `php` → `C:\php83\php.exe`)

## Чего НЕТ в git (восстанавливается командами выше)
`.env` (создать из `.env.example` + key:generate), `vendor/` (composer install), `node_modules/` (npm install), `public/build/` (npm run build), `database/database.sqlite` (migrate --seed), `.claude/` (машинно-специфичный конфиг превью).

## TODO / что дальше
1. **Реальные данные CS2:** зарегать PandaScore (https://app.pandascore.co/signup) → `PANDASCORE_TOKEN` в `.env` → `php artisan crimson:sync-pandascore`. Для официальных CS2-данных — заявка в GRID Open Access (https://grid.gg/open-access/).
2. **Деплой:** Oracle Cloud Always Free (VPS + cron) или Render (git-push). Бесплатная БД — Neon (Postgres). Подробности в README.
3. Опц.: переименовать бренд (`APP_NAME` в `.env` + `resources/views/components/brand.blade.php`); добавить реальные логотипы команд (`teams.logo_url`).

## Ключи API (статус)
Пока НЕ подключены — приложение на демо-данных. Бесплатные источники и как регистрироваться — в `README.md`, раздел «Подключение реальных данных».
