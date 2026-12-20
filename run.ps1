# Starts the Laravel app with the PHP build that has the PostgreSQL driver.
# (Herd Lite's php, which comes first on PATH, has no pdo_pgsql.)
$php = "$env:LOCALAPPDATA\Microsoft\WinGet\Packages\PHP.PHP.NTS.8.5_Microsoft.Winget.Source_8wekyb3d8bbwe\php.exe"
Set-Location $PSScriptRoot
& $php artisan serve --port=8000
