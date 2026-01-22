@echo off
REM ============================================
REM Sistem Penjualan CI3 - Auto Start Server
REM ============================================

setlocal enabledelayedexpansion

echo.
echo ============================================
echo   SISTEM PENJUALAN - Auto Server Starter
echo ============================================
echo.

REM Get the directory where this script is located
set PROJECT_DIR=%~dp0

REM Check if PHP is installed
php -v >nul 2>&1
if errorlevel 1 (
    echo ERROR: PHP tidak terinstall atau tidak ada di PATH
    echo.
    echo Solusi:
    echo 1. Install PHP dari https://www.php.net/downloads
    echo 2. Tambahkan PHP ke environment PATH
    echo 3. Restart Command Prompt
    echo.
    pause
    exit /b 1
)

REM Check if MySQL is running (optional check)
REM You can add MySQL check here if needed

echo.
echo ✓ PHP terdeteksi: 
php -v | findstr /R "PHP [0-9]"
echo.
echo ✓ Project Directory: %PROJECT_DIR%
echo.

REM Start the server in a new command window
echo Menjalankan server di http://localhost:8000
echo.

REM Open browser after a short delay
timeout /t 2 /nobreak >nul
start http://localhost:8000

REM Start PHP server
cd /d "%PROJECT_DIR%public"
php -S localhost:8000 -r router.php

pause
