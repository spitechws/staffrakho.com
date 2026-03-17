# API Test Quick Reference Guide

Quick commands and examples for running and writing tests.

## 🚀 Quick Start

```bash
# Run ALL tests
php artisan test

# Run specific test file
php artisan test tests/Feature/Api/AuthTest.php

# Run tests matching a pattern
php artisan test --filter "login"

# Run with coverage report
php artisan test --coverage-html coverage/

# Show test output
php artisan test --verbose

# Stop on first failure
php artisan test --stop-on-failure
```

## 📊 Test Files Overview

| Test Class              | Tests    | Coverage                        |
| ----------------------- | -------- | ------------------------------- |
| `AuthTest.php`          | 15       | Login, Register, Password Reset |
| `JobSeekerTest.php`     | 18       | Profile, Applications, Jobs     |
| `EmployerJobTest.php`   | 15       | Job CRUD, Status, Dashboard     |
| `AccountTest.php`       | 12       | Password, Email, Mobile Updates |
| `ProfileSearchTest.php` | 18       | Search, Shortlist, Browse       |
| `PublicDataTest.php`    | 15       | Categories, Cities, Data        |
| `HomeTest.php`          | 12       | Jobs, Companies, Feedback       |
| `MessageTest.php`       | 10       | Chat, Channels, Messaging       |
| **TOTAL**               | **115+** | **Complete API Coverage**       |

## 🧪 Run Specific Test Suite

```bash
# Authentication - Login, Register, Reset Password
php artisan test tests/Feature/Api/AuthTest.php

# Job Management - Create, Update, Delete, Status
php artisan test tests/Feature/Api/EmployerJobTest.php

# Job Seeker - Profile, Applications, Dashboard
php artisan test tests/Feature/Api/JobSeekerTest.php

# Account Settings - Password, Email, Mobile
php artisan test tests/Feature/Api/AccountTest.php

# Profile Browsing - Search, Shortlist, View
php artisan test tests/Feature/Api/ProfileSearchTest.php

# Reference Data - Categories, Cities, States
php artisan test tests/Feature/Api/PublicDataTest.php

# Job Discovery - Browse, Filter, Recommendations
php artisan test tests/Feature/Api/HomeTest.php

# Messaging - Chat, Channels, Messages
php artisan test tests/Feature/Api/MessageTest.php
```

## 🎯 Run Specific Test Method

```bash
# Run single test method
php artisan test --filter test_login_with_valid_credentials

# Run tests with "job" in name
php artisan test --filter job

# Run tests with "auth" in name
php artisan test --filter auth

# Run tests in specific class
php artisan test tests/Feature/Api/AuthTest.php --filter login
```

## 💾 Database & Fixtures

All tests use:

- **Database**: In-memory SQLite (isolated, fast, clean)
- **Transactions**: Auto-rollback after each test
- **Factories**: Generate test data on-the-fly

No test data persists between tests.

## 👤 Authentication Usage

```php
// Setup in test class (automatic)
protected User $jobSeeker;    // Job Seeker user
protected User $employer;     // Employer user

// Authenticate as job seeker
$this->actingAsJobSeeker()->getJson('/api/jobseeker/dashboard');

// Authenticate as employer
$this->actingAsEmployer()->postJson('/api/employer/job', [
    'title' => 'Developer',
    'category_id' => 1,
]);

// Create custom authenticated user
$user = User::factory()->create(['role_id' => 3]);
$this->actingAs($user, 'sanctum')->getJson('/api/jobseeker/profile');
```

## ✅ Common Assertions

```php
// HTTP status
$response->assertStatus(200);
$response->assertStatus(201);

// Success response
$this->assertApiSuccess($response, 200);

// Error response
$this->assertApiError($response, 400);

// Validation error
$this->assertApiValidationError($response);

// Unauthorized
$this->assertApiUnauthorized($response);

// JSON structure
$response->assertJsonStructure(['success', 'data']);

// JSON content
$response->assertJson(['success' => true]);

// Database
$this->assertDatabaseHas('users', ['email' => 'test@test.com']);
$this->assertDatabaseMissing('users', ['deleted_at' => null]);
```

## 📝 Write New Test

