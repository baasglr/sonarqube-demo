-- !!! INTENTIONALLY BAD DEMO QUERIES (SQLite) - DO NOT DEPLOY !!!
-- Planted: SELECT *, implicit joins, NOT IN with subquery, functions on columns in WHERE,
-- comparison with NULL using =, UPDATE/DELETE without WHERE, LIKE with leading wildcard,
-- ORDER BY ordinal, SELECT DISTINCT *

SELECT * FROM users, orders WHERE users.id = orders.user_id;

SELECT * FROM Products WHERE UPPER(Name) LIKE '%PHONE%' ORDER BY 2;

SELECT * FROM users WHERE id NOT IN (SELECT user_id FROM orders);

SELECT DISTINCT * FROM orders WHERE total = NULL;   -- always false

UPDATE Products SET price = price * 1.1;            -- no WHERE clause

DELETE FROM orders;                                  -- no WHERE clause

DROP TABLE IF EXISTS temp_report;
