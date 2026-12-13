INSERT INTO products (name, category, price, stock)
VALUES ('Eraser',     'Stationery', 100.00, 200),
       ('Ruler 30cm', 'Stationery', 250.00, 150);

SELECT id, name, price
FROM products
ORDER BY id DESC
LIMIT 2;
