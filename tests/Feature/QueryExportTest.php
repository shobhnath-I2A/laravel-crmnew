<?php

namespace Tests\Feature;

use App\Models\Query;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class QueryExportTest extends TestCase
{
    use RefreshDatabase;

    public function test_export_download_uses_the_current_search_filters(): void
    {
        $this->withoutMiddleware();
        $this->actingAs(User::factory()->create(['show_query_status' => 2]));

        Query::create([
            'name' => 'Matching Client',
            'submitName' => 'Ms.',
            'email' => 'matching@example.test',
            'mobile' => '1234567890',
            'querytype' => 'Holiday',
            'origin' => '1',
            'destination' => '1',
            'startDate' => '2026-12-10',
            'endDate' => '2026-12-15',
            'adult' => 2,
            'lead_id' => 1,
            'leadSource' => 'Website',
            'details' => 'Matching enquiry',
        ]);

        Query::create([
            'name' => 'Other Client',
            'email' => 'other@example.test',
            'mobile' => '0987654321',
            'querytype' => 'Holiday',
            'origin' => '1',
            'destination' => '1',
            'startDate' => '2026-12-10',
            'endDate' => '2026-12-15',
            'adult' => 1,
            'lead_id' => 1,
            'leadSource' => 'Website',
        ]);

        $this->assertDatabaseCount('queries', 2);

        $response = $this->get(route('queries.export', ['keyword' => 'Matching']));

        $response->assertOk();
        $response->assertHeader('content-type', 'text/csv; charset=UTF-8');
        $content = $response->streamedContent();

        $this->assertStringContainsString('Matching Client', $content);
        $this->assertStringNotContainsString('Other Client', $content);
    }
}
