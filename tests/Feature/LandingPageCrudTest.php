<?php

namespace Tests\Feature;

use App\Http\Middleware\RestrictIp;
use App\Http\Controllers\LandingPageController;
use App\Models\LandingPage;
use Illuminate\Auth\Middleware\Authenticate;
use Illuminate\Auth\Middleware\EnsureEmailIsVerified;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class LandingPageCrudTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('landing_pages', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('banner')->nullable();
            $table->string('banner_heading')->nullable();
            $table->unsignedBigInteger('lead_source')->nullable();
            $table->boolean('status')->default(true);
            $table->unsignedBigInteger('created_by')->nullable();
            $table->unsignedBigInteger('updated_by')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
        Schema::create('landing_page_packages', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('landing_page_id');
            $table->unsignedBigInteger('itinerary_id');
            $table->timestamps();
        });
        Schema::create('itineraries', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('total_days')->default(0);
            $table->decimal('website_cost', 10, 2)->nullable();
            $table->text('about_package')->nullable();
        });
        Schema::create('itinerary_destination', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('itinerary_id');
            $table->unsignedBigInteger('destination_id');
            $table->timestamps();
        });
        Schema::create('lead_sources', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->boolean('status')->default(true);
        });
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('full_name');
            $table->string('email')->nullable();
            $table->string('phone', 20);
            $table->string('to_city')->nullable();
            $table->integer('days')->nullable();
            $table->string('source')->nullable();
            $table->string('campaign')->nullable();
            $table->text('description')->nullable();
            $table->string('client_ip')->nullable();
            $table->string('reference_url')->nullable();
            $table->string('status')->default('new');
            $table->string('priority')->default('medium');
            $table->timestamps();
        });
    }

    public function test_landing_page_can_be_created_edited_and_updated(): void
    {
        $this->withoutMiddleware([
            Authenticate::class,
            EnsureEmailIsVerified::class,
            RestrictIp::class,
        ]);

        $itineraryId = DB::table('itineraries')->insertGetId(['name' => 'Bali Tour']);
        $leadSourceId = DB::table('lead_sources')->insertGetId([
            'name' => 'Website',
            'status' => true,
        ]);

        $this->post(route('landing-page.store'), [
            'name' => 'Summer Offers',
            'slug' => 'summer-offers',
            'banner_heading' => 'Explore summer',
            'lead_source' => $leadSourceId,
            'packages' => [$itineraryId],
            'status' => '1',
        ])->assertRedirect(route('landing-page.index'));

        $landingPage = LandingPage::query()->firstOrFail();
        $this->assertDatabaseHas('landing_page_packages', [
            'landing_page_id' => $landingPage->id,
            'itinerary_id' => $itineraryId,
        ]);

        $editView = app(LandingPageController::class)->edit($landingPage);
        $this->assertSame('marketing.landing-page-form', $editView->name());
        $this->assertContains((string) $itineraryId, $editView->getData()['selectedPackageIds']);

        $this->put(route('landing-page.update', $landingPage), [
            'name' => 'Winter Offers',
            'slug' => 'winter-offers',
            'banner_heading' => 'Explore winter',
            'lead_source' => $leadSourceId,
            'packages' => [$itineraryId],
            'status' => '0',
        ])->assertRedirect(route('landing-page.index'));

        $this->assertDatabaseHas('landing_pages', [
            'id' => $landingPage->id,
            'name' => 'Winter Offers',
            'slug' => 'winter-offers',
            'status' => false,
        ]);
    }

    public function test_public_landing_page_displays_its_selected_packages(): void
    {
        $itineraryId = DB::table('itineraries')->insertGetId([
            'name' => 'Bali Escape',
            'total_days' => 6,
            'website_cost' => 1250,
        ]);
        $destinationId = DB::table('destinations')->insertGetId(['name' => 'Bali']);
        $landingPageId = DB::table('landing_pages')->insertGetId([
            'name' => 'Summer Offers',
            'slug' => 'summer-offers',
            'banner_heading' => 'Explore summer',
            'status' => true,
        ]);
        DB::table('landing_page_packages')->insert([
            'landing_page_id' => $landingPageId,
            'itinerary_id' => $itineraryId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);
        DB::table('itinerary_destination')->insert([
            'itinerary_id' => $itineraryId,
            'destination_id' => $destinationId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->get(route('landing-page.public', 'summer-offers'))
            ->assertOk()
            ->assertSee('Explore summer')
            ->assertSee('Bali Escape')
            ->assertSee('Bali')
            ->assertSee('₹ 1,250.00')
            ->assertSee(route('landing-page.package-preview', [
                'slug' => 'summer-offers',
                'itineraryId' => $itineraryId,
            ]), false)
            ->assertSee('Contact Information')
            ->assertSee('Working Hours');
    }

    public function test_public_enquiry_creates_a_lead_for_a_selected_package_only(): void
    {
        $itineraryId = DB::table('itineraries')->insertGetId([
            'name' => 'Bali Escape',
            'total_days' => 6,
            'website_cost' => 1250,
        ]);
        $otherItineraryId = DB::table('itineraries')->insertGetId([
            'name' => 'Other Tour',
            'total_days' => 4,
            'website_cost' => 900,
        ]);
        $landingPageId = DB::table('landing_pages')->insertGetId([
            'name' => 'Summer Offers',
            'slug' => 'summer-offers',
            'status' => true,
        ]);
        DB::table('landing_page_packages')->insert([
            'landing_page_id' => $landingPageId,
            'itinerary_id' => $itineraryId,
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->post(route('landing-page.enquiries.store', 'summer-offers'), [
            'name' => 'Taylor Guest',
            'mobile' => '+1 555 123 4567',
            'email' => 'taylor@example.test',
            'itinerary_id' => $itineraryId,
        ])->assertRedirect(route('landing-page.public', 'summer-offers'));

        $this->assertDatabaseHas('leads', [
            'full_name' => 'Taylor Guest',
            'email' => 'taylor@example.test',
            'phone' => '+1 555 123 4567',
            'campaign' => 'Summer Offers',
            'description' => 'Enquiry for package: Bali Escape',
        ]);

        $this->from(route('landing-page.public', 'summer-offers'))
            ->post(route('landing-page.enquiries.store', 'summer-offers'), [
                'name' => 'Taylor Guest',
                'mobile' => '+1 555 123 4567',
                'email' => 'taylor@example.test',
                'itinerary_id' => $otherItineraryId,
            ])
            ->assertRedirect(route('landing-page.public', 'summer-offers'))
            ->assertSessionHasErrors('itinerary_id');
    }

}
