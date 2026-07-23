@echo off
title Stok Dasen - Installer
cd /d "%~dp0"

echo ========================================
echo    Stok Dasen - First Time Setup
echo ========================================
echo.

REM Cek apakah folder php/ ada
if not exist "php\php.exe" (
    echo [ERROR] Folder php\ tidak ditemukan!
    echo.
    echo Silakan download PHP 8.3 dari:
    echo   https://windows.php.net/download
    echo.
    echo Pilih: VS16 x64 Thread Safe - ZIP
    echo Ekstrak isi zip ke folder "php\" di root project ini.
    echo.
    echo Struktur yang benar:
    echo   Stok-dasen\
    echo     php\
    echo       php.exe
    echo       php.ini
    echo       ext\
    echo       ...
    echo.
    pause
    exit /b 1
)

REM Cek apakah php.ini sudah ada, jika belum copy dari template
if not exist "php\php.ini" (
    if exist "php\php.ini-development" (
        echo [INFO] Menyalin php.ini dari template...
        copy "php\php.ini-development" "php\php.ini" >nul
    )
)

echo [1/4] Membuat database SQLite...
if not exist "database\database.sqlite" (
    type nul > "database\database.sqlite"
    echo       Database dibuat.
) else (
    echo       Database sudah ada.
)

echo.
echo [2/4] Generate application key...
php\php.exe artisan key:generate --force
echo.

echo [3/4] Menjalankan migrasi database...
php\php.exe artisan migrate --force
echo.

echo [4/4] Menjalankan seeder (data awal)...
php\php.exe artisan db:seed --force
echo.

echo ========================================
echo    Setup selesai!
echo ========================================
echo.
echo Jalankan start.bat untuk memulai server.
echo.
pause
