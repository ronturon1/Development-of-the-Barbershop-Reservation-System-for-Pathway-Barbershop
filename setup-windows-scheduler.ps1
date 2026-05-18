# PATHWAY BARBERSHOP - Windows Task Scheduler Setup
# This script sets up the Laravel scheduler to run automatically on Windows

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "  PATHWAY BARBERSHOP" -ForegroundColor Green
Write-Host "  Windows Task Scheduler Setup" -ForegroundColor Green
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Get current directory
$currentDir = (Get-Location).Path
$phpPath = "php"
$artisanPath = Join-Path $currentDir "artisan"

Write-Host "Current Directory: $currentDir" -ForegroundColor Yellow
Write-Host "PHP Path: $phpPath" -ForegroundColor Yellow
Write-Host "Artisan Path: $artisanPath" -ForegroundColor Yellow
Write-Host ""

# Check if running as Administrator
$isAdmin = ([Security.Principal.WindowsPrincipal] [Security.Principal.WindowsIdentity]::GetCurrent()).IsInRole([Security.Principal.WindowsBuiltInRole]::Administrator)

if (-not $isAdmin) {
    Write-Host "ERROR: Please run this script as Administrator!" -ForegroundColor Red
    Write-Host "Right-click PowerShell and select 'Run as Administrator'" -ForegroundColor Yellow
    pause
    exit
}

Write-Host "Creating Windows Task Scheduler entry..." -ForegroundColor Green
Write-Host ""

# Task details
$taskName = "PathwayBarbershop_LaravelScheduler"
$taskDescription = "Runs Laravel scheduler every minute for Pathway Barbershop (auto-cancel late bookings, send reminders)"

# Create the action
$action = New-ScheduledTaskAction -Execute $phpPath -Argument "$artisanPath schedule:run" -WorkingDirectory $currentDir

# Create the trigger (every minute)
$trigger = New-ScheduledTaskTrigger -Once -At (Get-Date) -RepetitionInterval (New-TimeSpan -Minutes 1) -RepetitionDuration ([TimeSpan]::MaxValue)

# Create settings
$settings = New-ScheduledTaskSettingsSet -AllowStartIfOnBatteries -DontStopIfGoingOnBatteries -StartWhenAvailable -RunOnlyIfNetworkAvailable:$false

# Register the task
try {
    # Remove existing task if it exists
    Unregister-ScheduledTask -TaskName $taskName -Confirm:$false -ErrorAction SilentlyContinue
    
    # Register new task
    Register-ScheduledTask -TaskName $taskName -Action $action -Trigger $trigger -Settings $settings -Description $taskDescription
    
    Write-Host "SUCCESS! Task created successfully!" -ForegroundColor Green
    Write-Host ""
    Write-Host "The scheduler will now run automatically every minute." -ForegroundColor Cyan
    Write-Host "It will:" -ForegroundColor Cyan
    Write-Host "  ✓ Auto-cancel bookings 10+ minutes late" -ForegroundColor White
    Write-Host "  ✓ Send appointment reminders" -ForegroundColor White
    Write-Host "  ✓ Clean up old data" -ForegroundColor White
    Write-Host ""
    Write-Host "To verify, open Task Scheduler and look for: $taskName" -ForegroundColor Yellow
    Write-Host ""
    Write-Host "To remove this task later, run:" -ForegroundColor Yellow
    Write-Host "  Unregister-ScheduledTask -TaskName '$taskName'" -ForegroundColor Gray
    
} catch {
    Write-Host "ERROR: Failed to create scheduled task!" -ForegroundColor Red
    Write-Host $_.Exception.Message -ForegroundColor Red
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
pause

