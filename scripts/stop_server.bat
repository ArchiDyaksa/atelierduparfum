@echo off
setlocal

echo [My Fragrance Wardrobe] Menghentikan server Laravel...

for /f "tokens=5" %%a in ('netstat -ano ^| findstr ":8000" ^| findstr "LISTENING"') do (
    echo Menutup proses PID: %%a
    taskkill /F /PID %%a >nul 2>&1
)

echo Server di port 8000 telah dihentikan.
echo.
pause
