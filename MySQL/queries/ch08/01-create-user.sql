-- @mysql-only
CREATE USER 'shop_app'@'localhost' IDENTIFIED BY 'choose-a-long-random-password';

GRANT SELECT, INSERT, UPDATE, DELETE
ON lucid_shop.*
TO 'shop_app'@'localhost';
