SELECT name, price, stock, price * stock AS stock_value
FROM products
ORDER BY id
LIMIT 4;
