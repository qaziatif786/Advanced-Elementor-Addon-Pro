# -------------------------------------------------------------------------
# 1. PHP Syntax Verification (Linting)
# -------------------------------------------------------------------------
Write-Host "Validating PHP syntax of modified/added files..." -ForegroundColor Cyan

$phpFiles = Get-ChildItem -Path d:\Amna\amna-core -Filter *.php -Recurse
$hasError = $false

foreach ($file in $phpFiles) {
    # Skip temporary files, cache folder, or build scripts
    if ($file.FullName -match "elementor-aeo-staging") { continue }
    if ($file.FullName -match "elementor-aeo-updated") { continue }
    
    # Run syntax check using XAMPP PHP
    $lintResult = C:\xampp\php\php.exe -l $file.FullName 2>&1
    if ($lastExitCode -ne 0) {
        Write-Host "SYNTAX ERROR DETECTED: $($file.FullName)" -ForegroundColor Red
        Write-Host $lintResult -ForegroundColor Yellow
        $hasError = $true
    }
}

if ($hasError) {
    Write-Host "Build aborted due to PHP syntax errors!" -ForegroundColor Red
    Exit 1
}

Write-Host "All PHP files are syntactically valid." -ForegroundColor Green

# -------------------------------------------------------------------------
# 2. Local Host Sync (Copy to active test site peakenergy)
# -------------------------------------------------------------------------
$localSiteDir = "C:\xampp\htdocs\peakenergy\wp-content\plugins\elementor-aeo"
Write-Host "Syncing workspace to XAMPP local test site ($localSiteDir)..." -ForegroundColor Cyan

if (Test-Path $localSiteDir) {
    Remove-Item -Recurse -Force $localSiteDir -ErrorAction SilentlyContinue
}
New-Item -ItemType Directory -Path $localSiteDir -Force | Out-Null
Copy-Item -Path d:\Amna\amna-core\* -Destination $localSiteDir -Recurse -Force

# Remove Git folders and build script from local site so it acts like a clean install
if (Test-Path "$localSiteDir\.git") { Remove-Item -Recurse -Force "$localSiteDir\.git" }
if (Test-Path "$localSiteDir\.agents") { Remove-Item -Recurse -Force "$localSiteDir\.agents" }
if (Test-Path "$localSiteDir\build_zip.ps1") { Remove-Item -Force "$localSiteDir\build_zip.ps1" }

Write-Host "Local site synced successfully!" -ForegroundColor Green

# -------------------------------------------------------------------------
# 3. Package Production ZIP & Update Staging Folder
# -------------------------------------------------------------------------
$stagingParent = "d:\Amna\elementor-aeo-staging"
$stagingDir = "$stagingParent\elementor-aeo"
$updatedDir = "d:\Amna\elementor-aeo-updated"

Write-Host "Building ZIP and staging packages..." -ForegroundColor Cyan

if (Test-Path $stagingParent) { Remove-Item -Recurse -Force $stagingParent }
if (Test-Path $updatedDir) { Remove-Item -Recurse -Force $updatedDir }

New-Item -ItemType Directory -Path $stagingDir -Force | Out-Null
New-Item -ItemType Directory -Path $updatedDir -Force | Out-Null

Copy-Item -Path d:\Amna\amna-core\* -Destination $stagingDir -Recurse -Force
Copy-Item -Path d:\Amna\amna-core\* -Destination $updatedDir -Recurse -Force

$dirsToClean = @($stagingDir, $updatedDir)
foreach ($dir in $dirsToClean) {
    if (Test-Path "$dir\.git") { Remove-Item -Recurse -Force "$dir\.git" }
    if (Test-Path "$dir\.agents") { Remove-Item -Recurse -Force "$dir\.agents" }
    if (Test-Path "$dir\build_zip.ps1") { Remove-Item -Force "$dir\build_zip.ps1" }
}

tar -acf d:\Amna\elementor-aeo.zip -C $stagingParent elementor-aeo
Remove-Item -Recurse -Force $stagingParent

Write-Host "ZIP packaging complete: D:\Amna\elementor-aeo.zip" -ForegroundColor Green
