SELECT category, COUNT(*) AS products
FROM products
GROUP BY category
HAVING COUNT(*) >= 4
ORDER BY category;
