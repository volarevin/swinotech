START TRANSACTION;

INSERT INTO sales (buyer_name, sale_date, total_amount)
VALUES ('Acme Foods', '2026-11-01', 25750.00);
SET @sale_id = LAST_INSERT_ID();
INSERT INTO sale_items (sale_id, pig_id, sold_weight, price_per_kg)
SELECT @sale_id, pig_id, weight, 125.00 FROM pigs WHERE pig_id = 103 AND status = 'active';
UPDATE pigs SET status = 'sold' WHERE pig_id = 103 AND status = 'active';

INSERT INTO sales (buyer_name, sale_date, total_amount)
VALUES ('Northwind Farms', '2026-11-02', 11880.00);
SET @sale_id = LAST_INSERT_ID();
INSERT INTO sale_items (sale_id, pig_id, sold_weight, price_per_kg)
SELECT @sale_id, pig_id, weight, 120.00 FROM pigs WHERE pig_id = 105 AND status = 'active';
UPDATE pigs SET status = 'sold' WHERE pig_id = 105 AND status = 'active';

INSERT INTO sales (buyer_name, sale_date, total_amount)
VALUES ('Bright Logistics', '2026-11-04', 16520.00);
SET @sale_id = LAST_INSERT_ID();
INSERT INTO sale_items (sale_id, pig_id, sold_weight, price_per_kg)
SELECT @sale_id, pig_id, weight, 118.00 FROM pigs WHERE pig_id = 108 AND status = 'active';
UPDATE pigs SET status = 'sold' WHERE pig_id = 108 AND status = 'active';

INSERT INTO sales (buyer_name, sale_date, total_amount)
VALUES ('Green Valley Co-op', '2026-11-06', 16898.00);
SET @sale_id = LAST_INSERT_ID();
INSERT INTO sale_items (sale_id, pig_id, sold_weight, price_per_kg)
SELECT @sale_id, pig_id, weight, 119.00 FROM pigs WHERE pig_id = 109 AND status = 'active';
UPDATE pigs SET status = 'sold' WHERE pig_id = 109 AND status = 'active';

INSERT INTO sales (buyer_name, sale_date, total_amount)
VALUES ('Metro Facilities', '2026-11-08', 17545.00);
SET @sale_id = LAST_INSERT_ID();
INSERT INTO sale_items (sale_id, pig_id, sold_weight, price_per_kg)
SELECT @sale_id, pig_id, weight, 121.00 FROM pigs WHERE pig_id = 110 AND status = 'active';
UPDATE pigs SET status = 'sold' WHERE pig_id = 110 AND status = 'active';

INSERT INTO sales (buyer_name, sale_date, total_amount)
VALUES ('Harbor Storage', '2026-11-10', 12423.00);
SET @sale_id = LAST_INSERT_ID();
INSERT INTO sale_items (sale_id, pig_id, sold_weight, price_per_kg)
SELECT @sale_id, pig_id, weight, 123.00 FROM pigs WHERE pig_id = 111 AND status = 'active';
UPDATE pigs SET status = 'sold' WHERE pig_id = 111 AND status = 'active';

COMMIT;
