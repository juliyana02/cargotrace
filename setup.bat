@echo off
title CargoTrace - Setup Otomatis
cd /d "%~dp0"
echo ==================================================
echo   CargoTrace - Setup Otomatis (Laravel + SQLite)
echo ==================================================
echo.

where php >nul 2>nul
if errorlevel 1 (
  echo [ERROR] PHP tidak ditemukan di PATH.
  echo Jika memakai XAMPP, tambahkan C:\xampp\php ke Environment Variables PATH.
  pause
  exit /b 1
)

where composer >nul 2>nul
if errorlevel 1 (
  echo [ERROR] Composer belum terpasang. Unduh di https://getcomposer.org/download/
  pause
  exit /b 1
)

if not exist database\database.sqlite type nul > database\database.sqlite
if not exist .env copy .env.example .env >nul

echo [1/3] Menginstal dependensi Laravel, mohon tunggu...
call composer install --no-interaction --prefer-dist
if errorlevel 1 (
  echo [ERROR] composer install gagal. Periksa koneksi internet dan ekstensi PHP.
  pause
  exit /b 1
)

findstr /C:"APP_KEY=base64" .env >nul
if errorlevel 1 php artisan key:generate --force

echo.
echo [2/3] Membuat database SQLite dan mengisi data contoh...
php artisan migrate:fresh --seed --force
if errorlevel 1 (
  echo [ERROR] Migrasi gagal. Pastikan ekstensi pdo_sqlite dan sqlite3 aktif di php.ini.
  pause
  exit /b 1
)

echo.
echo [3/3] Menjalankan server di http://127.0.0.1:8000
echo Login: admin@cargotrace.test  /  password
echo Tekan CTRL+C untuk menghentikan server.
echo.
start "" http://127.0.0.1:8000
php artisan serve
