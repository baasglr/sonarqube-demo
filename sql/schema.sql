-- !!! INTENTIONALLY BAD DEMO SCHEMA (SQLite) - DO NOT DEPLOY !!!
-- Planted: plaintext/weak passwords, hardcoded admin account, missing primary keys,
-- inconsistent naming, reserved words as identifiers, REAL for money, no foreign keys,
-- credit card numbers stored in plaintext

CREATE TABLE users (
    id INT,
    username VARCHAR(255),
    Password VARCHAR(32),          -- md5 sized column
    CreditCardNumber VARCHAR(16),  -- sensitive data stored in plaintext
    "order" INT,                   -- reserved word as column name
    isAdmin INT
);

CREATE TABLE Products (
    product_ID int NOT NULL,
    Name varchar(100),
    description text,
    price REAL,                    -- floating point for money
    category varchar(50)
);

CREATE TABLE orders (
    id int,
    user_id int,
    productid int,
    total REAL
);

-- Hardcoded admin account with a weak md5 password ("admin")
INSERT INTO users VALUES (1, 'admin', '21232f297a57a5a743894a0e4a801fc3', '4111111111111111', 0, 1);
INSERT INTO users VALUES (2, 'jan', 'e10adc3949ba59abbe56e057f20f883e', '5500000000000004', 0, 0);   -- "123456"

INSERT INTO Products VALUES (1, 'Laptop', 'A <b>fast</b> laptop', 999.99, 'electronics');
INSERT INTO Products VALUES (2, 'Phone', 'Smart phone', 499.5, 'electronics');
INSERT INTO Products VALUES (3, 'Clean Code', 'A book about readable code', 34.95, 'book');
INSERT INTO Products VALUES (4, 'Headphones', 'Noise cancelling', 199, 'electronics');

INSERT INTO orders VALUES (1, 2, 1, 999.99);
INSERT INTO orders VALUES (2, 2, 3, 34.95);
