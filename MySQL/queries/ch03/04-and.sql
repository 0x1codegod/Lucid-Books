SELECT name, category, price
FROM products
WHERE category = 'Electronics' AND price < 8000
ORDER BY price;
