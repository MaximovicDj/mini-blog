$ErrorActionPreference = 'Stop'
$projectRoot = Split-Path -Parent $PSScriptRoot

function Invoke-Docker {
    & docker @args
    if ($LASTEXITCODE -ne 0) {
        throw "Docker provera nije uspela (exit code $LASTEXITCODE)."
    }
}

Push-Location $projectRoot
try {
    Write-Host 'Provera: Laravel zavisnosti i feature testovi'
    Invoke-Docker compose exec -T backend composer validate --strict
    Invoke-Docker compose exec -T backend php artisan test

    Write-Host 'Provera: Vue tipovi i produkcioni build'
    Push-Location frontend
    try {
        & npm.cmd run build
        if ($LASTEXITCODE -ne 0) { throw 'Frontend build nije uspeo.' }
    } finally {
        Pop-Location
    }

    Write-Host 'Provera: API i stvarna MySQL veza'
    $health = Invoke-RestMethod -Uri 'http://127.0.0.1:8000/api/health' -TimeoutSec 15
    if ($health.status -ne 'ok' -or $health.database -ne 'connected') {
        throw 'API nije potvrdio vezu sa bazom.'
    }

    Write-Host 'Provera: phpMyAdmin i Mailpit HTTP'
    foreach ($address in @('http://127.0.0.1:8080/', 'http://127.0.0.1:8025/')) {
        $response = Invoke-WebRequest -Uri $address -UseBasicParsing -TimeoutSec 15
        if ($response.StatusCode -ne 200) { throw "Servis nije dostupan: $address" }
    }

    Write-Host 'Provera: Laravel SMTP slanje u Mailpit'
    $before = Invoke-RestMethod -Uri 'http://127.0.0.1:8025/api/v1/messages' -TimeoutSec 15
    Invoke-Docker compose exec -T backend php /opt/mini-blog/scripts/send-test-mail.php
    $after = Invoke-RestMethod -Uri 'http://127.0.0.1:8025/api/v1/messages' -TimeoutSec 15
    if ($after.total -le $before.total) { throw 'Test mejl nije pronadjen u Mailpit-u.' }

    Write-Host 'Sve automatske provere su prosle.'
} finally {
    Pop-Location
}
