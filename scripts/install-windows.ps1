$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $PSScriptRoot

Set-Location "$Root\backend"
if (-not (Test-Path ".env")) {
    Copy-Item ".env.example" ".env"
}
composer install
php artisan key:generate --force
php artisan system:install
npm install
npm run build

Set-Location "$Root\frontend"
npm install
npm run build

Write-Host "Instalacao concluida. Painel: http://127.0.0.1:8013/admin/ | Frontend: http://127.0.0.1:3013/"
