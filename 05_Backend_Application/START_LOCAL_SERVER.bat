@echo off
title Roots and Leaves - Local PHP & MariaDB Server Launcher
echo ======================================================================
echo   Roots ^& Leaves – Nursery ^& Agro Equipment E-Commerce (Task 3 / P6)
echo   Student: M L Umaima (col62825)
echo ======================================================================
echo.
echo [1/3] Checking MariaDB database connection...
"C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3306 -u root -e "SELECT 1;" >nul 2>&1
if %ERRORLEVEL% EQU 0 (
    echo       Connected to MariaDB on port 3306. Importing roots_and_leaves.sql...
    "C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3306 -u root < "%~dp0..\06_Database\roots_and_leaves.sql"
) else (
    "C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3307 -u root -e "SELECT 1;" >nul 2>&1
    if %ERRORLEVEL% EQU 0 (
        echo       Connected to MariaDB on port 3307. Importing roots_and_leaves.sql...
        "C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3307 -u root < "%~dp0..\06_Database\roots_and_leaves.sql"
    ) else (
        echo       Starting XAMPP MariaDB on port 3307...
        start "" /B "C:\xampp\mysql\bin\mysqld.exe" --port=3307 --bind-address=127.0.0.1
        timeout /t 3 /nobreak >nul
        "C:\xampp\mysql\bin\mysql.exe" -h 127.0.0.1 -P 3307 -u root < "%~dp0..\06_Database\roots_and_leaves.sql"
    )
)
echo [2/3] Opening Roots ^& Leaves in your browser at http://localhost:8000 ...
start "" "http://localhost:8000/index.php"
echo [3/3] Starting PHP 8 Server on http://localhost:8000 (Press Ctrl+C to stop)...
"C:\xampp\php\php.exe" -S localhost:8000 -t "%~dp0"
