<?php

namespace Tests\Feature\Api;

use App\Models\Message;
use App\Models\MessageChannel;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\Feature\ApiTestCase;

/**
 * Messaging API Tests
 * 
 * Tests for direct messaging between users, chat channels,
 * and message management.
 */
class MessageTest extends ApiTestCase
{
    use RefreshDatabase;

    /**
     * Test get message channels
     */
    public function test_get_message_channels(): void
    {
        $response = $this->actingAsJobSeeker()
            ->getJson('/api/message/channel');

        $this->assertApiSuccess($response, 200);
        $response->assertJsonStructure([
            'success',
            'data',
            'message',
        ]);
    }

    /**
     * Test create new message channel
     */
    public function test_create_message_channel(): void
    {
        $recipient = User::factory()->create(['user_type' => 'employer']);

        $response = $this->actingAsJobSeeker()
            ->postJson('/api/message/channel', [
                'to_id' => $recipient->id,
            ]);

        $this->assertApiSuccess($response, 200);

        // Verify channel was created
        $this->assertDatabaseHas('message_channel', [
            'from_id' => $this->jobSeeker->id,
            'to_id' => $recipient->id,
        ]);
    }

    /**
     * Test delete message channel
     */
    public function test_delete_message_channel(): void
    {
        $recipient = User::factory()->create(['user_type' => 'employer']);

        // Create channel first
        $channelResponse = $this->actingAsJobSeeker()
            ->postJson('/api/message/channel', [
                'to_id' => $recipient->id,
            ]);

        $channelId = $channelResponse->json('data.id');
        $this->assertNotNull($channelId, 'Channel should have been created');

        $response = $this->actingAsJobSeeker()
            ->deleteJson("/api/message/channel/{$channelId}");

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test get messages in channel
     */
    public function test_get_messages_in_channel(): void
    {
        $recipient = User::factory()->create(['user_type' => 'employer']);

        // Create channel
        $channelResponse = $this->actingAsJobSeeker()
            ->postJson('/api/message/channel', [
                'to_id' => $recipient->id,
            ]);

        $channelId = $channelResponse->json('data.id');
        $this->assertNotNull($channelId, 'Channel should have been created');

        // Get messages
        $response = $this->actingAsJobSeeker()
            ->getJson("/api/message/message/{$channelId}");

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test send message in channel
     */
    public function test_send_message_in_channel(): void
    {
        $recipient = User::factory()->create(['user_type' => 'employer']);

        // Create channel first
        $channelResponse = $this->actingAsJobSeeker()
            ->postJson('/api/message/channel', [
                'to_id' => $recipient->id,
            ]);

        $channelId = $channelResponse->json('data.id');
        $this->assertNotNull($channelId, 'Channel should have been created');

        // Send a message
        $response = $this->actingAsJobSeeker()
            ->postJson("/api/message/message/{$channelId}", [
                'message' => 'How are you?',
            ]);

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test delete message
     */
    public function test_delete_message(): void
    {
        $recipient = User::factory()->create(['user_type' => 'employer']);

        // Create channel
        $channelResponse = $this->actingAsJobSeeker()
            ->postJson('/api/message/channel', [
                'to_id' => $recipient->id,
            ]);

        $channelId = $channelResponse->json('data.id');
        $this->assertNotNull($channelId, 'Channel should have been created');

        // Send a message
        $this->actingAsJobSeeker()
            ->postJson("/api/message/message/{$channelId}", [
                'message' => 'Hello',
            ]);

        // Get message by from_id (controller checks from_id matches current user)
        $message = Message::where('from_id', $this->jobSeeker->id)->first();
        $this->assertNotNull($message, 'Message should have been created');
        $messageId = $message->id;

        // Delete message
        $response = $this->actingAsJobSeeker()
            ->deleteJson("/api/message/message/{$messageId}");

        $this->assertApiSuccess($response, 200);

        // Verify message was deleted
        $this->assertDatabaseMissing('message', [
            'id' => $messageId,
        ]);
    }

    /**
     * Test clear chat history
     */
    public function test_clear_chat_history(): void
    {
        $recipient = User::factory()->create(['user_type' => 'employer']);

        // Create channel
        $channelResponse = $this->actingAsJobSeeker()
            ->postJson('/api/message/channel', [
                'to_id' => $recipient->id,
            ]);

        $channelId = $channelResponse->json('data.id');
        $this->assertNotNull($channelId, 'Channel should have been created');

        // Send messages
        $this->actingAsJobSeeker()
            ->postJson("/api/message/message/{$channelId}", [
                'message' => 'Message 1',
            ]);

        $this->actingAsJobSeeker()
            ->postJson("/api/message/message/{$channelId}", [
                'message' => 'Message 2',
            ]);

        // Clear chat
        $response = $this->actingAsJobSeeker()
            ->deleteJson("/api/message/clear_chat/{$channelId}");

        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test messaging endpoints require authentication
     */
    public function test_messaging_endpoints_require_authentication(): void
    {
        $response = $this->getJson('/api/message/channel');
        $this->assertApiUnauthorized($response);

        $response = $this->postJson('/api/message/channel', [
            'to_id' => 1,
        ]);
        $this->assertApiUnauthorized($response);
    }

    /**
     * Test create channel with non-existent user
     * Note: API doesn't validate user existence, just creates channel
     */
    public function test_create_channel_with_non_existent_user(): void
    {
        $response = $this->actingAsJobSeeker()
            ->postJson('/api/message/channel', [
                'to_id' => 99999,
            ]);

        // API allows creating channels to any user id
        $this->assertApiSuccess($response, 200);
    }

    /**
     * Test create channel with self
     * Note: API doesn't prevent messaging self
     */
    public function test_create_channel_with_self(): void
    {
        $response = $this->actingAsJobSeeker()
            ->postJson('/api/message/channel', [
                'to_id' => $this->jobSeeker->id,
            ]);

        // API allows creating channels to self
        $this->assertApiSuccess($response, 200);
    }
}
