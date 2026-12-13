INSERT INTO products (name, category, price)
VALUES ('Test item', 'Stationery', 1.00);

SELECT COUNT(*) AS before_delete
FROM products
WHERE name = 'Test item';

DELETE FROM products
WHERE name = 'Test item';

SELECT COUNT(*) AS after_delete
FROM products
WHERE name = 'Test item';
