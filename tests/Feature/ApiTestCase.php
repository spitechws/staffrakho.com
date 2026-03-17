<?php

namespace Tests\Feature;

use App\Models\Company;
use App\Models\Profile;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/**
 * Base API Test Class
 * 
 * Provides common functionality for all API tests including authentication,
 * helper methods, and common assertions.
 */
abstract class ApiTestCase extends TestCase
{
    use RefreshDatabase;

    /**
     * Authenticated job seeker user
     */
    protected ?User $jobSeeker = null;

    /**
     * Authenticated employer user
     */
    protected ?User $employer = null;

    /**
     * Company for employer user
     */
    protected ?Company $employerCompany = null;

    /**
     * Setup the test environment
     */
    public function setUp(): void
    {
        parent::setUp();

        // Create test users with unique emails
        $this->jobSeeker = User::factory()->create([
            'user_type' => 'seeker',
            'email' => 'jobseeker_' . uniqid() . '@test.com',
            'mobile' => '1234567890',
        ]);

        // Create profile for job seeker
        Profile::factory()->create(['user_id' => $this->jobSeeker->id]);

        $this->employer = User::factory()->create([
            'user_type' => 'employer',
            'email' => 'employer_' . uniqid() . '@test.com',
            'mobile' => '0987654321',
        ]);

        // Create company for employer
        $this->employerCompany = Company::factory()->create(['user_id' => $this->employer->id]);
    }

    /**
     * Get authenticated as job seeker
     */
    protected function actingAsJobSeeker()
    {
        return $this->actingAs($this->jobSeeker, 'sanctum');
    }

    /**
     * Get authenticated as employer
     */
    protected function actingAsEmployer()
    {
        return $this->actingAs($this->employer, 'sanctum');
    }

    /**
     * Create and authenticate as new job seeker
     */
    protected function createAndAuthenticateJobSeeker(array $data = []): User
    {
        $user = User::factory()->create(array_merge([
            'user_type' => 'seeker',
            'email_verified_at' => now(),
        ], $data));

        return $user;
    }

    /**
     * Create and authenticate as new employer
     */
    protected function createAndAuthenticateEmployer(array $data = []): User
    {
        $user = User::factory()->create(array_merge([
            'user_type' => 'employer',
            'email_verified_at' => now(),
        ], $data));

        return $user;
    }

    /**
     * Assert API success response
     */
    protected function assertApiSuccess($response, int $statusCode = 200)
    {
        $response->assertStatus($statusCode);
        $response->assertJsonStructure([
            'success',
            'message',
        ]);
        $response->assertJson([
            'success' => true,
        ]);
    }

    /**
     * Assert API error response (returns 200 with success: false)
     */
    protected function assertApiError($response, int $statusCode = 200)
    {
        $response->assertStatus($statusCode);
        $response->assertJsonStructure([
            'success',
            'message',
        ]);
        $response->assertJson([
            'success' => false,
        ]);
    }

    /**
     * Assert API validation error (Laravel's default 422 response)
     */
    protected function assertApiValidationError($response)
    {
        // Check if it's Laravel's validation (422) or API's own error (200 with success: false)
        $statusCode = $response->getStatusCode();
        if ($statusCode === 422) {
            $response->assertJsonStructure([
                'message',
                'errors',
            ]);
        } else {
            $response->assertStatus(200);
            $response->assertJson([
                'success' => false,
            ]);
        }
    }

    /**
     * Assert API unauthorized response
     */
    protected function assertApiUnauthorized($response)
    {
        $response->assertStatus(401);
        $response->assertJsonStructure([
            'message',
        ]);
    }

    /**
     * Assert API not found response
     */
    protected function assertApiNotFound($response)
    {
        $response->assertStatus(404);
    }

    /**
     * Get JSON API response
     */
    protected function getJsonResponse($response): array
    {
        return $response->json();
    }
}
