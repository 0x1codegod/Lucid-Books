INSERT INTO customers (first_name, last_name, email, city)
VALUES ('Bola', 'Ige', 'bola.ige@example.com', 'Ibadan');

SELECT id, first_name, last_name, city
FROM customers
ORDER BY id DESC
LIMIT 2;
