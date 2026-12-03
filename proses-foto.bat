@echo off
REM Proses foto mobil dari assets\img\_mentah\{model}\ ke assets\img\models\{model}\
REM Klik dua kali file ini. Untuk satu model saja: proses-foto.bat xpander
cd /d "%~dp0"
C:\xampp\php\php.exe -d extension=gd tools\proses-foto.php %1
echo.
pause
