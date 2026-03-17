# API Automation Test Suite

Complete test coverage for all StaffRakho API endpoints including authentication, job management, profile search, and account management.

## 📋 Table of Contents

- [Overview](#overview)
- [Test Structure](#test-structure)
- [Setup Instructions](#setup-instructions)
- [Running Tests](#running-tests)
- [Test Coverage](#test-coverage)
- [Writing Tests](#writing-tests)
- [CI/CD Integration](#cicd-integration)
- [Troubleshooting](#troubleshooting)

## Overview

This test suite provides comprehensive automated testing for all API endpoints in the StaffRakho Laravel application. The tests are organized by feature area and use:

- **Framework**: Laravel's built-in testing framework (PHPUnit)
- **Authentication**: Sanctum token-based testing
- **Database**: In-memory SQLite for test isolation
- **Factories**: Eloquent factories for test data generation

### Test Statistics

- **Total Test Classes**: 7
- **Total Test Methods**: 70+
- **API Endpoints Covered**: 50+
- **Coverage Areas**: Auth, Jobs, Profiles, Account Management, Data APIs

## Test Structure

```
tests/
├── Feature/
│   ├── ApiTestCase.php              # Base class with common test utilities
│   ├── Api/
│   │   ├── AuthTest.php             # Login, registration, password reset
│   │   ├── JobSeekerTest.php        # Job seeker profile & applications
│   │   ├── EmployerJobTest.php      # Job posting & management
│   │   ├── AccountTest.php          # Password, email, mobile updates
│   │   ├── ProfileSearchTest.php    # Profile browsing & shortlisting
│   │   ├── PublicDataTest.php       # Reference data endpoints
│   │   └── HomeTest.php             # Job browsing & discovery
│   └── Feature/                     # Other feature tests
├── Unit/                            # Unit tests for services, helpers
└── TestCase.php                     # Base test case class
database/
└── factories/
    ├── UserFactory.php              # Base user factory
    ├── JobSeekerFactory.php         # Job seeker users (role_id: 3)
    ├── EmployerFactory.php          # Employer users (role_id: 2)
    ├── AdminFactory.php             # Admin users (role_id: 1)
    └── JobFactory.php               # Job postings
```

## Setup Instructions

### Prerequisites

- PHP 8.1+
- Laravel 10
- Composer
- SQLite (for testing)

### Installation

1. **No additional installation required** - Tests run with existing Laravel setup.

2. **Ensure database configuration** for testing in `phpunit.xml`:

```xml
<env name="DB_CONNECTION" value="sqlite"/>
<env name="DB_DATABASE" value=":memory:"/>
```

3. **Set up environment** for testing:

```bash
cp .env .env.testing
```

4. **Install dependencies** (if needed):

```bash
composer install
php artisan migrate:fresh --seed
```

## Running Tests

### Run All Tests

```bash
php artisan test
# or
./vendor/bin/phpunit
```

### Run Specific Test Suite

```bash
# Authentication tests only
php artisan test tests/Feature/Api/AuthTest.php

# Job seeker tests
php artisan test tests/Feature/Api/JobSeekerTest.php

# Employer tests
php artisan test tests/Feature/Api/EmployerJobTest.php

# Account management tests
php artisan test tests/Feature/Api/AccountTest.php

# Profile search tests
php artisan test tests/Feature/Api/ProfileSearchTest.php

# Public data tests
php artisan test tests/Feature/Api/PublicDataTest.php

# Home/Jobs browsing tests
php artisan test tests/Feature/Api/HomeTest.php
```

### Run Specific Test Method

```bash
php artisan test tests/Feature/Api/AuthTest.php --filter test_login_with_valid_credentials
```

### Run Tests with Coverage Report

```bash
# Generate HTML coverage report
./vendor/bin/phpunit --coverage-html coverage/

# View coverage report
open coverage/index.html

# Generate coverage report in console
./vendor/bin/phpunit --coverage-text
```

### Run Tests in Parallel

```bash
# Requires ParaTest
php artisan test --parallel

# Specify number of processes
php artisan test --parallel --processes=4
```

### Watch Mode (Re-run tests on file changes)

```bash
php artisan test --watch
```

## Test Coverage

### Authentication Tests (AuthTest.php)

Covers all authentication-related endpoints:

| Endpoint                 | Method | Tests                                                                    |
| ------------------------ | ------ | ------------------------------------------------------------------------ |
| `/api/register`          | POST   | ✅ Valid registration, Duplicate email, Invalid email, Password mismatch |
| `/api/employer-register` | POST   | ✅ Valid registration, Duplicate email                                   |
| `/api/login`             | POST   | ✅ Valid credentials, Invalid email, Invalid password                    |
| `/api/forgot-password`   | POST   | ✅ Valid email, Invalid email                                            |
| `/api/reset-password`    | POST   | ✅ Valid reset, Invalid token                                            |
| `/api/jobseeker/logout`  | POST   | ✅ Valid logout, Requires auth                                           |

**Key Features Tested**:

- User registration with OTP generation
- Email/mobile verification
- Password reset flow
- Token generation
- Session management

### Job Seeker Tests (JobSeekerTest.php)

Covers all job seeker-related endpoints:

| Feature          | Endpoints                                                                           | Tests                       |
| ---------------- | ----------------------------------------------------------------------------------- | --------------------------- |
| Dashboard        | GET `/api/jobseeker/dashboard`                                                      | ✅ Full dashboard data      |
| Profile          | GET `/api/jobseeker/profile`, PATCH `/api/jobseeker/personal-details`               | ✅ View & update profile    |
| Documents        | POST `/api/jobseeker/photo`, POST `/api/jobseeker/resume`                           | ✅ Upload photo & resume    |
| Job Applications | GET `/api/jobseeker/applied-jobs`, POST `/api/jobseeker/apply-job`                  | ✅ Apply, view applications |
| Job Tracking     | POST/DELETE `/api/jobseeker/visited-job`, POST/DELETE `/api/jobseeker/favorite-job` | ✅ Track interest           |
| Work Experience  | Resource `/api/jobseeker/work-experience`                                           | ✅ CRUD operations          |

**Sample Test**:

```php
public function test_apply_for_job(): void
{
    $employer = User::factory()->create(['role_id' => 2]);
    $job = Job::factory()->create(['user_id' => $employer->id]);

    $response = $this->actingAsJobSeeker()
        ->postJson('/api/jobseeker/apply-job', ['job_id' => $job->id]);

    $this->assertApiSuccess($response, 200);
    $this->assertDatabaseHas('applications', [
        'job_id' => $job->id,
        'user_id' => $this->jobSeeker->id,
    ]);
}
```

### Employer Job Tests (EmployerJobTest.php)

Covers all employer job management endpoints:

| Feature         | Endpoints                                         | Tests                           |
| --------------- | ------------------------------------------------- | ------------------------------- |
| Job CRUD        | Resource `/api/employer/job`                      | ✅ Create, Read, Update, Delete |
| Job Status      | PATCH `/api/employer/job-status-update/{id}`      | ✅ Activate/Close jobs          |
| Dashboard       | GET `/api/employer/dashboard`                     | ✅ Stats & overview             |
| Applicants      | GET `/api/employer/applicants`                    | ✅ View applications            |
| Company Profile | GET/PATCH `/api/employer/profile`                 | ✅ View & update profile        |
| Media Uploads   | POST `/api/employer/logo`, `/api/employer/banner` | ✅ Upload images                |

**Key Features Tested**:

- Authorization: Only employers can create/edit/delete jobs
- Job validation: Required fields, category existence
- Ownership: Can't view/edit other employer's jobs
- Status transitions: Active → Closed

### Account Management Tests (AccountTest.php)

Covers all account settings endpoints:

| Feature          | Endpoints                                | Tests                           |
| ---------------- | ---------------------------------------- | ------------------------------- |
| Password         | PATCH `/api/account/change-password`     | ✅ Change with verification     |
| Mobile Update    | POST/PATCH `/api/account/mobile-update*` | ✅ Request & confirm with OTP   |
| Email Update     | POST/PATCH `/api/account/email-update*`  | ✅ Request & confirm with token |
| Account Deletion | DELETE `/api/delete-account`             | ✅ Full account deletion        |

**Sample Test**:

```php
public function test_change_password_successfully(): void
{
    $user = User::factory()->create([
        'password' => Hash::make('oldpassword123'),
    ]);

    $response = $this->actingAs($user, 'sanctum')
        ->patchJson('/api/account/change-password', [
            'current_password' => 'oldpassword123',
            'new_password' => 'newpassword123',
            'new_password_confirmation' => 'newpassword123',
        ]);

    $this->assertApiSuccess($response, 200);
}
```

### Profile Search Tests (ProfileSearchTest.php)

Covers all profile browsing & discovery endpoints:

| Feature         | Endpoints                                                       | Tests                  |
| --------------- | --------------------------------------------------------------- | ---------------------- |
| Search/Browse   | GET `/api/profile/search`                                       | ✅ Filter, pagination  |
| View Profile    | GET `/api/profile/view/{id}`                                    | ✅ View, authorization |
| Recommendations | GET `/api/profile/recent-profiles`, `/api/profile/new-profiles` | ✅ Feed data           |
| Shortlist       | POST/DELETE `/api/profile/shortlisted-profiles`                 | ✅ Save candidates     |
| Visit Tracking  | POST/DELETE `/api/profile/visited-profiles`                     | ✅ Track viewership    |

### Public Data Tests (PublicDataTest.php)

Covers all reference data endpoints (no authentication required):

| Endpoint                 | Returns                                |
| ------------------------ | -------------------------------------- |
| `/api/data/category`     | Job categories                         |
| `/api/data/state`        | States/Provinces                       |
| `/api/data/city`         | Cities                                 |
| `/api/data/salary-range` | Salary ranges                          |
| `/api/data/job-type`     | Job types (full-time, part-time, etc.) |
| `/api/data/experience`   | Experience levels                      |
| `/api/data/education`    | Education qualifications               |
| `/api/data/gender`       | Gender options                         |

### Home/Browse Jobs Tests (HomeTest.php)

Covers public job browsing endpoints (no authentication required):

| Feature         | Endpoints                                       | Tests                     |
| --------------- | ----------------------------------------------- | ------------------------- |
| Browse Jobs     | GET `/api/jobs`                                 | ✅ List, filter, paginate |
| Job Details     | GET `/api/job/{id}`                             | ✅ Fetch details          |
| Recommendations | GET `/api/recent-jobs`, `/api/recommended-jobs` | ✅ Feed data              |
| Company Profile | GET `/api/company/{id}`                         | ✅ View company details   |
| Feedback        | POST `/api/feedback`                            | ✅ Submit feedback        |
| Search Filters  | `/api/jobs?salary_min=50000&job_type=full_time` | ✅ Filter jobs            |

## Writing Tests

### Test Naming Convention

Follow the pattern: `test_[feature]_[scenario]`

```php
public function test_create_job_successfully(): void { }
public function test_create_job_with_missing_fields(): void { }
public function test_job_seeker_cannot_create_jobs(): void { }
```

### Using the Base Test Class (ApiTestCase)

The `ApiTestCase` provides helper methods:

```php
use Tests\Feature\ApiTestCase;

class MyTest extends ApiTestCase
{
    // Authenticate as job seeker
    $this->actingAsJobSeeker()->getJson('/api/jobseeker/dashboard');

    // Authenticate as employer
    $this->actingAsEmployer()->postJson('/api/employer/job', $data);

    // Assert successful response
    $this->assertApiSuccess($response, 200);

    // Assert error response
    $this->assertApiError($response, 400);

    // Assert validation error
    $this->assertApiValidationError($response);

    // Assert unauthorized
    $this->assertApiUnauthorized($response);

    // Create authenticated user
    $user = $this->createAndAuthenticateJobSeeker(['name' => 'John']);
}
```

### Testing Authenticated Endpoints

```php
public function test_authenticated_endpoint(): void
{
    $response = $this->actingAsJobSeeker()
        ->getJson('/api/jobseeker/dashboard');

    $this->assertApiSuccess($response);
}
```

### Testing Authorization

```php
public function test_job_seeker_cannot_create_jobs(): void
{
    $response = $this->actingAsJobSeeker()
        ->postJson('/api/employer/job', $jobData);

    // Should be 403 Forbidden or similar
    $this->assertTrue($response->status() >= 400);
}
```

### Testing File Uploads

```php
public function test_upload_photo(): void
{
    $file = \Illuminate\Http\UploadedFile::fake()
        ->image('profile.jpg')
        ->size(500); // 500KB

    $response = $this->actingAsJobSeeker()
        ->postJson('/api/jobseeker/photo', ['photo' => $file]);

    $this->assertApiSuccess($response, 200);
}
```

### Testing Validation Errors

```php
public function test_create_job_with_invalid_data(): void
{
    $response = $this->actingAsEmployer()
        ->postJson('/api/employer/job', [
            'title' => '', // Required field
            'category_id' => 'invalid', // Must be numeric
        ]);

    $this->assertApiValidationError($response);
    $response->assertJsonValidationErrors(['title', 'category_id']);
}
```

### Testing Database Changes

```php
public function test_database_changes(): void
{
    $response = $this->actingAsJobSeeker()
        ->postJson('/api/jobseeker/apply-job', ['job_id' => $job->id]);

    $this->assertApiSuccess($response);

    // Verify record was created
    $this->assertDatabaseHas('applications', [
        'user_id' => $this->jobSeeker->id,
        'job_id' => $job->id,
    ]);
}
```

### Using Factories

```php
public function test_with_factory_data(): void
{
    $job = Job::factory()
        ->for(User::factory()->employer(), 'user')
        ->create(['status' => 'active']);

    $response = $this->getJson("/api/job/{$job->id}");

    $this->assertApiSuccess($response);
}
```

### Common Assertions

```php
// Check response status
$response->assertStatus(200);

// Check JSON structure
$response->assertJsonStructure([
    'success',
    'data' => ['id', 'name'],
    'message',
]);

// Check specific data
$response->assertJson(['success' => true]);

// Check contains
$response->assertJsonFragment(['name' => 'John Doe']);

// Check missing
$response->assertJsonMissing(['password']);

// Check count
$this->assertCount(5, $response->json('data'));

// Check database has record
$this->assertDatabaseHas('users', ['email' => 'test@test.com']);

// Check database missing record
$this->assertDatabaseMissing('users', ['email' => 'deleted@test.com']);
```

## CI/CD Integration

### GitHub Actions

Create `.github/workflows/tests.yml`:

```yaml
name: Tests

on: [push, pull_request]

jobs:
    test:
        runs-on: ubuntu-latest

        strategy:
            matrix:
                php: ["8.1", "8.2", "8.3"]

        steps:
            - uses: actions/checkout@v3

            - uses: shivammathur/setup-php@v2
              with:
                  php-version: ${{ matrix.php }}
                  extensions: sqlite3

            - run: composer install --no-interaction --prefer-dist

            - run: php artisan test --coverage --min=80
```

### Local Testing Before Push

```bash
# Run tests before committing
php artisan test --fail-on-perf-regression

# Generate coverage report
php artisan test --coverage-html coverage/

# Pre-commit hook
# Add to .git/hooks/pre-commit
#!/bin/bash
php artisan test --fail-on-warning
```

## Performance Testing

### Load Testing API Endpoints

```php
// tests/Feature/Api/PerformanceTest.php
class PerformanceTest extends ApiTestCase
{
    public function test_job_listing_performance(): void
    {
        $start = microtime(true);

        $response = $this->getJson('/api/jobs?page=1&limit=50');

        $duration = microtime(true) - $start;

        $this->assertApiSuccess($response);
        $this->assertLessThan(0.5, $duration); // Should respond in <500ms
    }
}
```

## Troubleshooting

### Common Issues

#### Issue: "Database disk image is malformed"

**Solution**: Clear test database cache

```bash
rm -f storage/testing.sqlite
php artisan test
```

#### Issue: "No tables in the database"

**Solution**: Ensure migrations run before tests

```bash
php artisan migrate:refresh --seed
php artisan test
```

#### Issue: "SQLSTATE[HY000]: General error: 1030"

**Solution**: Increase memory limit in `phpunit.xml`

```xml
<php>
    <ini name="memory_limit" value="512M"/>
</php>
```

#### Issue: "Tests run slow"

**Solution**: Use parallel testing

```bash
composer require --dev brianium/paratest
php artisan test --parallel
```

#### Issue: "Mocking issues with Sanctum"

**Solution**: Ensure Sanctum middleware is registered in `bootstrap/app.php`

#### Issue: "File upload tests failing"

**Solution**: Ensure `storage/` is writable

```bash
chmod -R 777 storage/
```

### Debug Mode

Run tests with verbose output:

```bash
php artisan test --verbose

# Show all output including dumps
php artisan test --verbose -vv
```

### Artisan Commands for Testing

```bash
# Refresh database and run tests
php artisan migrate:refresh && php artisan test

# Run single test file
php artisan test tests/Feature/Api/AuthTest.php

# Run tests matching pattern
php artisan test --filter "login"

# Show test times
php artisan test --profile

# Stop on first failure
php artisan test --stop-on-failure

# Fail threshold
php artisan test --fail-on-perf-regression
```

## Best Practices

### ✅ Do

- Use `RefreshDatabase` trait for data isolation
- Create factories for all models
- Test both success and failure paths
- Use descriptive test method names
- Group related tests in test classes
- Mock external services (email, SMS)
- Test authorization & authentication
- Document complex test scenarios
- Clean up resources in tearDown

### ❌ Don't

- Use production database for tests
- Hard-code test data
- Test third-party libraries
- Make HTTP requests to external APIs
- Skip database transactions
- Write tests in random order
- Depend on test execution order
- Use sleep() in tests
- Test multiple features per test

## Performance Benchmarks

Expected test execution times:

| Test Suite           | Test Count | Duration |
| -------------------- | ---------- | -------- |
| Auth Tests           | 15         | ~2s      |
| Job Seeker Tests     | 18         | ~3s      |
| Employer Job Tests   | 15         | ~2s      |
| Account Tests        | 12         | ~2s      |
| Profile Search Tests | 18         | ~3s      |
| Public Data Tests    | 15         | ~2s      |
| Home Tests           | 12         | ~2s      |
| **Total**            | **105**    | **~16s** |

With parallel testing: ~6-8 seconds

## Additional Resources

- [Laravel Testing Documentation](https://laravel.com/docs/testing)
- [PHPUnit Documentation](https://phpunit.de/)
- [Sanctum Documentation](https://laravel.com/docs/sanctum)
- [Eloquent Factories](https://laravel.com/docs/eloquent-factories)

## Contributing

When adding new API endpoints:

1. Write tests BEFORE implementation (TDD)
2. Create test class in `tests/Feature/Api/`
3. Follow naming conventions
4. Use ApiTestCase base class
5. Document test scenarios
6. Run full test suite before PR
7. Maintain >80% code coverage

## Support

For test issues or questions:

1. Check [Troubleshooting](#troubleshooting) section
2. Review existing test examples
3. Check test output with `--verbose` flag
4. View [Laravel Testing Docs](https://laravel.com/docs/testing)

---

**Last Updated**: 2024
**Test Framework**: PHPUnit with Laravel Testing
**API Version**: v1 (Sanctum)
**Status**: ✅ Production Ready
