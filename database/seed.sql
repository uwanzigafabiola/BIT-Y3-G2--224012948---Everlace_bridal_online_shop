-- Sample data. Run AFTER schema.sql:  mysql -u root -p bridal_shop < database/seed.sql
-- Passwords:  admin / Admin@123   |   all customers / Bride@123
USE bridal_shop;

INSERT INTO users (username, email, password_hash, role) VALUES
('admin',   'admin@bridalshop.rw',  '$2y$10$pkX07PUj7qqC9uII9XTmLuzFzdOCQlNxIQSlgnf.o/c5hwRHddV.C', 'admin'),
('aline',   'aline@example.com',    '$2y$10$E48XJQNmjj0.BOUPKea55e2Uj8f1r4KGFGw8RDx6noM7UPojNnHDC', 'customer'),
('grace',   'grace@example.com',    '$2y$10$E48XJQNmjj0.BOUPKea55e2Uj8f1r4KGFGw8RDx6noM7UPojNnHDC', 'customer'),
('diane',   'diane@example.com',    '$2y$10$E48XJQNmjj0.BOUPKea55e2Uj8f1r4KGFGw8RDx6noM7UPojNnHDC', 'customer');

INSERT INTO dresses (name, size, color, rental_price, available, description) VALUES
('Ivory Lace A-Line',      'M',  'Ivory',     45000.00, 1, 'Soft lace bodice with an A-line skirt and a short train.'),
('Classic Ball Gown',      'L',  'White',     60000.00, 1, 'Full skirt, fitted corset back, ideal for a formal church wedding.'),
('Satin Mermaid',          'S',  'Champagne', 55000.00, 1, 'Fitted satin gown that flares at the knee.'),
('Chiffon Beach Dress',    'M',  'White',     35000.00, 1, 'Light and flowing, perfect for outdoor ceremonies.'),
('Vintage Sleeve Gown',    'XL', 'Ivory',     50000.00, 1, 'Long lace sleeves with a high neckline.'),
('Blush Tulle Princess',   'S',  'Blush',     48000.00, 1, 'Layered tulle skirt with a sparkling waist band.'),
('Minimalist Crepe Gown',  'L',  'White',     40000.00, 0, 'Clean lines, no embellishment. Currently in alteration.'),
('Embroidered Boho Dress', 'M',  'Cream',     42000.00, 1, 'Hand-embroidered flowers on a relaxed silhouette.');

INSERT INTO rentals (dress_id, customer_id, start_date, end_date, total, status) VALUES
(1, 2, '2027-01-10', '2027-01-12', 135000.00, 'confirmed'),
(2, 3, '2027-02-05', '2027-02-06', 120000.00, 'pending'),
(3, 4, '2026-11-20', '2026-11-22', 165000.00, 'returned'),
(4, 2, '2027-03-14', '2027-03-14',  35000.00, 'pending');

INSERT INTO fittings (rental_id, fitting_date, notes, completed) VALUES
(1, '2026-12-20 10:00:00', 'First fitting, check hem length',  0),
(1, '2027-01-05 14:30:00', 'Final adjustments',                0),
(2, '2027-01-25 09:00:00', 'Measurements and alteration plan', 0),
(3, '2026-11-10 11:00:00', 'Completed before wedding',         1);
