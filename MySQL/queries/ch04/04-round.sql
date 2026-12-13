SELECT name, price, ROUND(price * 0.075, 2) AS vat
FROM products
ORDER BY id
LIMIT 4;
