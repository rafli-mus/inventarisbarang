@echo off
title Backup Data Inventaris
REM Menyimpan seluruh data database ke database\inventaris_baru.sql
REM Syarat: MySQL di XAMPP Control Panel sudah START.
cd /d "%~dp0"
set MYSQLBIN=C:\xampp\mysql\bin
if not exist "%MYSQLBIN%\mysqldump.exe" (
  echo [GAGAL] XAMPP tidak ditemukan di C:\xampp. Ubah baris MYSQLBIN di file ini.
  pause
  exit /b 1
)
if not exist database mkdir database
for /f %%i in ('powershell -NoProfile -Command "Get-Date -Format yyyy-MM-dd_HHmm"') do set TGL=%%i
echo Menyimpan data ...
"%MYSQLBIN%\mysqldump.exe" -u root --add-drop-table --routines --default-character-set=utf8mb4 inventaris_baru > database\inventaris_baru.sql
if errorlevel 1 (
  echo [GAGAL] Pastikan MySQL di XAMPP sudah Start.
  pause
  exit /b 1
)
copy /y database\inventaris_baru.sql "database\backup_%TGL%.sql" >nul
echo.
echo [BERHASIL] Data tersimpan di:
echo   database\inventaris_baru.sql
echo   database\backup_%TGL%.sql  (salinan bertanggal)
echo.
echo Untuk pindah laptop: salin SELURUH folder inventarisbarang (termasuk folder uploads).
pause
