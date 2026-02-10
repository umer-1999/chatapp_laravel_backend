Write-Host "Setting up Docker environment..." -ForegroundColor Green

# Copy .env file
if (-Not (Test-Path .env)) {
    Copy-Item .env.docker .env
    Write-Host ".env file created" -ForegroundColor Yellow
}

# Build and start containers
Write-Host "Building and starting containers..." -ForegroundColor Green
docker-compose up --build -d

# Wait for containers to start
Write-Host "Waiting for containers to start..." -ForegroundColor Yellow
Start-Sleep -Seconds 5

# Run Laravel commands inside container
Write-Host "Running Laravel setup commands..." -ForegroundColor Green
docker exec chat_app php artisan key:generate
docker exec chat_app php artisan config:cache
docker exec chat_app php artisan route:cache

Write-Host "`nSetup complete!" -ForegroundColor Green
Write-Host "`nServices:" -ForegroundColor Cyan
Write-Host "- Laravel App: http://localhost:8000" -ForegroundColor White
Write-Host "- MongoDB: localhost:27017" -ForegroundColor White
Write-Host "- MailHog UI: http://localhost:8025" -ForegroundColor White
Write-Host "`nUseful Commands:" -ForegroundColor Cyan
Write-Host "- View logs: docker-compose logs -f" -ForegroundColor White
Write-Host "- Stop: docker-compose down" -ForegroundColor White
Write-Host "- Restart: docker-compose restart" -ForegroundColor White
