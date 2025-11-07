<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;
use App\Models\Resident;

class VisitorVerificationTest extends TestCase
{
    use RefreshDatabase;

    public function test_visitor_is_verified_when_matching_resident_exists()
    {
        $resident = Resident::create([
            'first_name' => 'Jane',
            'other_names' => 'Doe',
            'email' => 'jane@example.com',
            'phone' => '5551234',
            'room_number' => '201',
        ]);

        $response = $this->post('/visitors', [
            'first_name' => 'Sam',
            'other_names' => 'Smith',
            'phone' => '999',
            'address' => 'Addr',
            'visited_first_name' => 'jane',
            'visited_other_names' => 'doe',
            'visited_room_number' => '201',
        ]);

        $response->assertStatus(200);
        $this->assertDatabaseHas('visitors', [
            'first_name' => 'Sam',
            'verified' => 1,
        ]);
    }
}
