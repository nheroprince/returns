# PowerShell Script to Copy Project to XAMPP htdocs
# Run this script as Administrator

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Moving Amuzu Quarterly Returns to htdocs" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

$sourcePath = "C:\Users\user\Documents\Returns\amuzu_quarterly"
$targetPath = "C:\xampp\htdocs\amuzu_quarterly"

# Check if source exists
if (-not (Test-Path $sourcePath)) {
    Write-Host "ERROR: Source path not found: $sourcePath" -ForegroundColor Red
    Write-Host "Please update the sourcePath variable in this script." -ForegroundColor Yellow
    exit 1
}

# Check if htdocs exists
if (-not (Test-Path "C:\xampp\htdocs")) {
    Write-Host "ERROR: XAMPP htdocs not found at C:\xampp\htdocs" -ForegroundColor Red
    Write-Host "Please verify XAMPP installation path." -ForegroundColor Yellow
    exit 1
}

# Check if target already exists
if (Test-Path $targetPath) {
    Write-Host "WARNING: Target folder already exists: $targetPath" -ForegroundColor Yellow
    $overwrite = Read-Host "Overwrite? (y/n)"
    if ($overwrite -ne 'y' -and $overwrite -ne 'Y') {
        Write-Host "Cancelled." -ForegroundColor Yellow
        exit 0
    }
    Write-Host "Removing existing folder..." -ForegroundColor Yellow
    Remove-Item $targetPath -Recurse -Force
}

# Copy files
Write-Host "Copying files from $sourcePath to $targetPath..." -ForegroundColor Green
try {
    Copy-Item $sourcePath $targetPath -Recurse -Force
    Write-Host "SUCCESS! Files copied." -ForegroundColor Green
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host "Next Steps:" -ForegroundColor Cyan
    Write-Host "========================================" -ForegroundColor Cyan
    Write-Host "1. Access: http://localhost/amuzu_quarterly/public/login.php" -ForegroundColor White
    Write-Host "2. Or test: http://localhost/amuzu_quarterly/public/info.php" -ForegroundColor White
    Write-Host "3. Update config/app.php base_url if needed" -ForegroundColor White
    Write-Host ""
} catch {
    Write-Host "ERROR: Failed to copy files" -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
    exit 1
}

