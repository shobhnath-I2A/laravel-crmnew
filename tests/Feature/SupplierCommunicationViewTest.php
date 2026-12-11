<?php

namespace Tests\Feature;

use App\Models\Query;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class SupplierCommunicationViewTest extends TestCase
{
    public function test_supplier_communication_uses_the_current_query_and_supplier_ids(): void
    {
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });

        $query = new Query([
            'name' => 'Taylor Guest',
            'submitName' => 'Ms.',
            'destination' => 3,
            'startDate' => '2026-12-10',
            'endDate' => '2026-12-13',
            'serviceId' => 2,
            'adult' => 2,
            'child' => 1,
            'infant' => 1,
            'details' => 'Need an airport transfer.',
        ]);
        $query->id = 55;
        $query->setRelation('destinationCity', (object) ['name' => 'Tokyo']);

        $supplier = (object) [
            'id' => 42,
            'company_name' => 'Tokyo Hotels',
            'submit_name' => 'Mr.',
            'first_name' => 'Ken',
            'last_name' => 'Sato',
            'email' => 'ken@example.test',
        ];

        $html = view('suppliers.suppliers', [
            'query' => $query,
            'suppliers' => collect([$supplier]),
            'supplierDayItems' => collect(),
            'errors' => new ViewErrorBag(),
        ])->render();

        $this->assertStringContainsString('queries/55/supplier-communication', $html);
        $this->assertStringContainsString('Travel Enquiry for Tokyo', $html);
        $this->assertStringContainsString('Kindly provide the best rates for below enquiry for Tokyo', $html);
        $this->assertStringContainsString('10-12-2026', $html);
        $this->assertStringContainsString('13-12-2026', $html);
        $this->assertStringContainsString('Hotel only', $html);
        $this->assertStringContainsString('2 Adult - 1 Child - 1 Infant', $html);
        $this->assertStringContainsString('Need an airport transfer.', $html);
        $this->assertStringContainsString('name="supplier_ids[]"', $html);
        $this->assertStringContainsString('value="42"', $html);
        $this->assertStringNotContainsString('Singapore', $html);
        $this->assertStringNotContainsString('01-01-1970', $html);
        $this->assertStringNotContainsString('value="100108"', $html);
    }
}
