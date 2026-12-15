<?php

namespace Tests\Feature;

use App\Models\Destination;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DestinationListApiTest extends TestCase
{
    use RefreshDatabase;

    public function test_destination_list_returns_active_destinations_of_requested_type(): void
    {
        Destination::create([
            'name' => 'Domestic Place',
            'type' => 'domestic',
            'status' => 1,
        ]);
        Destination::create([
            'name' => 'International Place',
            'type' => 'international',
            'status' => 1,
        ]);
        Destination::create([
            'name' => 'Inactive Place',
            'type' => 'domestic',
            'status' => 0,
        ]);

        $response = $this->postJson('/api/destinationlist.php', [
            'EndUserIp' => '127.0.0.1',
            'type' => 'domestic',
            'TokenId' => '1',
        ]);

        $response
            ->assertOk()
            ->assertJsonPath('type', 'domestic')
            ->assertJsonCount(1, 'data')
            ->assertJsonPath('data.0.name', 'Domestic Place');
    }

    public function test_destination_list_rejects_an_unsupported_type(): void
    {
        $this->postJson('/api/destinationlist.php', [
            'type' => 'other',
            'TokenId' => '1',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors('type');
    }
}
