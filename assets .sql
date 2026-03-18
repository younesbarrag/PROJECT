use project_db;

CREATE TABLE assets  (
    id INT AUTO_INCREMENT PRIMARY KEY,
    serial_number VARCHAR(50) UNIQUE NOT NULL,
    device_name VARCHAR(100) NOT NULL,
    price DECIMAL(10,2) NOT NULL,
    status ENUM('available', 'use', 'maintenance', 'retired') DEFAULT 'available',
    category_id INT NOT NULL,
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (category_id) REFERENCES catiggorie(id)
);

INSERT into assets (serial_number,device_name,price,status,category_id)
values ('SN-1001', 'Dell Latitude 5520',    850.00,  'available',   1),
('SN-1002', 'HP EliteBook 840',      920.50,  'use',      1),
('SN-1003', 'Samsung 27" Monitor',   299.99,  'available',   2),
('SN-1004', 'Dell PowerEdge R740',   3500.00, 'use',      3),
('SN-1005', 'HP LaserJet Pro',       450.75,  'maintenance', 3),
('SN-1006', 'Cisco Router 2900',     1200.00, 'retired',     3);