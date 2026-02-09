# Chat Application Backend - Setup Guide

## Prerequisites
1. Install MongoDB PHP extension: `composer require mongodb/laravel-mongodb`
2. Ensure MongoDB is running locally or have a MongoDB Atlas connection string

## Environment Configuration

### 1. MongoDB Configuration
Add to your `.env` file:

```env
DB_CONNECTION=mongodb
DB_HOST=127.0.0.1
DB_PORT=27017
DB_DATABASE=chat_app
DB_USERNAME=
DB_PASSWORD=
```

### 2. Mailtrap Configuration
Add to your `.env` file:

```env
MAIL_MAILER=smtp
MAIL_HOST=sandbox.smtp.mailtrap.io
MAIL_PORT=2525
MAIL_USERNAME=your_mailtrap_username
MAIL_PASSWORD=your_mailtrap_password
MAIL_ENCRYPTION=tls
MAIL_FROM_ADDRESS=noreply@chatapp.com
MAIL_FROM_NAME="Chat Application"
```

### 3. Update config/database.php
Add MongoDB connection:

```php
'mongodb' => [
    'driver' => 'mongodb',
    'host' => env('DB_HOST', '127.0.0.1'),
    'port' => env('DB_PORT', 27017),
    'database' => env('DB_DATABASE', 'chat_app'),
    'username' => env('DB_USERNAME', ''),
    'password' => env('DB_PASSWORD', ''),
    'options' => [
        'database' => env('DB_AUTHENTICATION_DATABASE', 'admin'),
    ],
],
```

## API Endpoints

### Public Endpoints
- POST `/api/register` - User registration
- POST `/api/login` - User login
- POST `/api/forgot-password` - Request password reset
- POST `/api/reset-password` - Reset password with token

### Protected Endpoints (Requires Bearer Token)
- POST `/api/logout` - User logout

## Request Examples

### Register
```json
POST /api/register
{
    "name": "John Doe",
    "email": "john@example.com",
    "password": "password123",
    "password_confirmation": "password123"
}
```

### Login
```json
POST /api/login
{
    "email": "john@example.com",
    "password": "password123"
}
```

### Forgot Password
```json
POST /api/forgot-password
{
    "email": "john@example.com"
}
```

### Reset Password
```json
POST /api/reset-password
{
    "email": "john@example.com",
    "reset_token": "token_from_email",
    "password": "newpassword123",
    "password_confirmation": "newpassword123"
}
```

### Logout
```json
POST /api/logout
Headers: Authorization: Bearer {your_token}
```

## Testing
Use Postman or any API client to test the endpoints.
Check Mailtrap inbox for emails.

## Notes
- Tokens expire after 7 days
- Reset tokens expire after 1 hour
- All passwords are hashed using bcrypt
- Custom token authentication is used (not Sanctum/Passport)
