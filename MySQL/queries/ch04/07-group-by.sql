SELECT category,
       COUNT(*)             AS products,
       ROUND(AVG(price), 2) AS avg_price
FROM products
GROUP BY category
ORDER BY category;
