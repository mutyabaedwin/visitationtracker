<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ResidentCreationTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_resident()
    {
        // Simulate admin session
        $this->withSession(['is_admin' => true]);

        $response = $this->post('/residents', [
            'first_name' => 'Mark',
            'other_names' => 'Twain',
            'email' => 'mark@example.com',
            'phone' => '777',
            'room_number' => '301',
        ]);

        $response->assertRedirect();
        $this->assertDatabaseHas('residents', ['first_name' => 'Mark']);
    }
}
