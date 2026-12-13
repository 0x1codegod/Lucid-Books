-- @mysql-only
CREATE INDEX idx_products_category ON products (category);

EXPLAIN
SELECT name, price
FROM products
WHERE category = 'Home';
