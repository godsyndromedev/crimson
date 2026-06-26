# CRIMSON — аналитика киберспортивных матчей

Веб-приложение для аналитики матчей **Counter-Strike 2** и **Dota 2**: расписание,
результаты, статистика команд и игроков. Тёмно-красный минималистичный дизайн,
полностью адаптивный.

**Стек:** PHP 8.3 · Laravel 13 · Livewire 4 · Tailwind CSS 4 · Alpine.js · ApexCharts · SQLite (локально)

Экраны: **Главная** · **Матчи** (фильтры, поиск, страница матча) · **Аналитика** (дашборд
с графиками) · **Команды** (рейтинг, составы) · **Профиль** (избранные команды, настройки) ·
вход / регистрация.

---

## Быстрый старт (локально, Windows)

> На машине установлен **PHP 8.3** в `C:\php83` (системный 8.1 устарел и не подходит для Laravel 13).
> Везде ниже `php` = `C:\php83\php.exe`.

```powershell
# 1. Зависимости (уже установлены, но при clone):
C:\php83\php.exe C:\Users\bsi\AppData\Local\ComposerSetup\bin\composer.phar install
npm install

# 2. Окружение
copy .env.example .env
C:\php83\php.exe artisan key:generate

# 3. База данных (SQLite) + демо-данные
C:\php83\php.exe artisan migrate:fresh --seed

# 4. Сборка фронтенда
npm run build          # или `npm run dev` для hot-reload

# 5. Запуск
C:\php83\php.exe artisan serve
# → http://127.0.0.1:8000
```

**Демо-аккаунт:** `demo@crimson.gg` / `password`

> Удобно: добавьте `C:\php83` в начало `PATH`, тогда команды короче — просто `php artisan …`.

---

## Подключение реальных данных (бесплатные API)

Без ключей приложение работает на демо-данных (сид). Чтобы загрузить **настоящие**
матчи — зарегистрируйтесь в провайдерах ниже и впишите ключи в `.env`.
Все тарифы — **бесплатные** (проверено: июнь 2026).

### 1. PandaScore — CS2 + Dota 2 (главный источник) ⭐

Единый API на обе игры: расписание, результаты, команды, игроки. Бесплатно **1000 запросов/час**, без карты.

1. Регистрация: **https://app.pandascore.co/signup** (e-mail, без карты).
2. Подтвердите e-mail, войдите в дашборд.
3. Раздел **API token / Access** → скопируйте токен.
4. В `.env`: `PANDASCORE_TOKEN=ваш_токен`

```powershell
C:\php83\php.exe artisan crimson:sync-pandascore          # обе игры
C:\php83\php.exe artisan crimson:sync-pandascore dota2     # только Dota 2
```

> Платный тариф нужен только для live-телеметрии и глубокой истории — для расписания/результатов хватает бесплатного.

### 2. OpenDota — Dota 2 (работает БЕЗ ключа) ⭐

Лучший бесплатный источник по Dota 2: про-матчи, команды, игроки, герои. Работает **сразу, без регистрации**
(60 запросов/мин, 2000/день). Ключ опционален.

```powershell
C:\php83\php.exe artisan crimson:sync-opendota             # уже работает без ключа!
```

Опциональный бесплатный ключ (лимит 50 000/мес): войти Steam-аккаунтом на
**https://www.opendota.com/api-keys** → создать ключ → `.env`: `OPENDOTA_KEY=...`

### 3. STRATZ — Dota 2, продвинутая аналитика (опционально)

GraphQL API с драфтами/прогнозами. Бесплатный токен.
1. Войдите через Steam: **https://stratz.com/api**
2. Сгенерируйте токен → `.env`: `STRATZ_TOKEN=...`

### 4. Steam Web API — Dota 2, сырые данные (опционально)

1. Нужен Steam-аккаунт с покупками ≥ $5.
2. Получить ключ: **https://steamcommunity.com/dev/apikey** → `.env`: `STEAM_API_KEY=...`

### Про CS2 — важно

У Valve **нет** открытого API истории матчей CS2. Бесплатные варианты по CS2:
- **PandaScore** (расписание/результаты/команды) — самый простой, работает сразу.
- **GRID Open Access** — официальные данные CS2 **и** Dota 2, бесплатно, но по заявке с ручным одобрением:
  **https://grid.gg/open-access/** (подходит студентам/инди-разработчикам/исследователям).
