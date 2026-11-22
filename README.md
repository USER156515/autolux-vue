# AutoLux — каталог автомобілів (Vue 3)

Навчальний проєкт (КП № 2): каталог автосалону з пошуком, фільтром за категорією та кошиком.
Розвиває верстку з КП № 1 (палітра, шрифт Manrope, адаптивність).

![Скриншот](docs/screenshot.png)

## Що вміє
- Каталог із 12 авто завантажується з `public/products.json` через `fetch`.
- Фільтр за категорією і пошук за назвою — `computed`, без перезавантаження.
- Кошик: додати, `+` / `−`, видалити; лічильник у шапці й сума оновлюються одразу.
- Кошик зберігається в `localStorage` (`watch`) і переживає оновлення сторінки.
- Окремі повідомлення для порожнього кошика й для «нічого не знайдено».
- Компоненти: `ProductCard` (props → `add`), `CartItem` (props → `increase` / `decrease` / `remove`).
- Фото автомобілів: Wikimedia Commons (див. розділ «Джерела фото» нижче).

## Запуск
```bash
npm install
npm run dev      # http://localhost:5173
npm run build    # збірка в dist/
```
Відкривати `index.html` подвійним кліком не можна: `fetch` потребує сервера (`npm run dev`).

## Структура
```
public/products.json, public/img/*.jpg
src/App.vue                 стан, computed, watch, кошик
src/components/ProductCard.vue
src/components/CartItem.vue
src/assets/main.css
```

## Деплой (GitHub Pages)
`npm run build`, далі опублікувати вміст `dist/` (`base: './'` уже налаштовано).

## Джерела фото
Фото автомобілів взято з Wikimedia Commons (вільні ліцензії CC). Автори зазначені на сторінках відповідних файлів.