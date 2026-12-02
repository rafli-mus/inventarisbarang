@echo off
title Pulihkan Data Inventaris
REM Memasukkan database\inventaris_baru.sql ke MySQL di laptop ini.
REM Syarat: XAMPP terpasang di C:\xampp dan MySQL sudah START.
cd /d "%~dp0"
set MYSQLBIN=C:\xampp\mysql\bin
if not exist "%MYSQLBIN%\mysql.exe" (
  echo [GAGAL] XAMPP tidak ditemukan di C:\xampp. Ubah baris MYSQLBIN di file ini.
  pause
  exit /b 1
)
if not exist database\inventaris_baru.sql (
  echo [GAGAL] File database\inventaris_baru.sql tidak ada.
  pause
  exit /b 1
)
echo PERHATIAN: data inventaris di laptop INI akan DIGANTI dengan isi file
echo database\inventaris_baru.sql
echo.
set /p OK=Ketik YA lalu Enter untuk melanjutkan:
if /i not "%OK%"=="YA" (
  echo Dibatalkan.
  pause
  exit /b 0
)
"%MYSQLBIN%\mysql.exe" -u root -e "CREATE DATABASE IF NOT EXISTS inventaris_baru CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci"
if errorlevel 1 (
  echo [GAGAL] Pastikan MySQL di XAMPP sudah Start.
  pause
  exit /b 1
)
"%MYSQLBIN%\mysql.exe" -u root --default-character-set=utf8mb4 inventaris_baru < database\inventaris_baru.sql
if errorlevel 1 (
  echo [GAGAL] Import database gagal.
  pause
  exit /b 1
)
echo.
echo [BERHASIL] Data sudah masuk. Buka http://localhost/inventarisbarang
pause
