SELECT name, category
FROM products
WHERE category NOT IN ('Stationery', 'Home')
ORDER BY id;
