SELECT name, category, price
FROM products
WHERE (category = 'Stationery' OR category = 'Home')
  AND price > 1000
ORDER BY price;
