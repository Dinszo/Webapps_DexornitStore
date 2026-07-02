@echo off
echo ========================================
echo Fix Laragon MySQL Permission
echo ========================================
echo.

SET MYSQL_PATH="D:\Software\laragon\bin\mysql\mysql-8.4.3-winx64\bin\mysql.exe"

echo Connecting to MySQL...
%MYSQL_PATH% -u root -e "GRANT ALL PRIVILEGES ON *.* TO 'root'@'localhost' WITH GRANT OPTION; FLUSH PRIVILEGES;"
%MYSQL_PATH% -u root -e "GRANT ALL PRIVILEGES ON *.* TO 'root'@'127.0.0.1' WITH GRANT OPTION; FLUSH PRIVILEGES;"
%MYSQL_PATH% -u root -e "GRANT ALL PRIVILEGES ON *.* TO 'root'@'%%' WITH GRANT OPTION; FLUSH PRIVILEGES;"

echo.
echo Testing connection...
%MYSQL_PATH% -u root -h 127.0.0.1 -e "SELECT 'Connection successful!' AS Status;"

echo.
echo Done! Press any key to exit...
pause > nul