```php
// tests/Feature/Api/NewFeatureTest.php
namespace Tests\Feature\Api;

use Tests\Feature\ApiTestCase;
use Illuminate\Foundation\Testing\RefreshDatabase;

class NewFeatureTest extends ApiTestCase
{
    use RefreshDatabase;

    public function test_new_feature(): void
    {
        // Arrange
        $data = ['name' => 'Test'];

        // Act
        $response = $this->actingAsJobSeeker()
            ->postJson('/api/new-endpoint', $data);

        // Assert
        $this->assertApiSuccess($response, 200);
    }
}
```

## 🔍 Debugging Tests

```bash
# Verbose output (see all test names)
php artisan test --verbose

# Very verbose (see dd() output)
php artisan test --verbose -vv

# Show slowest tests
php artisan test --profile

# Stop on first failure
php artisan test --stop-on-failure

# Run only failed tests
php artisan test --only-failures

# Re-run last failed
php artisan test --re-run-failed
```

## 📈 Coverage Reports

```bash
# Generate HTML coverage report
php artisan test --coverage-html coverage/

# View in browser (macOS)
open coverage/index.html

# View in browser (Linux)
xdg-open coverage/index.html

# Generate text coverage report
php artisan test --coverage-text

# Show coverage for specific file
php artisan test --coverage-text=app/Http/Controllers/AuthController.php
```

## ⚡ Performance

```bash
# Show test execution times
php artisan test --profile

# Run tests in parallel (faster)
php artisan test --parallel

# Parallel with 4 processes
php artisan test --parallel --processes=4

# Watch mode (re-run on file change)
php artisan test --watch
```

## 🔧 Troubleshooting

```bash
# Clear test database
rm -f storage/testing.sqlite

# Refresh database
php artisan migrate:refresh

# Seed database
php artisan db:seed

# Full reset and test
php artisan migrate:refresh --seed && php artisan test
```

## 📋 Test Method Checklist

When writing new tests:

- [ ] Class extends `ApiTestCase`
- [ ] Use `RefreshDatabase` trait
- [ ] Descriptive test method name (`test_*`)
- [ ] Arrange-Act-Assert pattern
- [ ] Use helper methods (`actingAsJobSeeker()`, etc.)
- [ ] Test both success and failure
- [ ] Verify database changes
- [ ] Handle authentication
- [ ] Check response structure
- [ ] Add comments for complex logic

## 🚀 CI/CD Integration

GitHub Actions configuration exists at:
`.github/workflows/tests.yml`

Tests run automatically on:

- Every push
- Every pull request

View results in GitHub Actions tab.

## 📚 Example Test Patterns

### Basic CRUD Test

```php
public function test_create_job(): void
{
    $response = $this->actingAsEmployer()
        ->postJson('/api/employer/job', [
            'title' => 'Developer',
            'category_id' => 1,
        ]);

    $this->assertApiSuccess($response, 200);
    $this->assertDatabaseHas('jobs', ['title' => 'Developer']);
}
```

### Authorization Test

```php
public function test_job_seeker_cannot_create_jobs(): void
{
    $response = $this->actingAsJobSeeker()
        ->postJson('/api/employer/job', ['title' => 'Job']);

    $this->assertTrue($response->status() >= 400);
}
```

### File Upload Test

```php
public function test_upload_photo(): void
{
    $file = \Illuminate\Http\UploadedFile::fake()->image('photo.jpg');

    $response = $this->actingAsJobSeeker()
        ->postJson('/api/jobseeker/photo', ['photo' => $file]);

    $this->assertApiSuccess($response);
}
```

### Validation Error Test

```php
public function test_missing_required_fields(): void
{
    $response = $this->actingAsJobSeeker()
        ->postJson('/api/jobseeker/apply-job', []);

    $this->assertApiValidationError($response);
}
```

## 🆘 Get Help

- Run `php artisan test --help` for all options
- Check [Laravel Testing Docs](https://laravel.com/docs/testing)
- Review existing tests for examples
- Check test README for detailed guide
- Use `--verbose -vv` for debug output

## ✨ Best Practices

✅ **DO:**

- Use factories for test data
- Test both success and failure
- Keep tests isolated
- Use descriptive names
- Group related tests
- Run tests before commit

❌ **DON'T:**

- Use production database
- Hard-code test data
- Test third-party libraries
- Make external API calls
- Skip database transactions
- Write tests that depend on order

---

**Status**: ✅ 115+ tests covering all API endpoints  
**Framework**: PHPUnit with Laravel Testing  
**Coverage**: >80% of codebase
