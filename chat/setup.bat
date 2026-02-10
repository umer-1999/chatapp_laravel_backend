@echo off

echo Setting up Docker environment...

REM Copy .env file
if not exist .env (
    copy .env.docker .env
    echo .env file created
)

REM Build and start containers
docker-compose up --build -d

echo Waiting for containers to start...
timeout /t 5 /nobreak

REM Run Laravel commands inside container
docker exec chat_app php artisan key:generate
docker exec chat_app php artisan config:cache
docker exec chat_app php artisan route:cache

echo Setup complete!
echo.
echo Services:
echo - Laravel App: http://localhost:8000
echo - MongoDB: localhost:27017
echo - MailHog UI: http://localhost:8025
echo.
echo To view logs: docker-compose logs -f
echo To stop: docker-compose down
