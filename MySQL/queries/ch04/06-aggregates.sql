SELECT COUNT(*)            AS products,
       MIN(price)          AS cheapest,
       MAX(price)          AS dearest,
       ROUND(AVG(price), 2) AS average,
       SUM(stock)          AS units_in_stock
FROM products;
