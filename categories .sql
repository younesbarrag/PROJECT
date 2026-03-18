CREATE DATABASE if NOT EXISTS project_db;

use project_db;


CREATE Table catiggorie(
        id INT PRIMARY KEY AUTO_INCREMENT,
        type_name VARCHAR(50),
        description TEXT,
       created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP

);

INSERT into catiggorie(type_name, description)
values('laptop','computer device'),
('monitor','display'),
('service','servire machine')