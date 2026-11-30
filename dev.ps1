param(
    [ValidateSet('Serve', 'Build', 'Artisan')]
    [string]$Mode = 'Serve',
    [Parameter(ValueFromRemainingArguments)]
    [string[]]$ArtisanArgs
)

$ErrorActionPreference = 'Stop'
$localDir = Join-Path $PSScriptRoot '.local'
$php = Join-Path $localDir 'php/php.exe'
$panel = Join-Path $localDir 'panel'
$node = Get-Content (Join-Path $localDir 'node-path.txt') -TotalCount 1
$vite = Join-Path $panel 'node_modules/vite/bin/vite.js'
$previousPath = $env:Path
$previousYarnCache = $env:YARN_CACHE_FOLDER
$env:Path = "$(Split-Path $php);$(Split-Path $node);$(Join-Path $localDir 'yarn/bin');$env:Path"
$env:YARN_CACHE_FOLDER = Join-Path $localDir 'yarn-cache'

Push-Location $panel
try {
    switch ($Mode) {
        'Serve' { & $php artisan serve --host=127.0.0.1 --port=8080 --tries=1 }
        'Build' {
            & (Join-Path $PSScriptRoot 'sync-theme.ps1') -Panel $panel -NodePath $node
            & $node $vite build
        }
        'Artisan' { & $php artisan @ArtisanArgs }
    }
    exit $LASTEXITCODE
} finally {
    Pop-Location
    $env:Path = $previousPath
    $env:YARN_CACHE_FOLDER = $previousYarnCache
}
