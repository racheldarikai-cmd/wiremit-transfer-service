-- Insert sample customers

INSERT INTO customers (first_name, last_name, email, phone)
VALUES
('David', 'Moyo', 'david.moyo@example.com', '0771234567'),
('Grace', 'Ndlovu', 'grace.ndlovu@example.com', '0712345678'),
('Michael', 'Dube', 'michael.dube@example.com', '0789876543');

-- Insert sample recipients

INSERT INTO recipients (customer_id, first_name, last_name, phone)
VALUES
(1, 'Peter', 'Sibanda', '0771111111'),
(1, 'Mary', 'Moyo', '0772222222'),
(2, 'John', 'Ncube', '0773333333'),
(3, 'Linda', 'Dube', '0774444444');

-- Insert sample transfers

INSERT INTO transfers
(customer_id, recipient_id, amount, fee, total, status, created_at)
VALUES
(1, 1, 50.00, 2.00, 52.00, 'PENDING', NOW() - INTERVAL '2 hours'),

(1, 2, 100.00, 3.00, 103.00, 'PAID', NOW() - INTERVAL '5 days'),

(2, 3, 200.00, 6.00, 206.00, 'FAILED', NOW() - INTERVAL '3 days'),

(3, 4, 10.00, 2.00, 12.00, 'CANCELLED', NOW() - INTERVAL '1 day'),

(1, 1, 500.00, 15.00, 515.00, 'PAID', NOW() - INTERVAL '10 days'),

(2, 3, 75.00, 2.25, 77.25, 'PENDING', NOW() - INTERVAL '30 minutes'),

(3, 4, 1000.00, 30.00, 1030.00, 'PAID', NOW() - INTERVAL '15 days'),

(1, 2, 25.00, 2.00, 27.00, 'FAILED', NOW() - INTERVAL '20 days'),

(2, 3, 150.00, 4.50, 154.50, 'CANCELLED', NOW() - INTERVAL '2 days'),

(3, 4, 300.00, 9.00, 309.00, 'PENDING', NOW() - INTERVAL '3 hours');
