# AutoLux — каталог автомобілів (Vue 3 + PHP API + SQLite)

Навчальний full-stack проєкт: каталог автосалону з пошуком, фільтром за категорією та кошиком.
**Фронтенд** (Vue 3 + Vite) отримує дані з **бекенду** (PHP REST API), який читає їх із бази **SQLite**.

![Скриншот](docs/screenshot.png)

## Архітектура

```
 Браузер ── Vue 3 + Vite (http://localhost:5173)
                │  fetch  GET /api/products   (JSON)
                ▼
            PHP API (http://localhost:8000)  ──PDO──►  SQLite  backend/database/autolux.sqlite
                │  віддає й фото:  /img/*.jpg
```

## Що вміє

**Фронтенд**
- Каталог із 12 авто завантажується з PHP API через `fetch` (адреса — `src/config.js`).
- Фільтр за категорією і пошук за назвою — `computed`, без перезавантаження.
- Кошик: додати, `+` / `−`, видалити; лічильник у шапці й сума оновлюються одразу.
- Кошик зберігається в `localStorage` (`watch`) і переживає оновлення сторінки.
- Окремі повідомлення: порожній кошик, «нічого не знайдено», «бекенд недоступний».
- Компоненти: `ProductCard` (props → `add`), `CartItem` (props → `increase` / `decrease` / `remove`).

**Бекенд**
- REST API на чистому PHP (без фреймворків і Composer), відповіді у форматі JSON (UTF-8).
- База SQLite (PDO), запити лише через prepared statements — захист від SQL-ін'єкцій.
- CORS, коректні HTTP-коди (200 / 204 / 404 / 405 / 500), помилки теж у JSON.
- Фото автомобілів віддає сам бекенд (`backend/public/img`), у JSON приходять готові повні URL.

## Вимоги

- **Node.js** (для фронтенду) — те саме, що й у ЛР №2.
- **PHP 8.1+** з увімкненими розширеннями `pdo_sqlite` і `sqlite3` (Composer не потрібен).
  Перевірка: `php -v` та `php -m` (у списку мають бути `pdo_sqlite` і `sqlite3`).

## Запуск

Потрібні **два термінали** в корені проєкту.

```bash
npm install            # один раз
```

```bash
# термінал 1 — бекенд  →  http://localhost:8000
npm run api
```

```bash
# термінал 2 — фронтенд  →  http://localhost:5173
npm run dev
```

Готова база `backend/database/autolux.sqlite` уже лежить у репозиторії. Щоб створити її заново
(таблиця перестворюється з нуля і наповнюється з `seed.sql`):

```bash
npm run db:init        # те саме: php backend/database/init.php
```

Швидка перевірка бекенду без фронтенду — відкрийте в браузері `http://localhost:8000/api/products`.
Відкривати `index.html` подвійним кліком не можна: `fetch` потребує сервера (`npm run dev`).

## API

| Метод і шлях                | Опис                                                        |
|-----------------------------|-------------------------------------------------------------|
| `GET /api/products`         | Увесь каталог (масив). Необов'язково: `?category=Седан`, `?q=audi` |
| `GET /api/products/{id}`    | Один автомобіль, напр. `/api/products/bmw-m4` (404, якщо немає) |
| `GET /api/categories`       | Список категорій                                            |
| `GET /api`                  | Коротка довідка                                             |

Приклад відповіді `GET /api/products` (скорочено):

```json
[
    {
        "id": "porsche-911",
        "name": "Porsche 911 Carrera",
        "brand": "Porsche",
        "year": 2024,
        "price": 128500,
        "category": "Спорткар",
        "image": "http://localhost:8000/img/porsche-911.jpg"
    }
]
```

Помилка: `{ "error": "Product not found" }` з відповідним HTTP-кодом.

## База даних

Таблиця `products` (`backend/database/schema.sql`):

| Поле         | Тип      | Опис                                             |
|--------------|----------|--------------------------------------------------|
| `id`         | TEXT PK  | slug, напр. `porsche-911` (його ж зберігає кошик)|
| `name`       | TEXT     | назва моделі                                     |
| `brand`      | TEXT     | марка                                            |
| `year`       | INTEGER  | рік випуску                                      |
| `price`      | INTEGER  | ціна, $                                          |
| `category`   | TEXT     | Спорткар / Позашляховик / Седан / Електромобіль  |
| `image`      | TEXT     | шлях до фото відносно `backend/public`           |
| `sort_order` | INTEGER  | порядок показу в каталозі                        |

Дані — ті самі 12 автомобілів, що були в `public/products.json` у ЛР №2 (`backend/database/seed.sql`).

## Налаштування

- **Адреса API для фронтенду** — `src/config.js`. Змінити без правки коду: файл `.env.local` у корені з рядком
  `VITE_API_URL=http://localhost:8000` (після зміни перезапустіть `npm run dev`).
- **Бекенд** — `backend/config.php`: шлях до БД, CORS, `base_url` для посилань на фото, режим `debug`.
- **Apache / XAMPP** замість `npm run api`: покладіть проєкт у `htdocs`, документний корінь — `backend/public`
  (там є `.htaccess`), а в `.env.local` вкажіть повну адресу, напр. `VITE_API_URL=http://localhost/autolux-vue/backend/public`.

## Структура

```
backend/
  config.php                 налаштування
  database/
    schema.sql, seed.sql     структура БД і початкові дані
    init.php                 створює і заповнює autolux.sqlite
    autolux.sqlite           готова база
  public/                    документний корінь веб-сервера
    index.php                єдина точка входу API (маршрути, CORS, JSON)
    .htaccess                для Apache
    img/*.jpg                фото автомобілів
  src/
    Database.php             підключення PDO → SQLite
    ProductRepository.php    SQL-запити до products
src/
  config.js                  адреса API
  App.vue                    стан, computed, watch, кошик, fetch до API
  components/ProductCard.vue, CartItem.vue
  assets/main.css
```

## Деплой

`npm run build` збирає фронтенд у `dist/` (`base: './'` уже налаштовано). Але каталог тепер залежить від бекенду:
сайт на GitHub Pages працюватиме лише якщо PHP API розгорнуто на публічному хостингу. Тоді створіть `.env.production`
з рядком `VITE_API_URL=https://ваш-домен` перед `npm run build`. Для демонстрації достатньо локального запуску (див. вище).

## Джерела фото

Фото автомобілів взято з Wikimedia Commons (вільні ліцензії CC). Автори зазначені на сторінках відповідних файлів.
