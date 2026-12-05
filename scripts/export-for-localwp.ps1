# Packages the running Docker site as a zip that LocalWP can import.
# The zip holds database.sql and wp-content/; drag it onto the Local app window to import.
# Run from the wordpress-agency folder:  powershell -ExecutionPolicy Bypass -File scripts\export-for-localwp.ps1
$ErrorActionPreference = "Stop"
Set-Location (Split-Path $PSScriptRoot -Parent)

$out = Join-Path (Get-Location) "export"
$stage = Join-Path $out "corvane-site"
if (Test-Path $stage) { Remove-Item $stage -Recurse -Force }
New-Item -ItemType Directory -Force $stage | Out-Null

Write-Host "Exporting database..."
docker compose run --rm cli wp db export /export/corvane-site/database.sql --add-drop-table | Out-Host

Write-Host "Copying wp-content..."
docker compose cp wordpress:/var/www/html/wp-content "$stage/wp-content" | Out-Host

$zip = Join-Path $out "corvane-localwp.zip"
if (Test-Path $zip) { Remove-Item $zip -Force }
Compress-Archive -Path "$stage/*" -DestinationPath $zip
Remove-Item $stage -Recurse -Force

Write-Host "Created $zip"
Write-Host "Import it into LocalWP by dragging the zip onto the Local app window."
