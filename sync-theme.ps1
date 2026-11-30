param(
    [Parameter(Mandatory)][string]$Panel,
    [Parameter(Mandatory)][string]$NodePath
)

$ErrorActionPreference = 'Stop'
$source = $PSScriptRoot
$target = Join-Path $Panel 'plugins/haru-theme'
$packageFiles = 'package.json', 'pnpm-lock.yaml', 'tsconfig.json'

$targetSrc = Join-Path $target 'src'
$sourceSrc = Join-Path $source 'src'
$legacySrc = Join-Path $source 'plugins/haru-theme/src'
$existingSrc = Get-Item -LiteralPath $targetSrc -Force -ErrorAction SilentlyContinue
if ($existingSrc.LinkType -eq 'Junction' -and $existingSrc.Target -eq $legacySrc) {
    [IO.Directory]::Delete($targetSrc)
}
if (!(Test-Path -LiteralPath $targetSrc)) {
    New-Item -ItemType Junction -Path $targetSrc -Target $sourceSrc | Out-Null
}

foreach ($directory in 'resources', 'lang') {
    $destination = Join-Path $target $directory
    New-Item -ItemType Directory -Path $destination -Force | Out-Null
    Copy-Item (Join-Path $source "$directory/*") $destination -Recurse -Force
}
foreach ($file in $packageFiles) {
    Copy-Item (Join-Path $source $file) $target -Force
}

$lockHash = (Get-FileHash (Join-Path $source 'pnpm-lock.yaml')).Hash
$stamp = Join-Path $target 'node_modules/.haru-pnpm-lock'
if (!(Test-Path $stamp) -or (Get-Content $stamp -Raw).Trim() -ne $lockHash) {
    & pnpm.cmd --dir $target install --ignore-workspace --frozen-lockfile
    if ($LASTEXITCODE -ne 0) {
        throw 'Could not install Haru Theme frontend dependencies.'
    }
    Set-Content -LiteralPath $stamp -Value $lockHash -Encoding ascii
}

& $NodePath (Join-Path $target 'resources/icons/prepare.cjs')
if ($LASTEXITCODE -ne 0) {
    throw 'Could not prepare Haru Theme Material Icons.'
}
