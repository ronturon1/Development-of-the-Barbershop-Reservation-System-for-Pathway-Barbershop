@echo off
echo ========================================
echo   PATHWAY BARBERSHOP - Auto Scheduler
echo ========================================
echo.
echo Starting Laravel Task Scheduler...
echo This will automatically:
echo  - Cancel bookings 10+ mins late
echo  - Send appointment reminders
echo.
echo IMPORTANT: Keep this window open!
echo Press Ctrl+C to stop the scheduler.
echo.
echo ========================================
echo.

php artisan schedule:work

pause

