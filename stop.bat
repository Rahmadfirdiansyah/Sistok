@echo off
title Stok Dasen - Stop Server
cd /d "%~dp0"

echo ========================================
echo    Stok Dasen - Stopping Server...
echo ========================================
echo.

REM Kill semua proses PHP yang listen di port 8000
for /f "tokens=5" %%a in ('netstat -aon ^| findstr ":8000" ^| findstr "LISTENING"') do (
    echo Menghentikan proses PID: %%a
    taskkill /PID %%a /F >nul 2>&1
)

echo.
echo Server telah dihentikan.
echo.
pause
