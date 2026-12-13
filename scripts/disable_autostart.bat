@echo off
setlocal

echo [My Fragrance Wardrobe] Menghapus Auto-start dan Mematikan Server...

:: 1. Hapus shortcut dari folder Startup Windows
set "STARTUP_FOLDER=%APPDATA%\Microsoft\Windows\Start Menu\Programs\Startup"
if exist "%STARTUP_FOLDER%\MyFragranceWardrobe_AutoStart.lnk" (
    del /f /q "%STARTUP_FOLDER%\MyFragranceWardrobe_AutoStart.lnk"
    echo [OK] Shortcut Auto-start di Windows Startup berhasil dihapus.
) else (
    echo [INFO] Shortcut Auto-start tidak ditemukan di Startup.
)

:: 2. Matikan server yang sedang berjalan di port 8000
echo Menghentikan proses di port 8000...
for /f "tokens=5" %%a in ('netstat -ano ^| findstr ":8000" ^| findstr "LISTENING"') do (
    echo Menutup PID: %%a
    taskkill /F /PID %%a >nul 2>&1
)

echo [SELESAI] Server telah dimatikan dan tidak akan berjalan otomatis lagi saat laptop dinyalakan.
echo.
pause
