@echo off
setlocal

cd /d "%~dp0\.."

:: Cek apakah port 8000 sudah berjalan
netstat -ano | findstr ":8000" | findstr "LISTENING" >nul 2>&1
if not errorlevel 1 (
    exit /b 0
)

:: Deteksi lokasi PHP
set "PHP_BIN=php"
where php >nul 2>&1
if errorlevel 1 (
    if exist "C:\xampp\php\php.exe" (
        set "PHP_BIN=C:\xampp\php\php.exe"
    )
)

:: Jalankan Laravel server secara lokal di port 8000
%PHP_BIN% artisan serve --host=127.0.0.1 --port=8000 >> "%~dp0\..\storage\logs\serve.log" 2>&1

