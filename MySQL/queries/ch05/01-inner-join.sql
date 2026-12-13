SELECT o.id AS order_id, c.first_name, c.last_name, o.ordered_on, o.status
FROM orders AS o
INNER JOIN customers AS c ON c.id = o.customer_id
ORDER BY o.id;
