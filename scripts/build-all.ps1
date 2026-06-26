$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $PSScriptRoot

Set-Location "$Root\backend"
composer dump-autoload
npm install
npm run build
php artisan route:list

Set-Location "$Root\frontend"
npm install
npm run build

Write-Host "Build completo."
