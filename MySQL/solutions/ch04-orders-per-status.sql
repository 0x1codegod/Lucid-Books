SELECT status, COUNT(*) AS orders
FROM orders
GROUP BY status
ORDER BY status;
