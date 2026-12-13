SELECT name, price
FROM products
WHERE category = 'Electronics'
  AND price BETWEEN 4000 AND 10000
ORDER BY price;
