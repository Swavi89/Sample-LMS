CREATE DATABASE sample_lms;
use sample_lms;

CREATE TABLE IF NOT EXISTS books (
    book_id INT AUTO_INCREMENT PRIMARY KEY,
    title VARCHAR(255) NOT NULL,
    author VARCHAR(255) NOT NULL,
    availability TINYINT(1) DEFAULT 1
    -- availability: 1 = available, 0 = unavailable
);

CREATE TABLE members (
    member_id INT AUTO_INCREMENT PRIMARY KEY,
    name VARCHAR(255) NOT NULL
);

CREATE TABLE libraries (
    id INT AUTO_INCREMENT PRIMARY KEY,
    member_fk_id INT NOT NULL,
    book_fk_id INT NOT NULL,

    FOREIGN KEY (member_fk_id) REFERENCES members(member_id)
        ON DELETE CASCADE,
    FOREIGN KEY (book_fk_id) REFERENCES books(book_id)
        ON DELETE CASCADE
);

-- DROP TABLE books;
-- DROP TABLE members;
-- DROP TABLE libraries;

SELECT * FROM books;
SELECT * FROM members;
SELECT * FROM libraries;
