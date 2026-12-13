CREATE VIEW order_totals AS
SELECT o.id AS order_id,
       o.customer_id,
       o.ordered_on,
       o.status,
       SUM(i.quantity * i.unit_price) AS total
FROM orders AS o
JOIN order_items AS i ON i.order_id = o.id
GROUP BY o.id, o.customer_id, o.ordered_on, o.status;

SELECT order_id, status, total
FROM order_totals
ORDER BY order_id
LIMIT 5;
