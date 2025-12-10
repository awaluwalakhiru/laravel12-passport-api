# Laravel 12 Passport RESTful API

<p align="center">
  <strong>A secure, token-based RESTful API backend built with Laravel 12 and Laravel Passport.</strong>
</p>

---

## 📋 Project Overview

This project is a **RESTful API backend** built with **Laravel 12** featuring:

- **OAuth 2.0 Authentication** using [Laravel Passport](https://laravel.com/docs/passport)
- **User Registration & Login** with secure token-based authentication
- **RESTful Post Management** (CRUD operations) for authenticated users
- **Repository Pattern** for clean data access
- **Unit & Feature Testing** with PHPUnit and Passport test helpers
- **Database Migrations** for schema management

---

## 🎯 Key Features

### Authentication Endpoints
- `POST /api/register` - Register a new user
- `POST /api/login` - Login and receive an OAuth 2.0 access token
- `GET /api/user` - Retrieve authenticated user details (requires token)
- `POST /api/logout` - Revoke the current access token

### Post Management Endpoints (Protected)
- `GET /api/posts` - List all posts for the authenticated user (paginated)
- `POST /api/posts` - Create a new post
- `GET /api/posts/{id}` - Retrieve a specific post
- `PUT /api/posts/{id}` - Update a post
- `DELETE /api/posts/{id}` - Delete a post

All post endpoints require Bearer token authentication via Passport.

---

## 🛠️ Technology Stack

| Component | Technology |
|-----------|-----------|
| Framework | **Laravel 12** |
| PHP Version | **>= 8.3.0** |
| Authentication | **Laravel Passport** (OAuth 2.0) |
| Database | **SQLite** (development), configurable |
| Testing | **PHPUnit**, **Laravel Testing Utilities** |
| API Style | **RESTful** with JSON responses |

---

## 📦 Installation & Setup

### Prerequisites
- PHP >= 8.3.0
- Composer
- SQLite or MySQL (configurable via `.env`)

### Steps

1. **Clone or download the project**
   ```bash
   cd laravel12-passport-api
   ```

2. **Install dependencies**
   ```bash
   composer install
   ```

3. **Create environment file**
   ```bash
   cp .env.example .env
   ```

4. **Generate app key**
   ```bash
   php artisan key:generate
   ```

5. **Run migrations**
   ```bash
   php artisan migrate
   ```

6. **Install Passport (if needed)**
   ```bash
   php artisan passport:install
   ```
   This creates OAuth clients and encryption keys for token generation.

7. **Start the server**
   ```bash
   php artisan serve
   ```
   API will be available at `http://localhost:8000/api`

---

## 🔐 Authentication Flow

### Register a User
```bash
POST /api/register
Content-Type: application/json

{
  "name": "John Doe",
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (201 Created):**
```json
{
  "message": "User registered successfully"
}
```

### Login & Get Token
```bash
POST /api/login
Content-Type: application/json

{
  "email": "john@example.com",
  "password": "password123"
}
```

**Response (200 OK):**
```json
{
  "token": "eyJ0eXAiOiJKV1QiLCJhbGc..."
}
```

### Use Token in Requests
All protected endpoints require the token in the `Authorization` header:
```bash
GET /api/user
Authorization: Bearer eyJ0eXAiOiJKV1QiLCJhbGc...
```

---

## 📝 Project Structure

```
laravel12-passport-api/
├── app/
│   ├── Http/
│   │   ├── Controllers/
│   │   │   ├── API/AuthenticationController.php
│   │   │   └── PostController.php
│   │   ├── Requests/
│   │   │   ├── RegisterRequest.php
│   │   │   ├── LoginRequest.php
│   │   │   ├── PostStoreRequest.php
│   │   │   └── PostUpdateRequest.php
│   │   └── Resources/
│   │       └── PostResource.php
│   ├── Models/
│   │   ├── User.php
│   │   └── Post.php
│   ├── Repository/
│   │   ├── AuthRepository.php
│   │   └── PostRepository.php
│   └── Interfaces/
│       ├── AuthInterface.php
│       └── PostInterface.php
├── routes/
│   └── api.php
├── database/
│   ├── migrations/
│   ├── factories/
│   │   ├── UserFactory.php
│   │   └── PostFactory.php
│   └── seeders/
├── tests/
│   ├── Feature/
│   │   ├── AuthTest.php
│   │   └── PostTest.php
│   └── TestCase.php
├── config/
│   ├── app.php
│   ├── auth.php
│   ├── passport.php
│   └── database.php
└── phpunit.xml
```

### Key Components

**Controllers:** Handle HTTP requests and delegate to repositories.

**Repositories:** Implement business logic and data access via interfaces.

**Models:** Define User/Post entities with relationships and factory definitions.

**Requests:** Validate incoming data with form request classes.

**Tests:** Feature and Unit tests with Passport authentication helpers.

---

## 🧪 Testing

### Run All Tests
```bash
php artisan test --verbose
```

Or using PHPUnit directly:
```bash
vendor/bin/phpunit --verbose
```

### Test Coverage
The test suite includes:
- **Auth Tests** (`tests/Feature/AuthTest.php`)
  - User registration validation
  - Login with valid/invalid credentials
  - User detail retrieval
  - Token-based access control

- **Post Tests** (`tests/Feature/PostTest.php`)
  - CRUD operations for authenticated users
  - Pagination on index endpoint
  - Authorization checks (unauthenticated access blocked)

### Configuration
Tests use an **in-memory SQLite database** to avoid setup complexity. This is configured in `phpunit.xml`:
```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

For detailed testing instructions, see [TESTING.md](TESTING.md).

---

## 🗄️ Database Schema

### Users Table
```sql
CREATE TABLE users (
  id BIGINT PRIMARY KEY,
  name VARCHAR(255),
  email VARCHAR(255) UNIQUE,
  password VARCHAR(255),
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### Posts Table
```sql
CREATE TABLE posts (
  id BIGINT PRIMARY KEY,
  user_id BIGINT FOREIGN KEY,
  title VARCHAR(255),
  body TEXT,
  created_at TIMESTAMP,
  updated_at TIMESTAMP
);
```

### OAuth Tables (Passport)
- `oauth_clients` - OAuth 2.0 clients
- `oauth_personal_access_clients` - Personal access client mapping
- `oauth_access_tokens` - Active access tokens
- `oauth_refresh_tokens` - Refresh tokens
- `oauth_auth_codes` - Authorization codes
- `oauth_device_codes` - Device flow codes

---

## 🔧 Configuration

### Environment Variables
Key `.env` settings:

```env
APP_NAME="Laravel12 Passport API"
APP_ENV=local
APP_DEBUG=true
APP_KEY=base64:...

DB_CONNECTION=sqlite
DB_DATABASE=database/database.sqlite

MAIL_MAILER=array
QUEUE_CONNECTION=sync
```

### Passport Configuration
- `config/passport.php` - Token expiration, provider defaults, etc.
- `app/Providers/AppServiceProvider.php` - Register Passport routes and policies

---

## 📚 API Response Examples

### Success Response (200 OK)
```json
{
  "message": "Post created",
  "post": {
    "id": 1,
    "title": "My First Post",
    "body": "This is the content...",
    "user_id": 1,
    "created_at": "2025-12-10T10:00:00Z",
    "updated_at": "2025-12-10T10:00:00Z"
  }
}
```

### Error Response (401 Unauthorized)
```json
{
  "message": "Unauthenticated"
}
```

### Validation Error Response (422 Unprocessable Entity)
```json
{
  "message": "The given data was invalid.",
  "errors": {
    "email": ["The email field is required."],
    "password": ["The password must be at least 6 characters."]
  }
}
```

---

## 🐛 Troubleshooting

### Passport Client Not Found
If you see: `Personal access client not found for 'users' user provider`

**Solution:** Run migrations and install Passport:
```bash
php artisan migrate
php artisan passport:install
```

### PHP Version Mismatch
If using Laragon and tests fail with PHP 7.4:
- Open Laragon → PHP menu → select PHP 8.3+
- Restart Laragon
- Re-run tests

### CORS Issues (Frontend)
If consuming this API from a frontend, enable CORS in `config/cors.php` or use middleware:
```php
'allowed_origins' => ['http://localhost:3000'],
'allowed_methods' => ['*'],
'allowed_headers' => ['*'],
```

---

## 📖 Learning Resources

- [Laravel 12 Documentation](https://laravel.com/docs/12.x)
- [Laravel Passport Docs](https://laravel.com/docs/12.x/passport)
- [OAuth 2.0 Specification](https://oauth.net/2/)
- [RESTful API Best Practices](https://restfulapi.net/)

---

## 📄 License

This project is open-source software licensed under the [MIT license](LICENSE).

---

## 💡 Contributing

Contributions are welcome! Please fork the repository and submit a pull request with improvements, bug fixes, or additional features.

---

**Built with ❤️ using Laravel 12 & Passport**

In order to ensure that the Laravel community is welcoming to all, please review and abide by the [Code of Conduct](https://laravel.com/docs/contributions#code-of-conduct).

## Security Vulnerabilities

If you discover a security vulnerability within Laravel, please send an e-mail to Taylor Otwell via [taylor@laravel.com](mailto:taylor@laravel.com). All security vulnerabilities will be promptly addressed.

## License

The Laravel framework is open-sourced software licensed under the [MIT license](https://opensource.org/licenses/MIT).
