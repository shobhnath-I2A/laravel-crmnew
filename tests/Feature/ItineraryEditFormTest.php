<?php

namespace Tests\Feature;

use App\Models\Itinerary;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class ItineraryEditFormTest extends TestCase
{
    public function test_edit_form_populates_date_inputs_in_browser_date_format(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        $itinerary = new Itinerary([
            'name' => 'Kendall Hurley',
            'start_date' => '2026-12-10T18:30:00.000000Z',
            'end_date' => '2026-12-11T18:30:00.000000Z',
            'website_validity' => '2026-12-06T00:00:00.000000Z',
        ]);
        $itinerary->id = 40;
        $itinerary->setRelation('destinations', collect());

        $html = view('itinerary.edit-itinerary', [
            'itinerary' => $itinerary,
            'destinationList' => collect(),
            'errors' => new ViewErrorBag(),
        ])->render();

        $this->assertStringContainsString('name="start_date" id="startDate" value="2026-12-10"', $html);
        $this->assertStringContainsString('name="end_date" id="endDate" value="2026-12-11"', $html);
        $this->assertStringContainsString('name="website_validity" id="websiteValidity" value="2026-12-06"', $html);
        $this->assertStringNotContainsString('"id":40', $html);
    }
}
