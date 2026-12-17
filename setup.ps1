param([string]$Xampp = 'C:\xampp')
$ErrorActionPreference = 'Stop'
if (-not (Test-Path .env)) { Copy-Item .env.example .env }
composer install
php artisan key:generate --force
$mysql = Join-Path $Xampp 'mysql\bin\mysql.exe'
& $mysql -u root -e "CREATE DATABASE IF NOT EXISTS perpustakaan CHARACTER SET utf8mb4"
cmd /c "`"$mysql`" -u root perpustakaan < database\dump\perpustakaan.sql"
php artisan optimize:clear
'Selesai. Jalankan: php artisan serve'
'Login contoh: superadmin@sibiner.test / password123'
