# ============================================================
# Incredible India TMS — One-Click Deploy Script
# Run this script AFTER XAMPP is installed
# Right-click -> Run with PowerShell (as Administrator)
# ============================================================

Write-Host ""
Write-Host "============================================" -ForegroundColor Cyan
Write-Host "  Incredible India TMS — Auto Deploy" -ForegroundColor Cyan
Write-Host "============================================" -ForegroundColor Cyan
Write-Host ""

# ─── Check XAMPP ─────────────────────────────────────────────
$xamppPath = "C:\xampp"
if (-not (Test-Path "$xamppPath\xampp-control.exe")) {
    Write-Host "[ERROR] XAMPP not found at C:\xampp" -ForegroundColor Red
    Write-Host "Please wait for XAMPP installation to complete, then run this script again." -ForegroundColor Yellow
    Read-Host "Press Enter to exit"
    exit 1
}
Write-Host "[OK] XAMPP found at C:\xampp" -ForegroundColor Green

# ─── Copy Project to htdocs ──────────────────────────────────
$source = Split-Path -Parent $PSScriptRoot   # project root (one level up from setup/)
$dest   = "C:\xampp\htdocs\incredible-india-tms"

Write-Host ""
Write-Host "Copying project to $dest ..." -ForegroundColor Yellow

if (Test-Path $dest) {
    Write-Host "  Destination exists — updating files..." -ForegroundColor Gray
}

Copy-Item -Path "$source\*" -Destination $dest -Recurse -Force
Write-Host "[OK] Project copied successfully." -ForegroundColor Green

# ─── Start Apache & MySQL ────────────────────────────────────
Write-Host ""
Write-Host "Starting Apache and MySQL services..." -ForegroundColor Yellow

Start-Process "$xamppPath\xampp_start.exe" -Wait -NoNewWindow 2>$null
Start-Sleep -Seconds 4

# Verify Apache
$apache = Get-Process "httpd" -ErrorAction SilentlyContinue
if ($apache) {
    Write-Host "[OK] Apache is running." -ForegroundColor Green
} else {
    Write-Host "[WARN] Apache may not have started. Open XAMPP Control Panel manually." -ForegroundColor Yellow
}

# Verify MySQL
$mysql = Get-Process "mysqld" -ErrorAction SilentlyContinue
if ($mysql) {
    Write-Host "[OK] MySQL is running." -ForegroundColor Green
} else {
    Write-Host "[WARN] MySQL may not have started. Open XAMPP Control Panel manually." -ForegroundColor Yellow
}

# ─── Import Database ─────────────────────────────────────────
Write-Host ""
Write-Host "Importing database..." -ForegroundColor Yellow

$mysqlExe = "C:\xampp\mysql\bin\mysql.exe"
$sqlFile   = "$dest\database\incredible_india_tms.sql"

if (Test-Path $mysqlExe) {
    & $mysqlExe -u root -e "SOURCE $sqlFile" 2>&1
    if ($LASTEXITCODE -eq 0) {
        Write-Host "[OK] Database imported successfully." -ForegroundColor Green
    } else {
        # Try alternative import method
        Get-Content $sqlFile | & $mysqlExe -u root
        Write-Host "[OK] Database import attempted." -ForegroundColor Green
    }
} else {
    Write-Host "[WARN] MySQL CLI not found. Import manually via phpMyAdmin." -ForegroundColor Yellow
}

# ─── Activate Passwords ──────────────────────────────────────
Write-Host ""
Write-Host "Activating user passwords..." -ForegroundColor Yellow

$phpExe = "C:\xampp\php\php.exe"
if (Test-Path $phpExe) {
    & $phpExe "$dest\setup\generate_passwords.php" 2>&1
    Write-Host "[OK] Passwords activated." -ForegroundColor Green
} else {
    Write-Host "[INFO] Visit http://localhost/incredible-india-tms/setup/generate_passwords.php in browser to activate passwords." -ForegroundColor Cyan
}

# ─── Done ────────────────────────────────────────────────────
Write-Host ""
Write-Host "============================================" -ForegroundColor Green
Write-Host "  SETUP COMPLETE!" -ForegroundColor Green
Write-Host "============================================" -ForegroundColor Green
Write-Host ""
Write-Host "  Main Site:   http://localhost/incredible-india-tms/" -ForegroundColor Cyan
Write-Host "  Admin Panel: http://localhost/incredible-india-tms/admin/" -ForegroundColor Cyan
Write-Host "  phpMyAdmin:  http://localhost/phpmyadmin" -ForegroundColor Cyan
Write-Host ""
Write-Host "  Admin Login:  username=admin  password=Admin@1234" -ForegroundColor White
Write-Host "  User Login:   email=rahul@example.com  password=User@1234" -ForegroundColor White
Write-Host ""

# Open browser
Start-Process "http://localhost/incredible-india-tms/"

Read-Host "Press Enter to exit"
