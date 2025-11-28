```markdown
# User Login Report System

A Laravel application for generating user login reports with statistics.

## Quick Start

### 1. Installation
```bash
composer install
cp .env.example .env
php artisan key:generate
```

### 2. Database Setup
```bash
php artisan migrate
php artisan db:seed
```

### 3. Run Application
```bash
php artisan serve
```

Visit: `http://localhost:8000`

## API Usage

### Generate Report
```http
GET /api/v1/reports/user-logins?month=2024-01&per_page=10
```

**Parameters:**
- `month` (required): YYYY-MM format
- `per_page` (optional): Results per page (default: 15)

**Example:**
```bash
curl "http://localhost:8000/api/v1/reports/user-logins?month=2024-01"
```

## Troubleshooting

- **No data?** Run `php artisan db:seed`
- **Month format error?** Use YYYY-MM (e.g., 2024-01)
- **Slow performance?** Use smaller `per_page` values

## Project Structure

- `UserReportController` - API endpoints
- `UserReportRequest` - Request Validation
- `UserReportRepository` - Data logic
- `User` & `LoginLog` models - Database structure
```