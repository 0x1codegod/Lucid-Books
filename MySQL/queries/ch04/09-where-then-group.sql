SELECT category, COUNT(*) AS products_over_1000
FROM products
WHERE price > 1000
GROUP BY category
ORDER BY category;
