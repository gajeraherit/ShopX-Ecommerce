@echo off
echo ========================================
echo ShopX E-Commerce - Quick Setup
echo ========================================
echo.

echo Step 1: Checking XAMPP installation...
if not exist "C:\xampp\mysql\bin\mysql.exe" (
    echo ERROR: XAMPP not found at C:\xampp
    echo Please install XAMPP first!
    pause
    exit /b 1
)
echo XAMPP found!
echo.

echo Step 2: Importing database...
echo Please make sure Apache and MySQL are running in XAMPP!
echo.
pause

cd /d "c:\xampp\htdocs\ShopX - E-Commerce Website"

echo Importing shopx_database.sql...
"C:\xampp\mysql\bin\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS shopx_db;"
"C:\xampp\mysql\bin\mysql.exe" -u root shopx_db < shopx_database.sql

if %ERRORLEVEL% EQU 0 (
    echo.
    echo ========================================
    echo SUCCESS! Database imported successfully
    echo ========================================
    echo.
    echo Default Credentials:
    echo.
    echo Admin Login:
    echo   Email: admin@shopx.com
    echo   Password: admin123
    echo.
    echo Test User:
    echo   Email: user@shopx.com
    echo   Password: user123
    echo.
    echo ========================================
    echo Access the website:
    echo   Homepage: http://localhost/ShopX - E-Commerce Website/
    echo   Admin: http://localhost/ShopX - E-Commerce Website/admin/
    echo ========================================
    echo.
    start http://localhost/ShopX - E-Commerce Website/
) else (
    echo.
    echo ERROR: Database import failed!
    echo Please check if MySQL is running in XAMPP.
)

echo.
pause
