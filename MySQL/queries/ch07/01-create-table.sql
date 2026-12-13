-- @mysql-only
CREATE TABLE reviews (
  id          INT UNSIGNED     NOT NULL AUTO_INCREMENT,
  product_id  INT UNSIGNED     NOT NULL,
  customer_id INT UNSIGNED     NOT NULL,
  rating      TINYINT UNSIGNED NOT NULL,
  comment     VARCHAR(500)     NULL,
  created_at  TIMESTAMP        NOT NULL DEFAULT CURRENT_TIMESTAMP,
  PRIMARY KEY (id),
  CONSTRAINT chk_reviews_rating CHECK (rating BETWEEN 1 AND 5),
  CONSTRAINT fk_reviews_product  FOREIGN KEY (product_id)  REFERENCES products (id),
  CONSTRAINT fk_reviews_customer FOREIGN KEY (customer_id) REFERENCES customers (id)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4;
