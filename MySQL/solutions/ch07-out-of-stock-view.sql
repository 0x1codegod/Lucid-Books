CREATE VIEW out_of_stock AS
SELECT id, name
FROM products
WHERE stock = 0;

SELECT * FROM out_of_stock;
