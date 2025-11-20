-- database.sql
CREATE DATABASE IF NOT EXISTS library_db;
USE library_db;

CREATE TABLE IF NOT EXISTS students (
  student_id INT AUTO_INCREMENT PRIMARY KEY,
  name VARCHAR(100) NOT NULL,
  password VARCHAR(255) NOT NULL
);

CREATE TABLE IF NOT EXISTS books (
  book_id INT AUTO_INCREMENT PRIMARY KEY,
  title VARCHAR(255) NOT NULL,
  author VARCHAR(150),
  category VARCHAR(100),
  available TINYINT(1) DEFAULT 1
);

CREATE TABLE IF NOT EXISTS issue_requests (
  request_id INT AUTO_INCREMENT PRIMARY KEY,
  student_id INT NOT NULL,
  book_id INT NOT NULL,
  status VARCHAR(20) DEFAULT 'Pending',
  request_time TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
  FOREIGN KEY (student_id) REFERENCES students(student_id) ON DELETE CASCADE,
  FOREIGN KEY (book_id) REFERENCES books(book_id) ON DELETE CASCADE
);

-- sample books
INSERT INTO books (title, author, category, available) VALUES
('Introduction to Algorithms', 'Cormen', 'CS', 1),
('Clean Code', 'Robert C. Martin', 'CS', 1),
('Database System Concepts', 'Silberschatz', 'DBMS', 1),
('Operating System Concepts', 'Silberschatz', 'OS', 1);
