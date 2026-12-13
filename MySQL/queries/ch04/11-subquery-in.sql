SELECT first_name, last_name
FROM customers
WHERE id IN (SELECT customer_id FROM orders)
ORDER BY id;
