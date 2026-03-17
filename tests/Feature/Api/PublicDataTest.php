<?php

namespace Tests\Feature\Api;

use App\Models\Job;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\ApiTestCase;

/**
 * Public Data API Tests
 * 
 * Tests for public data endpoints including categories, cities, states,
 * salary ranges, job types, and other reference data.
 */
class PublicDataTest extends ApiTestCase
{
    use RefreshDatabase;

    /**
     * Test get all data
     */
    public function test_get_all_data(): void
    {
        $response = $this->getJson('/api/data/all');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test get categories
     */
    public function test_get_categories(): void
    {
        $response = $this->getJson('/api/data/category');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test get sub categories
     */
    public function test_get_sub_categories(): void
    {
        $response = $this->getJson('/api/data/sub-category');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get states
     */
    public function test_get_states(): void
    {
        $response = $this->getJson('/api/data/state');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test get cities
     */
    public function test_get_cities(): void
    {
        $response = $this->getJson('/api/data/city');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get salary ranges
     */
    public function test_get_salary_ranges(): void
    {
        $response = $this->getJson('/api/data/salary-range');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get job types
     */
    public function test_get_job_types(): void
    {
        $response = $this->getJson('/api/data/job-type');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get experience levels
     */
    public function test_get_experience_levels(): void
    {
        $response = $this->getJson('/api/data/experience');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get genders
     */
    public function test_get_genders(): void
    {
        $response = $this->getJson('/api/data/gender');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get education
     */
    public function test_get_education(): void
    {
        $response = $this->getJson('/api/data/education');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get marital status
     */
    public function test_get_marital_status(): void
    {
        $response = $this->getJson('/api/data/marrital-status');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get age range
     */
    public function test_get_age_range(): void
    {
        $response = $this->getJson('/api/data/age-range');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get working days
     */
    public function test_get_working_days(): void
    {
        $response = $this->getJson('/api/data/working-days');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get job type options
     */
    public function test_get_family_relation(): void
    {
        $response = $this->getJson('/api/data/family-relation');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test public data endpoints do not require authentication
     */
    public function test_public_data_endpoints_do_not_require_authentication(): void
    {
        $response = $this->getJson('/api/data/category');
        $this->assertEquals(200, $response->getStatusCode());

        $response = $this->getJson('/api/data/state');
        $this->assertEquals(200, $response->getStatusCode());

        $response = $this->getJson('/api/data/city');
        $this->assertEquals(200, $response->getStatusCode());
    }

    /**
     * Test get cms
     */
    public function test_get_cms(): void
    {
        $response = $this->getJson('/api/data/cms');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get physical fit options
     */
    public function test_get_physical_fit(): void
    {
        $response = $this->getJson('/api/data/physical-fit');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get transport facility options
     */
    public function test_get_transport_facility(): void
    {
        $response = $this->getJson('/api/data/transport-facility');

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get ready for short terms job options
     */
    public function test_get_ready_for_short_terms_job(): void
    {
        $response = $this->getJson('/api/data/ready-for-short-terms-jobs');

        $this->assertApiSuccess($response, 200);
    }
}
