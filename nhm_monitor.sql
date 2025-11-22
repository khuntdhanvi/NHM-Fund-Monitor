
-- Users table (roles: admin or auditor)
CREATE TABLE users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL, -- Hashed
    role ENUM('admin', 'auditor') NOT NULL
);

-- Projects table
CREATE TABLE projects (
    id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL,
    district VARCHAR(100) NOT NULL,
    scheme VARCHAR(100) NOT NULL,
    allocated_fund DECIMAL(10,2) NOT NULL,
    spent_fund DECIMAL(10,2) DEFAULT 0,
    status ENUM('ongoing', 'completed', 'delayed') DEFAULT 'ongoing'
);

-- Milestones table
CREATE TABLE milestones (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    description TEXT NOT NULL,
    status ENUM('pending', 'completed') DEFAULT 'pending',
    due_date DATE,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- Expenditures table
CREATE TABLE expenditures (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    amount DECIMAL(10,2) NOT NULL,
    date DATE NOT NULL,
    description TEXT,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE
);

-- Uploads table (for photos/videos)
CREATE TABLE uploads (
    id INT AUTO_INCREMENT PRIMARY KEY,
    project_id INT NOT NULL,
    milestone_id INT,
    file_path VARCHAR(255) NOT NULL,
    geo_lat DECIMAL(10,8),
    geo_long DECIMAL(11,8),
    timestamp TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (project_id) REFERENCES projects(id) ON DELETE CASCADE,
    FOREIGN KEY (milestone_id) REFERENCES milestones(id) ON DELETE SET NULL
);

-- Insert sample data
INSERT INTO users (username, password, role) VALUES 
('admin', 'admin123', 'admin'),  -- Password: admin123 (use password_hash in PHP)
('auditor', 'audit123', 'auditor');  -- Password: audit123

INSERT INTO projects (name, district, scheme, allocated_fund) VALUES 
('PHC Construction - Rural Area', 'Ahmedabad', 'NHM Infrastructure', 500000.00),
('Medical Equipment Procurement', 'Surat', 'NHM Equipment', 200000.00);

INSERT INTO milestones (project_id, description, due_date) VALUES 
(1, 'Foundation laid', '2023-12-01'),
(1, 'Walls completed', '2024-01-15'),
(2, 'Equipment ordered', '2023-11-30');

INSERT INTO expenditures (project_id, amount, date, description) VALUES 
(1, 100000.00, '2023-10-01', 'Initial payment'),
(2, 150000.00, '2023-10-15', 'Procurement advance');

INSERT INTO uploads (project_id, milestone_id, file_path, geo_lat, geo_long) 
VALUES (1, 1, 'uploads/sample_photo.jpg', 23.022505, 72.571365);