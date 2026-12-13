-- @mysql-only
START TRANSACTION;

UPDATE products SET stock = 0;
SELECT COUNT(*) AS out_of_stock FROM products WHERE stock = 0;

ROLLBACK;

SELECT COUNT(*) AS out_of_stock FROM products WHERE stock = 0;
