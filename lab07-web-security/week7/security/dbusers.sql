-- A MySQL user that can only READ the joke database
CREATE USER 'jokereader'@'localhost' IDENTIFIED BY 'Reader2026!';
GRANT SELECT ON ijdb.* TO 'jokereader'@'localhost';
FLUSH PRIVILEGES;

-- See what a user is allowed to do
SHOW GRANTS FOR 'jokereader'@'localhost';

-- Take a permission away (e.g. when someone leaves the company)
-- REVOKE SELECT ON ijdb.* FROM 'jokereader'@'localhost';
-- DROP USER 'jokereader'@'localhost';
