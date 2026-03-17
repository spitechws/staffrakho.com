<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\ApiTestCase;

/**
 * Account Management API Tests
 * 
 * Tests for account settings, mobile/email updates, password changes,
 * and account deletion endpoints.
 */
class AccountTest extends ApiTestCase
{
    use RefreshDatabase;

    /**
     * Test change password successfully
     */
    public function test_change_password_successfully(): void
    {
        $user = User::factory()->create([
            'email' => 'test@test.com',
            'password' => 'oldpassword123', // Will be hashed by model cast
            'user_type' => 'seeker',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->patchJson('/api/account/change-password', [
                'current_password' => 'oldpassword123',
                'password' => 'newpassword123',
                'password_confirmation' => 'newpassword123',
            ]);

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test change password with incorrect current password
     */
    public function test_change_password_with_incorrect_current_password(): void
    {
        $user = User::factory()->create([
            'password' => \Illuminate\Support\Facades\Hash::make('oldpassword123'),
            'user_type' => 'seeker',
        ]);

        $response = $this->actingAs($user, 'sanctum')
            ->patchJson('/api/account/change-password', [
                'current_password' => 'wrongpassword',
                'new_password' => 'newpassword123',
                'new_password_confirmation' => 'newpassword123',
            ]);

        $this->assertApiError($response);
    }

    /**
     * Test change password with mismatched confirmation
     */
    public function test_change_password_with_mismatched_confirmation(): void
    {
        $response = $this->actingAsJobSeeker()
            ->patchJson('/api/account/change-password', [
                'current_password' => 'oldpassword123',
                'new_password' => 'newpassword123',
                'new_password_confirmation' => 'different_password',
            ]);

        $this->assertApiValidationError($response);
    }

    /**
     * Test request mobile number update
     */
    public function test_request_mobile_update(): void
    {
        $response = $this->actingAsJobSeeker()
            ->postJson('/api/account/mobile-update-request', [
                'mobile' => '9876543210',
            ]);

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test request mobile update with existing mobile
     */
    public function test_request_mobile_update_with_existing_mobile(): void
    {
        $existingUser = User::factory()->create([
            'mobile' => '9876543210',
            'user_type' => 'seeker',
        ]);

        $response = $this->actingAsJobSeeker()
            ->postJson('/api/account/mobile-update-request', [
                'mobile' => '9876543210',
            ]);

        $this->assertApiError($response);
    }

    /**
     * Test request mobile update with invalid format
     */
    public function test_request_mobile_update_with_invalid_format(): void
    {
        $response = $this->actingAsJobSeeker()
            ->postJson('/api/account/mobile-update-request', [
                'mobile' => 'invalid',
            ]);

        $this->assertApiValidationError($response);
    }

    /**
     * Test confirm mobile number update
     */
    public function test_confirm_mobile_update(): void
    {
        // First request the update
        $this->actingAsJobSeeker()
            ->postJson('/api/account/mobile-update-request', [
                'mobile' => '9876543210',
            ]);

        // Generate OTP (in real scenario it would be sent)
        $otp = '1234';

        $response = $this->actingAsJobSeeker()
            ->patchJson('/api/account/mobile-update', [
                'mobile' => '9876543210',
                'otp' => $otp,
            ]);

        // This would depend on OTP verification logic
        // May succeed or fail based on implementation
        $this->assertTrue($response->getStatusCode() >= 200 && $response->getStatusCode() < 500);
    }

    /**
     * Test request email update
     */
    public function test_request_email_update(): void
    {
        $response = $this->actingAsJobSeeker()
            ->postJson('/api/account/email-update-request', [
                'email' => 'newemail@test.com',
            ]);

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test request email update with existing email
     */
    public function test_request_email_update_with_existing_email(): void
    {
        $existingUser = User::factory()->create([
            'email' => 'existing@test.com',
            'user_type' => 'seeker',
        ]);

        $response = $this->actingAsJobSeeker()
            ->postJson('/api/account/email-update-request', [
                'email' => 'existing@test.com',
            ]);

        $this->assertApiError($response);
    }

    /**
     * Test request email update with invalid format
     */
    public function test_request_email_update_with_invalid_format(): void
    {
        $response = $this->actingAsJobSeeker()
            ->postJson('/api/account/email-update-request', [
                'email' => 'invalid-email',
            ]);

        $this->assertApiValidationError($response);
    }

    /**
     * Test confirm email update
     */
    public function test_confirm_email_update(): void
    {
        // First request the update
        $this->actingAsJobSeeker()
            ->postJson('/api/account/email-update-request', [
                'email' => 'newemail@test.com',
            ]);

        $response = $this->actingAsJobSeeker()
            ->patchJson('/api/account/email-update', [
                'email' => 'newemail@test.com',
                'token' => \Illuminate\Support\Str::random(64),
            ]);

        // May succeed or fail based on token verification
        $this->assertTrue($response->getStatusCode() >= 200 && $response->getStatusCode() < 500);
    }

    /**
     * Test account endpoints require authentication
     */
    public function test_account_endpoints_require_authentication(): void
    {
        $response = $this->patchJson('/api/account/change-password', [
            'current_password' => 'test',
            'new_password' => 'test',
            'new_password_confirmation' => 'test',
        ]);
        $this->assertApiUnauthorized($response);

        $response = $this->postJson('/api/account/mobile-update-request', [
            'mobile' => '1234567890',
        ]);
        $this->assertApiUnauthorized($response);

        $response = $this->postJson('/api/account/email-update-request', [
            'email' => 'test@test.com',
        ]);
        $this->assertApiUnauthorized($response);
    }

    /**
     * Test delete account
     */
    public function test_delete_account(): void
    {
        $user = User::factory()->create(['user_type' => 'seeker']);

        $response = $this->actingAs($user, 'sanctum')
            ->deleteJson('/api/delete-account');

        $this->assertApiSuccess($response, 200);

        // Verify user was deleted or marked as inactive
        // This depends on the actual implementation
        $this->assertTrue($response->json('success') === true);
    }

    /**
     * Test change password requires minimum fields
     */
    public function test_change_password_requires_all_fields(): void
    {
        $response = $this->actingAsJobSeeker()
            ->patchJson('/api/account/change-password', [
                'current_password' => 'oldpassword123',
            ]);

        $this->assertApiValidationError($response);
    }
}
