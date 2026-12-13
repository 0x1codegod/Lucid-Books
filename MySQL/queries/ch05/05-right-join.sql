SELECT p.name, i.order_id
FROM order_items AS i
RIGHT JOIN products AS p ON p.id = i.product_id
WHERE i.order_id IS NULL;
