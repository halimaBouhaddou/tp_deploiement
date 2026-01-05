Write-Host "====================================`n" -ForegroundColor Cyan
Write-Host "Setup Demo Laravel Application`n" -ForegroundColor Cyan
Write-Host "====================================`n" -ForegroundColor Cyan

Write-Host "[1/5] Clearing caches..." -ForegroundColor Yellow
php artisan config:clear
php artisan cache:clear
php artisan route:clear
php artisan view:clear

Write-Host "`n[2/5] Running migrations and seeding..." -ForegroundColor Yellow
php artisan migrate:fresh --seed

Write-Host "`n[3/5] Installation complete!" -ForegroundColor Green

Write-Host "`n====================================" -ForegroundColor Cyan
Write-Host "Credentials for login:" -ForegroundColor Cyan
Write-Host "Email: admin@test.com" -ForegroundColor Green
Write-Host "Password: password" -ForegroundColor Green
Write-Host "====================================`n" -ForegroundColor Cyan

Write-Host "Starting Laravel server..." -ForegroundColor Yellow
php artisan serve
