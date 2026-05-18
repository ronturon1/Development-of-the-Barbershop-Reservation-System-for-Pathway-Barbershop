# 🕐 Auto Scheduler Setup Guide

Your Laravel application has automatic tasks that need to run every minute:
- ✅ Auto-cancel bookings when customer is 10+ minutes late
- ✅ Send appointment reminder SMS 30 minutes before booking
- ✅ Clean up old data

## ⚠️ Important
The scheduler needs to be **running continuously** for these features to work automatically!

---

## 🚀 Quick Start (For Development)

**Simply double-click:** `start-scheduler.bat`

This will:
- Start the scheduler
- Run automatically every minute
- Show you what's happening in real-time

**Important:** Keep the window open while testing!

---

## 🏢 Production Setup (Permanent)

For a production server where you want the scheduler to run automatically even after reboot:

### Option 1: Run PowerShell Script (Easiest)

1. **Right-click PowerShell** → Run as Administrator
2. Navigate to your project folder:
   ```powershell
   cd "C:\Users\Ronrick\Downloads\VargasLaravel 1 (2) 2\VargasLaravel 1 (2)\VargasLaravel 1 (2)\VargasLaravel 1\VargasLaravel\IS1B"
   ```
3. Run the setup script:
   ```powershell
   .\setup-windows-scheduler.ps1
   ```

Done! The scheduler will now run automatically forever.

### Option 2: Manual Windows Task Scheduler Setup

1. Press `Win + R`, type `taskschd.msc`, press Enter
2. Click "Create Basic Task"
3. Name: `PathwayBarbershop_LaravelScheduler`
4. Trigger: Daily, starting today
5. Action: Start a program
   - Program: `php`
   - Arguments: `artisan schedule:run`
   - Start in: `C:\Users\Ronrick\Downloads\VargasLaravel 1 (2) 2\VargasLaravel 1 (2)\VargasLaravel 1 (2)\VargasLaravel 1\VargasLaravel\IS1B`
6. Check "Open Properties dialog"
7. In Triggers tab, click Edit → Advanced → Check "Repeat task every: 1 minute"
8. In Settings tab, uncheck "Stop the task if it runs longer than"
9. Click OK

---

## ✅ How to Test

1. Start the scheduler using one of the methods above
2. Create a test booking for 10 minutes ago
3. Wait 1 minute (the scheduler runs every minute)
4. Check if the booking is automatically cancelled

**Previously:** You had to manually run `php artisan bookings:check-late` twice
**Now:** The scheduler runs it automatically every minute!

---

## 📊 View Scheduler Activity

To see what tasks are scheduled to run:
```bash
php artisan schedule:list
```

To test all scheduled tasks immediately (without waiting):
```bash
php artisan schedule:run
```

To see detailed logs:
```bash
php artisan schedule:work
```

---

## 🛑 Stop the Scheduler

**Development (start-scheduler.bat):**
- Press `Ctrl + C` in the terminal window

**Production (Windows Task Scheduler):**
1. Open Task Scheduler (`Win + R` → `taskschd.msc`)
2. Find `PathwayBarbershop_LaravelScheduler`
3. Right-click → Disable or Delete

---

## 📝 Scheduled Tasks Summary

| Task | Frequency | Description |
|------|-----------|-------------|
| `bookings:check-late` | Every minute | Auto-cancel bookings 10+ mins late |
| `appointments:send-reminders` | Every minute | Send SMS 30 mins before appointment |
| `guests:cleanup` | Daily | Remove old guest accounts |

---

## 🐛 Troubleshooting

**Scheduler not running?**
- Make sure `start-scheduler.bat` window is open (for development)
- Check Windows Task Scheduler is enabled (for production)
- Verify PHP is in your system PATH

**Tasks not executing?**
```bash
# Test if schedule works
php artisan schedule:run

# Check for errors
php artisan schedule:list
```

**Still having issues?**
Check the log file: `storage/logs/laravel.log` for detailed error messages.

