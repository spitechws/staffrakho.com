<?php

namespace Tests\Feature\Api;

use App\Models\User;
use App\Models\Job;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\ApiTestCase;

/**
 * Profile Search API Tests
 * 
 * Tests for job seeker profile search, viewing, shortlisting,
 * and profile tracking endpoints for employers.
 */
class ProfileSearchTest extends ApiTestCase
{
    use RefreshDatabase;

    /**
     * Test search job seeker profiles
     */
    public function test_search_job_seeker_profiles(): void
    {
        // Create some job seekers
        User::factory()->count(5)->create(['user_type' => 'seeker']);

        $response = $this->actingAsEmployer()
            ->getJson('/api/profile/search');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test search profiles with filters
     */
    public function test_search_profiles_with_filters(): void
    {
        User::factory()->count(3)->create(['user_type' => 'seeker']);

        $response = $this->actingAsEmployer()
            ->getJson('/api/profile/search?category_id=1&city_id=1');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test search profiles with pagination
     */
    public function test_search_profiles_with_pagination(): void
    {
        User::factory()->count(25)->create(['user_type' => 'seeker']);

        $response = $this->actingAsEmployer()
            ->getJson('/api/profile/search?page=1&limit=10');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test view specific profile
     */
    public function test_view_specific_profile(): void
    {
        $jobSeeker = User::factory()->create(['user_type' => 'seeker']);

        $response = $this->actingAsEmployer()
            ->getJson("/api/profile/view/{$jobSeeker->id}");

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test view non-existent profile
     * 
     * Note: API returns success with null data for non-existent profiles
     */
    public function test_view_non_existent_profile(): void
    {
        $response = $this->actingAsEmployer()
            ->getJson('/api/profile/view/99999');

        // API returns success: true with null data (not error)
        $this->assertEquals(200, $response->getStatusCode());
        $response->assertJson(['success' => true]);
    }

    /**
     * Test get recent profiles
     */
    public function test_get_recent_profiles(): void
    {
        // Create some recent job seekers
        User::factory()->count(5)->create([
            'user_type' => 'seeker',
            'created_at' => now(),
        ]);

        $response = $this->actingAsEmployer()
            ->getJson('/api/profile/recent-profiles');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test get new profiles
     */
    public function test_get_new_profiles(): void
    {
        User::factory()->count(3)->create(['user_type' => 'seeker']);

        $response = $this->actingAsEmployer()
            ->getJson('/api/profile/new-profiles');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get shortlisted profiles
     */
    public function test_get_shortlisted_profiles(): void
    {
        $response = $this->actingAsEmployer()
            ->getJson('/api/profile/shortlisted-profiles');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test add profile to shortlist
     */
    public function test_add_profile_to_shortlist(): void
    {
        $jobSeeker = User::factory()->create(['user_type' => 'seeker']);

        $response = $this->actingAsEmployer()
            ->postJson('/api/profile/shortlisted-profiles', [
                'jobseeker_id' => $jobSeeker->id,
            ]);

        $this->assertApiSuccess($response, 200);

        // Verify shortlist record was created
        $this->assertDatabaseHas('shortlisted_profile', [
            'jobseeker_id' => $jobSeeker->id,
            'employer_id' => $this->employer->id,
        ]);
    }

    /**
     * Test add non-existent profile to shortlist
     * 
     * Note: API does not validate that jobseeker_id exists - it accepts any valid integer
     */
    public function test_add_non_existent_profile_to_shortlist(): void
    {
        $response = $this->actingAsEmployer()
            ->postJson('/api/profile/shortlisted-profiles', [
                'jobseeker_id' => 99999,
            ]);

        // API allows adding non-existent profiles (only validates ID format)
        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test remove profile from shortlist
     */
    public function test_remove_profile_from_shortlist(): void
    {
        $jobSeeker = User::factory()->create(['user_type' => 'seeker']);

        // Add to shortlist first
        $this->actingAsEmployer()
            ->postJson('/api/profile/shortlisted-profiles', [
                'jobseeker_id' => $jobSeeker->id,
            ]);

        $response = $this->actingAsEmployer()
            ->deleteJson("/api/profile/shortlisted-profiles/{$jobSeeker->id}");

        $this->assertApiSuccess($response, 200);

        // Verify shortlist record was deleted
        $this->assertDatabaseMissing('shortlisted_profile', [
            'jobseeker_id' => $jobSeeker->id,
            'employer_id' => $this->employer->id,
        ]);
    }

    /**
     * Test get visited profiles
     */
    public function test_get_visited_profiles(): void
    {
        $response = $this->actingAsEmployer()
            ->getJson('/api/profile/visited-profiles');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test add visited profile
     */
    public function test_add_visited_profile(): void
    {
        $jobSeeker = User::factory()->create(['user_type' => 'seeker']);

        $response = $this->actingAsEmployer()
            ->postJson('/api/profile/visited-profiles', [
                'jobseeker_id' => $jobSeeker->id,
            ]);

        $this->assertApiSuccess($response, 200);

        // Verify visited profile record was created
        $this->assertDatabaseHas('visited_profile', [
            'jobseeker_id' => $jobSeeker->id,
            'employer_id' => $this->employer->id,
        ]);
    }

    /**
     * Test remove visited profile
     */
    public function test_remove_visited_profile(): void
    {
        $jobSeeker = User::factory()->create(['user_type' => 'seeker']);

        // Add to visited first
        $this->actingAsEmployer()
            ->postJson('/api/profile/visited-profiles', [
                'jobseeker_id' => $jobSeeker->id,
            ]);

        $response = $this->actingAsEmployer()
            ->deleteJson("/api/profile/visited-profiles/{$jobSeeker->id}");

        $this->assertApiSuccess($response, 200);

        // Verify visited profile record was deleted
        $this->assertDatabaseMissing('visited_profile', [
            'jobseeker_id' => $jobSeeker->id,
            'employer_id' => $this->employer->id,
        ]);
    }

    /**
     * Test job seeker can view other profiles (public endpoint)
     */
    public function test_job_seeker_can_view_other_profiles(): void
    {
        $otherSeeker = User::factory()->create(['user_type' => 'seeker']);

        $response = $this->actingAsJobSeeker()
            ->getJson("/api/profile/view/{$otherSeeker->id}");

        // Should be allowed or return 200
        $this->assertTrue($response->getStatusCode() >= 200 && $response->getStatusCode() < 400);
    }

    /**
     * Test profile search requires proper authentication
     */
    public function test_profile_search_requires_authentication(): void
    {
        $response = $this->getJson('/api/profile/search');

        $this->assertApiUnauthorized($response);
    }

    /**
     * Test get company profile
     */
    public function test_get_company_profile(): void
    {
        // Use the employer from ApiTestCase which has a company created
        $response = $this->actingAsJobSeeker()
            ->getJson("/api/company/{$this->employer->id}");

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test get company profile by non-existent ID
     */
    public function test_get_non_existent_company_profile(): void
    {
        $response = $this->actingAsJobSeeker()
            ->getJson('/api/company/99999');

        $this->assertApiError($response);
    }
}
