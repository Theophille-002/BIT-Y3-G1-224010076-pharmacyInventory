USE pharmacy_inventory;
-- Register the first administrator through the application; never store a plain-text password here.
INSERT INTO suppliers(name,contact_person,phone,email) VALUES
('Kigali Medical Supplies','Jean N.','0788000001','sales@example.test'),
('HealthCare Distributors','Aline M.','0788000002','orders@example.test');
INSERT INTO medicines(name,category,unit_price,stock_qty,expiry_date,supplier_id) VALUES
('Paracetamol 500mg','Pain relief',250.00,120,'2027-12-31',1),
('Amoxicillin 250mg','Antibiotic',650.00,8,'2027-06-30',2),
('Cetirizine 10mg','Antihistamine',400.00,45,'2028-03-31',1);
