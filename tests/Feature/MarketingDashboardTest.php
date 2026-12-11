<?php

namespace Tests\Feature;

use App\Http\Controllers\MarketingDashboardController;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class MarketingDashboardTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('campaigns', function (Blueprint $table) {
            $table->id();
            $table->string('campaign_name');
            $table->timestamps();
        });
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_dashboard_counts_this_month_campaigns_and_leads_and_compares_campaigns(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-11 12:00:00'));

        DB::table('campaigns')->insert([
            ['campaign_name' => 'Campaign One', 'created_at' => '2026-12-02 09:00:00', 'updated_at' => '2026-12-02 09:00:00'],
            ['campaign_name' => 'Campaign Two', 'created_at' => '2026-12-10 09:00:00', 'updated_at' => '2026-12-10 09:00:00'],
            ['campaign_name' => 'November Campaign', 'created_at' => '2026-11-10 09:00:00', 'updated_at' => '2026-11-10 09:00:00'],
        ]);
        DB::table('leads')->insert([
            ['created_at' => '2026-12-03 09:00:00', 'updated_at' => '2026-12-03 09:00:00'],
            ['created_at' => '2026-12-04 09:00:00', 'updated_at' => '2026-12-04 09:00:00'],
            ['created_at' => '2026-12-10 09:00:00', 'updated_at' => '2026-12-10 09:00:00'],
            ['created_at' => '2026-11-10 09:00:00', 'updated_at' => '2026-11-10 09:00:00'],
        ]);

        $view = app(MarketingDashboardController::class)->index();
        $data = $view->getData();

        $this->assertSame('December', $data['monthName']);
        $this->assertSame(2, $data['campaignCount']);
        $this->assertSame('100%', $data['campaignChangeLabel']);
        $this->assertSame('up', $data['campaignTrend']);
        $this->assertSame(3, $data['leadCount']);
    }
}
