SELECT c.first_name, c.last_name,
       SUM(i.quantity * i.unit_price) AS total_spent
FROM customers AS c
JOIN orders      AS o ON o.customer_id = c.id
JOIN order_items AS i ON i.order_id = o.id
WHERE o.status <> 'cancelled'
GROUP BY c.id, c.first_name, c.last_name
ORDER BY total_spent DESC;
