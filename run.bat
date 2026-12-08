@echo off
title CargoTrace - Server
cd /d "%~dp0"
echo CargoTrace berjalan di http://127.0.0.1:8000
echo Login: admin@cargotrace.test  /  password
echo Tekan CTRL+C untuk berhenti.
start "" http://127.0.0.1:8000
php artisan serve
