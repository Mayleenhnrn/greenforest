@echo off
echo ========================================
echo KANIKI Event Management System
echo Client Cleanup and Adidas Setup
echo ========================================
echo.
echo This script will:
echo 1. Delete all existing client accounts
echo 2. Delete all events and participants
echo 3. Create a new Adidas client account
echo.
echo WARNING: This action cannot be undone!
echo The superadmin account will be preserved.
echo.
set /p confirm="Are you sure you want to continue? (yes/no): "

if /i not "%confirm%"=="yes" (
    echo.
    echo Operation cancelled.
    pause
    exit /b
)

echo.
echo Starting cleanup process...
echo.

REM Step 1: Clean up existing clients
echo Step 1: Cleaning up existing clients...
php artisan db:seed --class=CleanupClientsSeeder

if %errorlevel% neq 0 (
    echo.
    echo ERROR: Cleanup failed!
    pause
    exit /b 1
)

echo.
echo Step 2: Creating Adidas client account...
php artisan db:seed --class=AdidasClientSeeder

if %errorlevel% neq 0 (
    echo.
    echo ERROR: Adidas client creation failed!
    pause
    exit /b 1
)

echo.
echo ========================================
echo Setup completed successfully!
echo ========================================
echo.
echo You can now login with:
echo   Email: adidas@eventmanagement.com
echo   Password: password
echo.
echo IMPORTANT: Change the password after first login!
echo.
pause

