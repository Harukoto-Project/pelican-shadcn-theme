param(
    [Parameter(Mandatory)][string]$Panel,
    [Parameter(Mandatory)][string]$NodePath
)

$ErrorActionPreference = 'Stop'
$source = Join-Path $PSScriptRoot 'plugins/haru-theme'
$target = Join-Path $Panel 'plugins/haru-theme'
$npm = Join-Path (Split-Path $NodePath) 'npm.cmd'
$packageFiles = 'package.json', 'package-lock.json', 'tsconfig.json'

foreach ($directory in 'resources', 'lang') {
    $destination = Join-Path $target $directory
    New-Item -ItemType Directory -Path $destination -Force | Out-Null
    Copy-Item (Join-Path $source "$directory/*") $destination -Recurse -Force
}
foreach ($file in $packageFiles) {
    Copy-Item (Join-Path $source $file) $target -Force
}

$lockHash = (Get-FileHash (Join-Path $source 'package-lock.json')).Hash
$stamp = Join-Path $target 'node_modules/.haru-lock'
if (!(Test-Path $stamp) -or (Get-Content $stamp -Raw).Trim() -ne $lockHash) {
    & $npm ci --prefix $target --no-audit --no-fund
    if ($LASTEXITCODE -ne 0) {
        throw 'Could not install Haru Theme frontend dependencies.'
    }
    Set-Content -LiteralPath $stamp -Value $lockHash -Encoding ascii
}

& $NodePath (Join-Path $target 'resources/icons/prepare.cjs')
if ($LASTEXITCODE -ne 0) {
    throw 'Could not prepare Haru Theme Material Icons.'
}
