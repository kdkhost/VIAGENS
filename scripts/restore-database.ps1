param(
    [Parameter(Mandatory = $true)]
    [string]$Arquivo
)

$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $PSScriptRoot
Set-Location "$Root\backend"

$envFile = Get-Content ".env"
$db = ($envFile | Select-String "^DB_DATABASE=").ToString().Split("=", 2)[1]
$user = ($envFile | Select-String "^DB_USERNAME=").ToString().Split("=", 2)[1]
$pass = ($envFile | Select-String "^DB_PASSWORD=").ToString().Split("=", 2)[1]
$host = ($envFile | Select-String "^DB_HOST=").ToString().Split("=", 2)[1]

Get-Content $Arquivo | mysql -h $host -u $user "-p$pass" $db
Write-Host "Restauracao concluida."
