$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot

function Invoke-Docker {
    & docker @args
    if ($LASTEXITCODE -ne 0) {
        throw "Docker komanda nije uspela (exit code $LASTEXITCODE)."
    }
}

Push-Location $projectRoot
try {
    $rollupBinary = Join-Path $projectRoot 'frontend/node_modules/@rollup/rollup-win32-x64-msvc/rollup.win32-x64-msvc.node'
    if (Test-Path -LiteralPath $rollupBinary) {
        try {
            $handle = [System.IO.File]::Open($rollupBinary, [System.IO.FileMode]::Open, [System.IO.FileAccess]::ReadWrite, [System.IO.FileShare]::None)
            $handle.Dispose()
        } catch {
            throw 'Rollup fajl je zauzet ili nije dostupan za upis. Zaustavi npm run dev/build (Ctrl+C u njegovom terminalu), pa ponovi setup.'
        }
    }

    Invoke-Docker info --format '{{.ServerVersion}}'

    if (-not (Test-Path -LiteralPath '.env')) {
        Copy-Item -LiteralPath '.env.example' -Destination '.env'
    }
    if (-not (Test-Path -LiteralPath 'backend/.env')) {
        Copy-Item -LiteralPath 'backend/.env.example' -Destination 'backend/.env'
    }

    Invoke-Docker compose config --quiet
    Invoke-Docker compose build backend
    Invoke-Docker compose run --rm --no-deps backend composer install --no-interaction --prefer-dist

    $appKey = Get-Content -LiteralPath 'backend/.env' | Where-Object { $_ -match '^APP_KEY=.+$' }
    if (-not $appKey) {
        Invoke-Docker compose run --rm --no-deps backend php artisan key:generate
    }

    Invoke-Docker compose up -d --wait --wait-timeout 180 mysql mailpit phpmyadmin
    Invoke-Docker compose run --rm backend php artisan migrate --force
    Invoke-Docker compose up -d --wait --wait-timeout 120 backend

    Push-Location frontend
    try {
        & npm.cmd ci
        if ($LASTEXITCODE -ne 0) { throw 'npm ci nije uspeo. Ako je greska EPERM, zaustavi frontend dev/build proces pre ponovnog pokretanja.' }
    } finally {
        Pop-Location
    }

    & (Join-Path $PSScriptRoot 'verify.ps1')

    Write-Host ''
    Write-Host 'Backend i prateci servisi su spremni.'
    Write-Host 'Frontend: cd frontend; npm.cmd run dev'
    Write-Host 'Vue: http://localhost:5173'
    Write-Host 'API: http://localhost:8000/api/health'
    Write-Host 'phpMyAdmin: http://localhost:8080'
    Write-Host 'Mailpit: http://localhost:8025'
} finally {
    Pop-Location
}
