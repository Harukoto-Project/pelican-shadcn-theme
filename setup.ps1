param([string]$NodePath)

$ErrorActionPreference = 'Stop'
$local = Join-Path $PSScriptRoot '.local'
$panel = Join-Path $local 'panel'
$phpDir = Join-Path $local 'php'
$php = Join-Path $phpDir 'php.exe'
$yarnBin = Join-Path $local 'yarn/bin'
$nodeFile = Join-Path $local 'node-path.txt'
$version = 'v1.0.0-rc.4'

function Invoke-Checked {
    param([string]$Program, [string[]]$Arguments)
    & $Program @Arguments
    if ($LASTEXITCODE -ne 0) {
        throw "$Program exited with code $LASTEXITCODE."
    }
}

New-Item -ItemType Directory -Force $local | Out-Null
if (!$NodePath) {
    $NodePath = if (Test-Path $nodeFile) { Get-Content $nodeFile } else { (Get-Command node.exe).Source }
}
$node = (Resolve-Path -LiteralPath $NodePath).Path
$nodeVersion = & $node --version
if ($LASTEXITCODE -ne 0 -or $nodeVersion -notmatch '^v(\d+\.\d+\.\d+)$') {
    throw 'Provide the path to a working Node.js executable via -NodePath.'
}
$nodeRelease = [version]$Matches[1]
if ($nodeRelease -lt [version]'24.0.0' -and ($nodeRelease.Major -ne 22 -or $nodeRelease.Minor -lt 12)) {
    throw 'Provide Node.js 24 LTS (or Node.js 22.12+) via -NodePath.'
}
Set-Content -Encoding UTF8 $nodeFile $node

if (!(Test-Path "$panel/artisan")) {
    Invoke-Checked git @('clone', '--quiet', '--depth', '1', '--branch', $version, 'https://github.com/pelican/panel.git', $panel)
}
if (!(Test-Path $php)) {
    $phpArchive = Join-Path $local 'php.zip'
    Invoke-WebRequest -UseBasicParsing 'https://downloads.php.net/~windows/releases/php-8.4.28-nts-Win32-vs17-x64.zip' -OutFile $phpArchive
    Expand-Archive $phpArchive $phpDir -Force
}
@(
    ('extension_dir="' + (Join-Path $phpDir 'ext') + '"')
    'memory_limit=512M'
    'date.timezone=Asia/Tokyo'
    'extension=curl'
    'extension=fileinfo'
    'extension=gd'
    'extension=intl'
    'extension=mbstring'
    'extension=openssl'
    'extension=pdo_sqlite'
    'extension=sodium'
    'extension=sqlite3'
    'extension=zip'
) | Set-Content -Encoding ascii "$phpDir/php.ini"

if (!(Test-Path "$yarnBin/yarn.js")) {
    $yarnArchive = Join-Path $local 'yarn.tgz'
    Invoke-WebRequest -UseBasicParsing 'https://registry.npmjs.org/yarn/-/yarn-1.22.22.tgz' -OutFile $yarnArchive
    $yarnDir = Join-Path $local 'yarn'
    New-Item -ItemType Directory -Force $yarnDir | Out-Null
    Invoke-Checked "$env:SystemRoot/System32/tar.exe" @('-xzf', $yarnArchive, '-C', $yarnDir, '--strip-components=1')
}

if (!(Test-Path "$panel/.env")) {
    @'
APP_ENV=local
APP_DEBUG=true
APP_KEY=
APP_URL=http://127.0.0.1:8080
APP_INSTALLED=true
APP_LOCALE=en
DB_CONNECTION=sqlite
DB_DATABASE=database.sqlite
SESSION_DRIVER=file
CACHE_STORE=file
QUEUE_CONNECTION=sync
MAIL_MAILER=log
PANEL_PLUGIN_DEV_MODE=true
FILAMENT_DEFAULT_THEME=haru-theme
'@ | Set-Content -Encoding ascii "$panel/.env"
}
if (!(Test-Path "$panel/database/database.sqlite")) {
    New-Item -ItemType File "$panel/database/database.sqlite" | Out-Null
}

$themeSource = Join-Path $PSScriptRoot 'plugins/haru-theme'
$themeTarget = Join-Path $panel 'plugins/haru-theme'
New-Item -ItemType Directory -Force $themeTarget | Out-Null
if (!(Test-Path "$themeTarget/plugin.json")) {
    Copy-Item "$themeSource/plugin.json" $themeTarget
}
if (!(Test-Path "$themeTarget/src")) {
    New-Item -ItemType Junction -Path "$themeTarget/src" -Target "$themeSource/src" | Out-Null
}
$previousPath = $env:Path
$previousComposerHome = $env:COMPOSER_HOME
$previousComposerCache = $env:COMPOSER_CACHE_DIR
$previousYarnCache = $env:YARN_CACHE_FOLDER
$env:Path = "$phpDir;$(Split-Path $node);$yarnBin;$env:Path"
$env:COMPOSER_HOME = Join-Path $local 'composer'
$env:COMPOSER_CACHE_DIR = Join-Path $env:COMPOSER_HOME 'cache'
$env:YARN_CACHE_FOLDER = Join-Path $local 'yarn-cache'
Push-Location $panel
try {
    & (Join-Path $PSScriptRoot 'sync-theme.ps1') -Panel $panel -NodePath $node

    # Use PSR-4 autoloading for local development and keep Pelican's lockfile.
    $composerFile = Join-Path $panel 'composer.json'
    $composerOriginal = [IO.File]::ReadAllBytes($composerFile)
    try {
        Invoke-Checked composer @('config', 'optimize-autoloader', 'false')
        Invoke-Checked composer @('install', '--no-dev', '--no-interaction', '--prefer-dist')
    } finally {
        [IO.File]::WriteAllBytes($composerFile, $composerOriginal)
    }
    if (Select-String -Path .env -Pattern '^APP_KEY=\s*$' -Quiet) {
        Invoke-Checked $php @('artisan', 'key:generate', '--no-interaction')
    }
    Invoke-Checked $php @('artisan', 'migrate', '--seed', '--force', '--no-interaction')
    Invoke-Checked $node @("$yarnBin/yarn.js", 'install', '--frozen-lockfile', '--non-interactive')
    $manifestPath = Join-Path $themeTarget 'plugin.json'
    $status = (Get-Content $manifestPath -Raw | ConvertFrom-Json).meta.status
    if ($status -ne 'enabled') {
        Invoke-Checked $php @('artisan', 'p:plugin:install', 'haru-theme', '--no-interaction')
        if ((Get-Content $manifestPath -Raw | ConvertFrom-Json).meta.status -ne 'enabled') {
            throw 'Pelican did not enable Haru Theme. Check the Artisan output.'
        }
    } else {
        Invoke-Checked $node @('node_modules/vite/bin/vite.js', 'build')
    }
} finally {
    Pop-Location
    $env:Path = $previousPath
    $env:COMPOSER_HOME = $previousComposerHome
    $env:COMPOSER_CACHE_DIR = $previousComposerCache
    $env:YARN_CACHE_FOLDER = $previousYarnCache
}
