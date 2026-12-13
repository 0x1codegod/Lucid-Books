-- @mysql-only
-- @needs queries/ch07/06-view.sql
CREATE OR REPLACE VIEW order_totals AS
SELECT o.id AS order_id,
       o.customer_id,
       o.ordered_on,
       o.status,
       SUM(i.quantity * i.unit_price) AS total
FROM orders AS o
JOIN order_items AS i ON i.order_id = o.id
WHERE o.status <> 'cancelled'
GROUP BY o.id, o.customer_id, o.ordered_on, o.status;

DROP VIEW order_totals;
