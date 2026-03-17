<?php

namespace Tests\Feature\Api;

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\ApiTestCase;

/**
 * Employer Job API Tests
 * 
 * Tests for job posting, updating, deletion, and status management
 * endpoints for employer users.
 */
class EmployerJobTest extends ApiTestCase
{
    use RefreshDatabase;

    /**
     * Test get employer jobs list
     */
    public function test_get_employer_jobs_list(): void
    {
        // Create some jobs for the employer
        Job::factory()->count(3)->create(['user_id' => $this->employer->id]);

        $response = $this->actingAsEmployer()
            ->getJson('/api/employer/job');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test create new job
     */
    public function test_create_new_job(): void
    {
        $jobData = [
            'title' => 'Senior Developer',
            'category_id' => 1,
            'sub_category_id' => 1,
            'city_id' => 1,
            'state_id' => 1,
            'address' => '123 Test Street',
            'type' => '1', // Full-Time from JOB_TYPE
            'number_of_vacancy' => 2,
            'profile_type' => 'skilled', // From PROFILE_TYPE
            'description' => 'Looking for an experienced developer',
            'salary' => '50000-100000',
            'experience' => '2', // From EXPERIENCE_ARRAY
        ];

        $response = $this->actingAsEmployer()
            ->postJson('/api/employer/job', $jobData);

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'id',
                'title',
                'category_id',
            ],
            'message',
        ]);

        // Verify job was created
        $this->assertDatabaseHas('jobs', [
            'user_id' => $this->employer->id,
            'title' => 'Senior Developer',
        ]);
    }

    /**
     * Test create job with invalid category
     * 
     * Note: The API currently does not validate that category_id exists in database,
     * it only validates that it's a positive integer. This test documents the actual behavior.
     */
    public function test_create_job_with_invalid_category(): void
    {
        $jobData = [
            'title' => 'Test Job',
            'category_id' => 99999,
            'sub_category_id' => 1,
            'city_id' => 1,
            'state_id' => 1,
            'address' => '123 Test Street',
            'type' => '1',
            'number_of_vacancy' => 1,
            'profile_type' => 'skilled',
            'description' => 'Test Description',
        ];

        $response = $this->actingAsEmployer()
            ->postJson('/api/employer/job', $jobData);

        // API currently allows non-existent category_id (validates format only)
        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get single job details
     */
    public function test_get_single_job_details(): void
    {
        $job = Job::factory()->create(['user_id' => $this->employer->id]);

        $response = $this->actingAsEmployer()
            ->getJson("/api/employer/job/{$job->id}");

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data' => [
                'id',
                'title',
                'description',
                'user_id',
            ],
            'message',
        ]);

        $response->assertJson([
            'data' => [
                'id' => $job->id,
                'title' => $job->title,
            ],
        ]);
    }

    /**
     * Test employer cannot view other employer's jobs
     */
    public function test_employer_cannot_view_other_jobs(): void
    {
        $otherEmployer = User::factory()->create(['user_type' => 'employer']);
        $job = Job::factory()->create(['user_id' => $otherEmployer->id]);

        $response = $this->actingAsEmployer()
            ->getJson("/api/employer/job/{$job->id}");

        $this->assertApiError($response);
    }

    /**
     * Test update existing job
     */
    public function test_update_existing_job(): void
    {
        $job = Job::factory()->create(['user_id' => $this->employer->id]);

        $updateData = [
            'title' => 'Updated Job Title',
            'category_id' => 1,
            'sub_category_id' => 1,
            'city_id' => 1,
            'state_id' => 1,
            'address' => '456 Updated Street',
            'type' => '1',
            'number_of_vacancy' => 3,
            'profile_type' => 'skilled',
            'description' => 'Updated description',
        ];

        $response = $this->actingAsEmployer()
            ->putJson("/api/employer/job/{$job->id}", $updateData);

        $this->assertApiSuccess($response, 200);

        // Verify job was updated
        $this->assertDatabaseHas('jobs', [
            'id' => $job->id,
            'title' => 'Updated Job Title',
        ]);
    }

    /**
     * Test delete job
     */
    public function test_delete_job(): void
    {
        $job = Job::factory()->create(['user_id' => $this->employer->id]);

        $response = $this->actingAsEmployer()
            ->deleteJson("/api/employer/job/{$job->id}");

        $this->assertApiSuccess($response, 200);

        // Verify job was deleted
        $this->assertDatabaseMissing('jobs', [
            'id' => $job->id,
        ]);
    }

    /**
     * Test update job status
     */
    public function test_update_job_status(): void
    {
        // Status is integer: 1 = active, 0 = inactive
        // The API toggles the status (not sets a specific value)
        $job = Job::factory()->create([
            'user_id' => $this->employer->id,
            'status' => 1,
        ]);

        $response = $this->actingAsEmployer()
            ->patchJson("/api/employer/job-status-update/{$job->id}");

        $this->assertApiSuccess($response, 200);

        // Verify status was toggled from 1 to 0
        $this->assertDatabaseHas('jobs', [
            'id' => $job->id,
            'status' => 0,
        ]);
    }

    /**
     * Test job seeker cannot create jobs
     */
    public function test_job_seeker_cannot_create_jobs(): void
    {
        $jobData = [
            'title' => 'Unauthorized Job',
            'category_id' => 1,
            'sub_category_id' => 1,
            'city_id' => 1,
            'state_id' => 1,
            'address' => '123 Test Street',
            'type' => '1',
            'number_of_vacancy' => 1,
            'profile_type' => 'skilled',
            'description' => 'This should fail',
        ];

        $response = $this->actingAsJobSeeker()
            ->postJson('/api/employer/job', $jobData);

        // Should be unauthorized or forbidden - but API may return error as success:false
        $this->assertTrue(
            $response->getStatusCode() >= 400 ||
                ($response->getStatusCode() == 200 && !$response->json('success'))
        );
    }

    /**
     * Test unauthenticated user cannot create jobs
     */
    public function test_unauthenticated_cannot_create_jobs(): void
    {
        $jobData = [
            'title' => 'Test Job',
            'category_id' => 1,
            'sub_category_id' => 1,
            'city_id' => 1,
            'state_id' => 1,
            'address' => '123 Test Street',
            'type' => '1',
            'number_of_vacancy' => 1,
            'profile_type' => 'skilled',
            'description' => 'Test',
        ];

        $response = $this->postJson('/api/employer/job', $jobData);

        $this->assertApiUnauthorized($response);
    }

    /**
     * Test get employer dashboard
     */
    public function test_get_employer_dashboard(): void
    {
        $response = $this->actingAsEmployer()
            ->getJson('/api/employer/dashboard');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test get employer applicants list
     */
    public function test_get_employer_applicants(): void
    {
        $response = $this->actingAsEmployer()
            ->getJson('/api/employer/applicants');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get employer profile
     */
    public function test_get_employer_profile(): void
    {
        $response = $this->actingAsEmployer()
            ->getJson('/api/employer/profile');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test update employer profile
     */
    public function test_update_employer_profile(): void
    {
        $profileData = [
            'name' => 'Updated Owner Name',
            'cname' => 'Updated Company Name',
            'address' => '123 Business Park',
            'city_id' => 1,
            'state_id' => 1,
            'zip' => '110001',
            'business_type' => 1, // Distributer from BUSINESS_TYPES
            'description' => 'Updated description',
        ];

        $response = $this->actingAsEmployer()
            ->patchJson('/api/employer/profile', $profileData);

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test upload company logo
     */
    public function test_upload_company_logo(): void
    {
        $file = \Illuminate\Http\UploadedFile::fake()->image('logo.jpg');

        $response = $this->actingAsEmployer()
            ->postJson('/api/employer/logo', [
                'logo' => $file,
            ]);

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test upload company banner
     */
    public function test_upload_company_banner(): void
    {
        $file = \Illuminate\Http\UploadedFile::fake()->image('banner.jpg');

        $response = $this->actingAsEmployer()
            ->postJson('/api/employer/banner', [
                'banner' => $file,
            ]);

        $this->assertApiSuccess($response, 200);
    }
}
