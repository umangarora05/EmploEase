
-- Job Portal schema and seed (MySQL)
-- Run this file in phpMyAdmin or mysql CLI
-- Creates database 'job_portal' (change name if desired)

DROP DATABASE IF EXISTS job_portal;
CREATE DATABASE job_portal CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
USE job_portal;

CREATE TABLE Users (
    user_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    email VARCHAR(100) UNIQUE NOT NULL,
    password VARCHAR(255) NOT NULL,
    role ENUM('jobseeker','employer','admin') NOT NULL DEFAULT 'jobseeker',
    phone VARCHAR(15),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Companies (
    company_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(100) NOT NULL,
    industry VARCHAR(100),
    location VARCHAR(100),
    website VARCHAR(100),
    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP
);

CREATE TABLE Jobs (
    job_id INT AUTO_INCREMENT PRIMARY KEY,
    company_id INT,
    title VARCHAR(100) NOT NULL,
    description TEXT,
    location VARCHAR(100),
    salary DECIMAL(10,2),
    posted_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('open','closed') DEFAULT 'open',
    FOREIGN KEY (company_id) REFERENCES Companies(company_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE Applications (
    app_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    job_id INT,
    app_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    status ENUM('applied','shortlisted','rejected','hired') DEFAULT 'applied',
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    FOREIGN KEY (job_id) REFERENCES Jobs(job_id)
        ON DELETE CASCADE ON UPDATE CASCADE,
    UNIQUE KEY uniq_user_job (user_id, job_id) -- prevent duplicate applications
);

CREATE TABLE Resumes (
    resume_id INT AUTO_INCREMENT PRIMARY KEY,
    user_id INT,
    file_link VARCHAR(255),
    uploaded_date TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
    FOREIGN KEY (user_id) REFERENCES Users(user_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

CREATE TABLE Interview_Schedule (
    interview_id INT AUTO_INCREMENT PRIMARY KEY,
    app_id INT,
    interviewer_name VARCHAR(100),
    interview_date DATETIME,
    status ENUM('scheduled','completed','cancelled') DEFAULT 'scheduled',
    FOREIGN KEY (app_id) REFERENCES Applications(app_id)
        ON DELETE CASCADE ON UPDATE CASCADE
);

-- View
CREATE OR REPLACE VIEW view_applications_per_job AS
SELECT j.job_id, j.title AS job_title, COUNT(a.app_id) AS total_applications
FROM Jobs j
LEFT JOIN Applications a ON j.job_id = a.job_id
GROUP BY j.job_id, j.title;

-- Trigger: close job after 5 apps
DELIMITER //
CREATE TRIGGER close_job_after_5_apps
AFTER INSERT ON Applications
FOR EACH ROW
BEGIN
  DECLARE total INT;
  SELECT COUNT(*) INTO total FROM Applications WHERE job_id = NEW.job_id;
  IF total >= 5 THEN
    UPDATE Jobs
    SET status = 'closed'
    WHERE job_id = NEW.job_id AND status = 'open';
  END IF;
END//
DELIMITER ;

-- Seed data (passwords are plain '123' initially - the app supports plaintext+hashed login)
INSERT INTO Users (name,email,password,role,phone) VALUES
('Alice','alice@gmail.com','123','jobseeker','9876543210'),
('Bob','bob@gmail.com','123','employer','8765432109');

INSERT INTO Companies (name,industry,location,website) VALUES
('TechWorld','IT','Mumbai','www.techworld.com');

INSERT INTO Jobs (company_id,title,description,location,salary) VALUES
(1,'Software Engineer','Develop web applications','Mumbai',600000),
(1,'Data Analyst','Analyze datasets and reports','Pune',550000);

INSERT INTO Applications (user_id,job_id,status) VALUES
(1,1,'applied'),
(1,2,'applied');

INSERT INTO Interview_Schedule (app_id,interviewer_name,interview_date,status) VALUES
(1,'Mr. Verma','2025-11-30 10:00:00','scheduled'),
(2,'Ms. Sharma','2025-12-05 14:30:00','scheduled');
