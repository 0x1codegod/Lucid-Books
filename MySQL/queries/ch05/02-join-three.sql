SELECT o.id AS order_id,
       p.name,
       i.quantity,
       i.unit_price,
       i.quantity * i.unit_price AS line_total
FROM orders AS o
JOIN order_items AS i ON i.order_id = o.id
JOIN products AS p    ON p.id = i.product_id
WHERE o.id IN (1, 2, 5)
ORDER BY o.id, p.name;
