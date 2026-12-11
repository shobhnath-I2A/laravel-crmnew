<?php

namespace Tests\Feature;

use App\Http\Controllers\ProfitLossReportController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class ProfitLossReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('queries', function (Blueprint $table) {
            $table->id();
            $table->string('mobile');
            $table->string('email');
            $table->string('name');
            $table->string('destination');
            $table->integer('adult');
            $table->integer('child')->nullable();
            $table->integer('infant')->nullable();
            $table->string('leadSource')->nullable();
            $table->string('assignTo')->nullable();
            $table->timestamps();
        });
        Schema::create('query_invoices', function (Blueprint $table) {
            $table->id();
            $table->integer('query_id');
            $table->string('currency');
            $table->integer('amount_minor');
        });
        Schema::create('query_supplier_bookings', function (Blueprint $table) {
            $table->id();
            $table->integer('query_id');
            $table->integer('package_day_item_id');
            $table->string('status');
            $table->string('currency');
            $table->integer('amount_minor');
        });
        Schema::create('package_day_items', function (Blueprint $table) {
            $table->id();
            $table->string('type');
        });
        Schema::create('itineraries', function (Blueprint $table) {
            $table->id();
            $table->integer('queryId');
        });
        Schema::create('packages', function (Blueprint $table) {
            $table->id();
            $table->integer('itinerary_id');
            $table->string('name');
        });
    }

    public function test_report_calculates_filtered_buying_selling_and_profit(): void
    {
        DB::table('users')->insert([
            ['id' => 1, 'name' => 'Assigned Agent'],
            ['id' => 2, 'name' => 'Other Agent'],
        ]);
        DB::table('destinations')->insert([
            ['id' => 1, 'name' => 'Paris'],
            ['id' => 2, 'name' => 'Rome'],
        ]);
        DB::table('queries')->insert([
            [
                'id' => 101,
                'mobile' => '1111111111',
                'email' => 'ada@example.com',
                'name' => 'Ada Smith',
                'destination' => '1',
                'adult' => 2,
                'child' => 1,
                'infant' => 0,
                'leadSource' => 'Website',
                'assignTo' => '1',
                'created_at' => '2026-03-10 10:00:00',
                'updated_at' => '2026-03-10 10:00:00',
            ],
            [
                'id' => 102,
                'mobile' => '2222222222',
                'email' => 'other@example.com',
                'name' => 'Other Client',
                'destination' => '2',
                'adult' => 1,
                'child' => 0,
                'infant' => 0,
                'leadSource' => 'Referral',
                'assignTo' => '2',
                'created_at' => '2026-02-20 10:00:00',
                'updated_at' => '2026-02-20 10:00:00',
            ],
        ]);
        DB::table('query_invoices')->insert([
            ['query_id' => 101, 'currency' => 'INR', 'amount_minor' => 20000],
            ['query_id' => 102, 'currency' => 'INR', 'amount_minor' => 30000],
        ]);
        DB::table('itineraries')->insert(['id' => 1, 'queryId' => 101]);
        DB::table('packages')->insert(['id' => 1, 'itinerary_id' => 1, 'name' => 'City Break']);
        DB::table('package_day_items')->insert([
            ['id' => 1, 'type' => 'flight'],
            ['id' => 2, 'type' => 'hotel'],
        ]);
        DB::table('query_supplier_bookings')->insert([
            ['query_id' => 101, 'package_day_item_id' => 1, 'status' => 'confirmed', 'currency' => 'INR', 'amount_minor' => 6000],
            ['query_id' => 101, 'package_day_item_id' => 2, 'status' => 'cancelled', 'currency' => 'INR', 'amount_minor' => 5000],
            ['query_id' => 102, 'package_day_item_id' => 1, 'status' => 'confirmed', 'currency' => 'INR', 'amount_minor' => 10000],
        ]);

        $view = app(ProfitLossReportController::class)->index(Request::create('/profit-loss-report', 'GET', [
            'startDate' => '2026-03-01',
            'endDate' => '2026-03-31',
            'keyword' => 'Ada',
            'searchcity' => '1',
            'searchusers' => '1',
        ]));

        $rows = $view->getData()['rows'];
        $row = $rows->first();

        $this->assertSame(1, $rows->total());
        $this->assertSame(101, $row->query->id);
        $this->assertSame('City Break', $row->package);
        $this->assertSame(6000, $row->buyingMinor);
        $this->assertSame(20000, $row->sellingMinor);
        $this->assertSame(14000, $row->profitMinor);
        $this->assertSame(6000, $view->getData()['reportBuyingMinor']);
        $this->assertSame(20000, $view->getData()['reportSellingMinor']);
        $this->assertSame(14000, $view->getData()['reportProfitMinor']);
    }
}
