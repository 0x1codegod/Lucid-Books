SELECT c.first_name, o.id AS order_id
FROM customers AS c, orders AS o
WHERE o.customer_id = c.id AND c.id = 1
ORDER BY o.id;
