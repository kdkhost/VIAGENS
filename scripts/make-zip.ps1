$ErrorActionPreference = "Stop"
$Root = Split-Path -Parent $PSScriptRoot
$Dist = Join-Path $Root "dist"
$Zip = Join-Path $Dist "role-carioca-viagens-erp.zip"
New-Item -ItemType Directory -Force -Path $Dist | Out-Null
if (Test-Path $Zip) {
    Remove-Item -LiteralPath $Zip
}

Push-Location $Root
try {
    tar.exe -a -c -f $Zip `
        --exclude='./dist' `
        --exclude='./.git' `
        --exclude='./backend/vendor' `
        --exclude='./backend/node_modules' `
        --exclude='./frontend/node_modules' `
        --exclude='./frontend/.next' `
        --exclude='./graphify-out/cache' `
        --exclude='./backend/.env' `
        --exclude='./backend/database/database.sqlite' `
        --exclude='./backend/storage/logs/*' `
        --exclude='./backend/storage/framework/cache/*' `
        --exclude='./backend/storage/framework/sessions/*' `
        --exclude='./backend/storage/framework/views/*' `
        .
} finally {
    Pop-Location
}
Write-Host "ZIP gerado em $Zip"
