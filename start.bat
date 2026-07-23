@echo off
title Stok Dasen - Server
cd /d "%~dp0"

echo ========================================
echo    Stok Dasen - Starting Server...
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
    echo Lalu jalankan install.bat terlebih dahulu.
    echo.
    pause
    exit /b 1
)

REM Cek apakah database sudah di-migrate
if not exist "database\database.sqlite" (
    echo [WARNING] Database belum dibuat!
    echo Jalankan install.bat terlebih dahulu.
    echo.
    pause
    exit /b 1
)

echo Server berjalan di: http://localhost:8000
echo Akses dari PC lain : http://[IP-PC-INI]:8000
echo.
echo Tekan Ctrl+C untuk menghentikan server.
echo.

REM Buka browser otomatis setelah 2 detik
start "" cmd /c "timeout /t 2 >nul && start http://localhost:8000"

REM Jalankan Laravel server
php\php.exe artisan serve --host=0.0.0.0 --port=8000