- HLTV — только парсинг сайта (против правил, Cloudflare, ненадёжно) — не рекомендуется.

### Автообновление (на сервере)

Команды уже в планировщике (`routes/console.php`): PandaScore — каждый час, OpenDota — каждые 4 часа.
На сервере запустите воркер планировщика:

```bash
php artisan schedule:work
# или системный cron раз в минуту:  * * * * * cd /path && php artisan schedule:run
```

---

## Бесплатная база данных (для продакшена)

Локально используется SQLite (ничего настраивать не нужно). Для деплоя — бесплатный managed-Postgres:

### Neon (рекомендуется) — Postgres, не удаляет данные, без карты

1. Регистрация: **https://neon.com** (GitHub/Google, без карты).
2. Создайте проект → откройте **Connect** → возьмите **pooled** строку подключения (хост с `-pooler`).
3. В `.env`:
   ```env
   DB_CONNECTION=pgsql
   DB_HOST=ep-xxxx-pooler.<region>.aws.neon.tech
   DB_PORT=5432
   DB_DATABASE=neondb
   DB_USERNAME=neondb_owner
   DB_PASSWORD=ваш_пароль
   DB_SSLMODE=require
   ```
4. `php artisan migrate --seed`

**Альтернатива (MySQL):** TiDB Cloud Starter — 5 ГБ, без карты (`https://tidbcloud.com`, порт 4000, TLS).
**Избегайте** для постоянных данных: Render Postgres (удаляет через 30 дней), Supabase (пауза через 7 дней простоя), db4free/freesqldatabase.

---

## Бесплатный хостинг

### Oracle Cloud Always Free (рекомендуется для полноценного приложения)

Постоянно бесплатный VPS (ARM, ~2 OCPU / 12 ГБ), никогда не «засыпает», есть **настоящий cron** для парсера.
Нужна карта только для верификации (списаний нет).
1. **https://www.oracle.com/cloud/free/** → создайте инстанс `VM.Standard.A1.Flex`, Ubuntu 24.04.
2. Откройте порты 80/443, поставьте Nginx + PHP 8.3-FPM + Composer + Git.
3. Клонируйте репозиторий, `composer install --no-dev`, `npm run build`, `.env`, `php artisan migrate --force`.
4. SSL: `sudo certbot --nginx`. Cron: `* * * * * cd /var/www/app && php artisan schedule:run`.

### Render (проще всего, git-push деплой)

Бесплатно, но web-сервис «засыпает» после 15 мин простоя; cron на бесплатном тарифе нет.
1. **https://dashboard.render.com/register** (GitHub, без карты).
2. New → Web Service → подключите репо (Docker-образ с nginx+php-fpm).
3. Парсер: внешний пингер (cron-job.org / GitHub Actions) дёргает защищённый роут, который запускает `schedule:run`.

> Cloudflare можно поставить перед хостингом как бесплатный CDN/SSL/DNS.

---

## Структура проекта

```
app/
  Http/Controllers/        Home, Match, Team, Analytics, Auth/*, Profile
  Models/                  Game, Team, Player, GameMatch, MatchMap, MatchPlayerStat, User
  Services/
    PandaScore/PandaScoreClient.php
    OpenDota/OpenDotaClient.php
  Console/Commands/        SyncPandaScore, SyncOpenDota
  Support/Charts.php       тема ApexCharts (тёмно-красная)
database/
  migrations/              games, teams, players, matches, match_maps, match_player_stats, …
  seeders/EsportsSeeder.php демо-команды, ростеры, матчи, статистика
resources/
  css/app.css              дизайн-токены (тёмно-красная палитра)
  js/app.js                ApexCharts + Alpine
  views/
    components/            brand, nav, footer, match-card, team-logo, ui/* (card, stat, badge, chart, pager)
    home, matches/*, teams/*, analytics, profile, auth/*
routes/web.php · routes/console.php (планировщик)
```

## Дизайн

Тёмно-красная минималистичная тема. Палитра в `resources/css/app.css` (`@theme`):
near-black фон, crimson-акцент `#e11d2e` используется **только как сигнал** (CTA, активные
элементы, ключевые данные), остальное — монохром zinc. Шрифты Inter + JetBrains Mono
(self-hosted через Bunny, GDPR-friendly). Адаптивность — mobile-first Tailwind.

Сменить название «CRIMSON» — переменная `APP_NAME` в `.env` (+ логотип в `resources/views/components/brand.blade.php`).
