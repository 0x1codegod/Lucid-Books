UPDATE products
SET price = ROUND(price * 0.95, 2)
WHERE category = 'Stationery';

SELECT name, price
FROM products
WHERE category = 'Stationery'
ORDER BY id;
