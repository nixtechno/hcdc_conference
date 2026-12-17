<?php

namespace Tests\Feature;

use Tests\TestCase;

class VirtualAttendeeRegistrationTest extends TestCase
{
    public function test_public_self_registration_is_disabled(): void
    {
        $response = $this->postJson('/api/virtual-attendance/register', [
            'name' => 'Blocked Registration',
            'email' => 'blocked@example.com',
            'password' => 'password',
            'password_confirmation' => 'password',
        ]);

        $response
            ->assertStatus(403)
            ->assertJson([
                'message' => 'Self-registration is disabled. Virtual attendee access is managed by the event organiser.',
            ]);
    }
}
