param(
    [string]$Arquivo = ""
)

$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $PSScriptRoot
$BackupDir = Join-Path $Root "storage\backups"
New-Item -ItemType Directory -Force -Path $BackupDir | Out-Null

if (-not $Arquivo) {
    $Arquivo = Join-Path $BackupDir ("role-carioca-" + (Get-Date -Format "yyyyMMdd-HHmmss") + ".sql")
}

Set-Location "$Root\backend"
$envFile = Get-Content ".env"
$db = ($envFile | Select-String "^DB_DATABASE=").ToString().Split("=", 2)[1]
$user = ($envFile | Select-String "^DB_USERNAME=").ToString().Split("=", 2)[1]
$pass = ($envFile | Select-String "^DB_PASSWORD=").ToString().Split("=", 2)[1]
$host = ($envFile | Select-String "^DB_HOST=").ToString().Split("=", 2)[1]

mysqldump -h $host -u $user "-p$pass" $db | Out-File -FilePath $Arquivo -Encoding utf8
Write-Host "Backup gerado em $Arquivo"
