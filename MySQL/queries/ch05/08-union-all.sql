SELECT city FROM customers WHERE city IN ('Abuja', 'Lagos')
UNION ALL
SELECT city FROM customers WHERE city IN ('Abuja', 'Kano')
ORDER BY city;
