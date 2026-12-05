DROP TABLE IF EXISTS products;

CREATE TABLE products (
    id         TEXT    PRIMARY KEY,                        -- slug, напр. 'porsche-911' (його ж використовує кошик на фронтенді)
    name       TEXT    NOT NULL,                           -- повна назва моделі
    brand      TEXT    NOT NULL,                           -- марка
    year       INTEGER NOT NULL CHECK (year BETWEEN 1990 AND 2100),
    price      INTEGER NOT NULL CHECK (price > 0),         -- ціна в доларах США
    category   TEXT    NOT NULL,                           -- Спорткар / Позашляховик / Седан / Електромобіль
    image      TEXT    NOT NULL,                           -- шлях до фото відносно backend/public (або повний URL)
    sort_order INTEGER NOT NULL DEFAULT 0                  -- порядок показу в каталозі
);

CREATE INDEX idx_products_category ON products (category);