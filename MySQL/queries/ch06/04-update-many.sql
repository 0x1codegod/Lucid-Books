UPDATE products
SET price = ROUND(price * 1.10, 2),
    stock = stock - 5
WHERE category = 'Home';

SELECT name, price, stock
FROM products
WHERE category = 'Home'
ORDER BY id;
