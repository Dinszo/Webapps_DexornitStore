-- Fix MySQL User Permission
-- Jalankan script ini di MySQL Command Line atau phpMyAdmin

-- Cek user yang ada
SELECT User, Host FROM mysql.user WHERE User = 'root';

-- Grant permission untuk localhost
GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' IDENTIFIED BY '' WITH GRANT OPTION;

-- Grant permission untuk 127.0.0.1
GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' IDENTIFIED BY '' WITH GRANT OPTION;

-- Grant permission untuk semua host (development only)
GRANT ALL PRIVILEGES ON *.* TO 'root'@'%' IDENTIFIED BY '' WITH GRANT OPTION;

-- Apply changes
FLUSH PRIVILEGES;

-- Verify
SELECT User, Host FROM mysql.user WHERE User = 'root';
