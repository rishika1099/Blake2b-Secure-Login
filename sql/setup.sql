-- Creates both databases. Re-running it resets them.

DROP DATABASE IF EXISTS security;
CREATE DATABASE security;
CREATE TABLE security.users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL UNIQUE,
    email VARCHAR(100) NOT NULL,
    password CHAR(32) NOT NULL,
    trn_date DATETIME NOT NULL
);

-- The vulnerable site: plain text passwords, made-up users.
DROP DATABASE IF EXISTS baddb;
CREATE DATABASE baddb;
CREATE TABLE baddb.users (
    id INT AUTO_INCREMENT PRIMARY KEY,
    username VARCHAR(50) NOT NULL,
    email VARCHAR(100) NOT NULL,
    password VARCHAR(100) NOT NULL
);
INSERT INTO baddb.users (username, email, password) VALUES
    ('alice', 'alice@example.com', '789456123'),
    ('bob', 'bob@example.com', 'qwerty'),
    ('carol', 'carol@example.com', 'asdf'),
    ('admin', 'admin@example.com', '123456'),
    ('tom', 'tom@example.com', 'happy'),
    ('john', 'john@example.com', 'isaa12');

-- One user per site, with the least access each needs. Passwords match db.php;
-- the database only accepts connections from its own machine.
CREATE OR REPLACE USER 'demo_secure'@'localhost' IDENTIFIED BY 'demo_secure';
GRANT SELECT, INSERT ON security.users TO 'demo_secure'@'localhost';
CREATE OR REPLACE USER 'demo_secure'@'127.0.0.1' IDENTIFIED BY 'demo_secure';
GRANT SELECT, INSERT ON security.users TO 'demo_secure'@'127.0.0.1';
CREATE OR REPLACE USER 'demo_vulnerable'@'localhost' IDENTIFIED BY 'demo_vulnerable' WITH MAX_USER_CONNECTIONS 5 MAX_STATEMENT_TIME 2;
GRANT SELECT ON baddb.users TO 'demo_vulnerable'@'localhost';
CREATE OR REPLACE USER 'demo_vulnerable'@'127.0.0.1' IDENTIFIED BY 'demo_vulnerable' WITH MAX_USER_CONNECTIONS 5 MAX_STATEMENT_TIME 2;
GRANT SELECT ON baddb.users TO 'demo_vulnerable'@'127.0.0.1';
