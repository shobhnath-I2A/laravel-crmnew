<?php
namespace Tests\Feature;

use App\Models\{AppSetting, User, Query, QueryInvoice, QueryPayment, QueryPaymentSchedule, QueryGuest, QueryLog, Itinerary, PackageDayItem, Destination};
use App\Http\Controllers\ItineraryPdf;
use App\Services\QueryAccess;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\{DB, Http, Schema, Storage};
use Illuminate\Support\Str;
use Tests\TestCase;

/** Isolated fixtures: never run the legacy full migration chain or access the supplied .env database. */
class TravelWorkflowRegressionTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        config(['database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array', 'cache.default' => 'array', 'mail.default' => 'array', 'broadcasting.default' => 'null']);
        DB::purge('sqlite');
        Schema::create('users', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->string('email')->unique(); $t->string('password');
            $t->boolean('status')->default(1); $t->integer('role_id')->default(1);
            $t->integer('show_query_status')->default(0); $t->timestamp('last_seen_at')->nullable();
            $t->timestamp('email_verified_at')->nullable(); $t->rememberToken(); $t->timestamps();
        });
        (require database_path('migrations/2026_12_11_111800_create_attendance_sessions_table.php'))->up();
        Schema::create('branch_masters', function (Blueprint $t) { $t->id(); });
        Schema::create('role_masters', function (Blueprint $t) { $t->id(); $t->unsignedBigInteger('branch_id')->nullable(); });
        Schema::create('destinations', function (Blueprint $t) {
            $t->id(); $t->string('name'); $t->timestamps();
        });
        (require database_path('migrations/2026_03_11_074541_create_queries_table.php'))->up();
        (require database_path('migrations/2026_05_25_103528_create_user_permissions_table.php'))->up();
        (require database_path('migrations/2026_07_08_113456_create_query_guests_table.php'))->up();
        (require database_path('migrations/2026_09_11_080412_create_query_logs_table.php'))->up();
        Schema::create('itineraries', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('queryId')->default(0); $t->string('name');
            $t->integer('status')->default(0); $t->integer('accepted_hotel_option')->nullable(); $t->timestamps();
            $t->decimal('cgst_percent', 5, 2)->default(9);
            $t->decimal('sgst_percent', 5, 2)->default(10);
            $t->decimal('igst_percent', 5, 2)->default(0);
            $t->decimal('tcs_percent', 5, 2)->default(10);
            $t->decimal('total_discount', 12, 2)->default(0);
            $t->decimal('total_amount', 12, 2)->default(0);
            $t->decimal('base_markup_percent', 5, 2)->default(0);
            $t->decimal('extra_markup', 12, 2)->default(0);
        });
        Schema::create('itinerary_destination', function (Blueprint $t) {
            $t->id(); $t->unsignedBigInteger('itinerary_id'); $t->unsignedBigInteger('destination_id'); $t->timestamps();
        });
        (require database_path('migrations/2026_12_14_191910_create_media_table.php'))->up();
        Schema::create('suppliers', function (Blueprint $t) { $t->id(); });
        Schema::create('app_settings', function (Blueprint $t) {
            $t->id(); $t->integer('country_code'); $t->string('group_name'); $t->string('key_name'); $t->text('value')->nullable(); $t->timestamps();
        });
        Schema::create('packages', function (Blueprint $t) { $t->id(); $t->foreignId('itinerary_id'); });
        Schema::create('package_day_items', function (Blueprint $t) { $t->id(); $t->foreignId('package_id'); $t->unsignedBigInteger('destination_id')->nullable(); $t->string('type'); $t->string('image')->nullable(); $t->timestamps(); });
        Schema::create('package_day_item_hotels', function (Blueprint $t) { $t->id(); $t->foreignId('package_day_item_id'); $t->integer('hotel_options')->nullable(); });
        (require database_path('migrations/2026_10_01_000001_create_query_workflow_tables.php'))->up();
        (require database_path('migrations/2026_10_23_000002_create_query_payment_schedules_table.php'))->up();
        (require database_path('migrations/2026_12_07_182400_add_remarks_to_query_payment_schedules_table.php'))->up();
        (require database_path('migrations/2026_10_23_000003_add_payment_voiding_fields.php'))->up();
        (require database_path('migrations/2026_12_07_183100_add_receipt_path_to_query_payments_table.php'))->up();
    }

    private function staff(array $attributes = []): User
    {
        $user = User::create(array_merge(['name' => 'Test Staff', 'email' => Str::uuid().'@example.test', 'password' => 'test-password', 'role_id' => 1, 'status' => 1, 'show_query_status' => 0], $attributes));
        $user->forceFill(['email_verified_at' => now()])->save();

        return $user;
    }
    private function queryFor(User $user): Query
    {
        return Query::create(['name' => 'Test Customer', 'email' => 'customer@example.test', 'mobile' => '9999999999',
            'querytype' => 'Package', 'origin' => '1', 'destination' => '2', 'startDate' => '2026-10-20', 'endDate' => '2026-10-22',
            'adult' => 2, 'lead_id' => 1, 'statusId' => 1, 'assignTo' => $user->id, 'created_by' => $user->id]);
    }
    private function invoiceFor(Query $query, User $staff): QueryInvoice
    {
        $itinerary = Itinerary::create(['name' => 'Test trip', 'queryId' => $query->id, 'status' => 1]);
        return QueryInvoice::create(['query_id' => $query->id, 'itinerary_id' => $itinerary->id,
            'currency' => 'INR', 'amount_minor' => 10000, 'description' => 'Agreed total', 'created_by' => $staff->id]);
    }
    private function paymentData(string $key, string $amount = '40.00'): array
    {
        return ['request_key' => $key, 'amount' => $amount, 'invoice_id' => 'GI/22-23/00', 'reference' => 'TX-123', 'method' => 'Bank', 'paid_on' => now()->toDateString()];
    }

    public function test_email_and_reports_require_login(): void
    {
        foreach (['/email-logs', '/compose-email/create?query_id=1', '/profit-loss-report'] as $url) {
            $this->get($url)->assertRedirect('/login');
        }
        $this->getJson('/test-mail')->assertNotFound();
    }
    public function test_itinerary_billing_rates_and_discount_are_saved_per_itinerary(): void
    {
        $user = $this->staff();
        $itinerary = Itinerary::create(['name' => 'Taxable itinerary', 'queryId' => 0, 'status' => 1]);
        $url = '/itineraries-price/'.$itinerary->id.'/billing';
        $this->actingAs($user)->post($url, [
            'cgst' => '2.5',
            'sgst' => '3.5',
            'igst' => '1',
            'tcsPercent' => '5',
            'totalDiscount' => '150.75',
        ])->assertRedirect('/itineraries-price/'.$itinerary->id);

        $this->assertDatabaseHas('itineraries', [
            'id' => $itinerary->id,
            'cgst_percent' => 2.5,
            'sgst_percent' => 3.5,
            'igst_percent' => 1,
            'tcs_percent' => 5,
            'total_discount' => 150.75,
            'total_amount' => 5000,
        ]);

        $this->postJson($url, [
            'cgst' => '101',
            'sgst' => '3.5',
            'igst' => '1',
            'tcsPercent' => '5',
            'totalDiscount' => '150.75',
        ])->assertUnprocessable()->assertJsonValidationErrors('cgst');
        $this->assertSame(2.5, (float) $itinerary->fresh()->cgst_percent);
    }

    public function test_itinerary_markup_values_are_saved_and_validated(): void
    {
        $user = $this->staff();
        $itinerary = Itinerary::create(['name' => 'Marked-up itinerary', 'queryId' => 0, 'status' => 1]);
        $url = '/itineraries-price/'.$itinerary->id.'/markup';

        $this->actingAs($user)->post($url, [
            'base_markup_percent' => '7.5',
            'extra_markup' => '125.50',
        ])->assertRedirect('/itineraries-price/'.$itinerary->id);

        $this->assertDatabaseHas('itineraries', [
            'id' => $itinerary->id,
            'base_markup_percent' => 7.5,
            'extra_markup' => 125.5,
        ]);

        $this->postJson($url, [
            'base_markup_percent' => '101',
            'extra_markup' => '-1',
        ])->assertUnprocessable()
            ->assertJsonValidationErrors(['base_markup_percent', 'extra_markup']);
        $this->assertSame(7.5, (float) $itinerary->fresh()->base_markup_percent);
        $this->assertSame(125.5, (float) $itinerary->fresh()->extra_markup);
    }
    public function test_visibility_scope_defaults_to_assigned_queries(): void
    {
        $a = $this->staff(['role_id' => 3]); $b = $this->staff(['role_id' => 3]);
        $own = $this->queryFor($a); $this->queryFor($b);
        $this->assertSame([$own->id], QueryAccess::scope(Query::query(), $a)->pluck('id')->all());
    }
    public function test_direct_query_url_cannot_bypass_list_visibility(): void
    {
        $a = $this->staff(['role_id' => 3]); $other = $this->queryFor($this->staff());
        DB::table('user_permissions')->insert(['user_id' => $a->id, 'module' => 'Query', 'can_view' => 1]);
        $this->actingAs($a)->getJson('/queries/'.$other->id)->assertNotFound();
    }
    public function test_guest_edit_cannot_move_guest_between_queries(): void
    {
        $user = $this->staff(); $a = $this->queryFor($user); $b = $this->queryFor($user);
        $guest = QueryGuest::create(['query_id' => $a->id, 'title' => 'Mr.', 'first_name' => 'Original', 'last_name' => 'Guest', 'gender' => 'Male', 'dob' => '2000-01-01']);
        $this->actingAs($user)->postJson('/query-guests', ['edit_id' => $guest->id, 'query_id' => $b->id,
            'title' => 'Mr.', 'first_name' => 'Changed', 'last_name' => 'Guest', 'gender' => 'Male', 'dob' => '01-01-2000'])->assertNotFound();
        $this->assertSame($a->id, $guest->fresh()->query_id);
    }
    public function test_guest_validation_returns_422(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user);
        $this->actingAs($user)->postJson('/query-guests', ['query_id' => $query->id])->assertUnprocessable();
        $this->assertDatabaseCount('query_guests', 0);
    }
    public function test_payment_retry_is_idempotent_and_uses_minor_units(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $this->invoiceFor($query, $user);
        $url = '/queries/'.$query->id.'/workflow/payments'; $data = $this->paymentData((string) Str::uuid(), '40.01');
        $this->actingAs($user)->post($url, $data)->assertRedirect();
        $this->post($url, $data)->assertRedirect();
        $this->assertDatabaseCount('query_payments', 1);
        $this->assertSame(4001, (int) QueryPayment::first()->amount_minor);
        $this->assertSame(1, (int) $query->fresh()->statusId);
        $this->postJson($url, array_replace($data, ['amount' => '41.00']))->assertUnprocessable();
    }
    public function test_fully_paid_invoice_confirms_the_query(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $this->invoiceFor($query, $user);
        $data = $this->paymentData((string) Str::uuid(), '100.00');

        $this->actingAs($user)
            ->post('/queries/'.$query->id.'/workflow/payments', $data)
            ->assertRedirect();

        $this->assertSame(5, (int) $query->fresh()->statusId);
    }
    public function test_paid_cash_payment_stores_a_private_receipt_and_allows_authorized_download(): void
    {
        Storage::fake('local');
        $user = $this->staff(); $query = $this->queryFor($user); $this->invoiceFor($query, $user);
        $data = $this->paymentData((string) Str::uuid(), '40.00');
        $data['method'] = 'Cash';
        unset($data['reference']);
        $data['receipt'] = UploadedFile::fake()->create('cash-receipt.pdf', 10, 'application/pdf');

        $this->actingAs($user)
            ->post('/queries/'.$query->id.'/workflow/payments', $data)
            ->assertRedirect();

        $payment = QueryPayment::firstOrFail();
        $this->assertSame('Cash payment', $payment->reference);
        $this->assertNotEmpty($payment->receipt_path);
        Storage::disk('local')->assertExists($payment->receipt_path);
        $this->get('/queries/'.$query->id.'/workflow/payments/'.$payment->id.'/receipt')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');
    }
    public function test_itinerary_images_are_uploaded_and_attached_to_the_itinerary(): void
    {
        Storage::fake('public');
        $user = $this->staff();
        $itinerary = Itinerary::create(['name' => 'Test itinerary', 'queryId' => 0, 'status' => 1]);
        $destination = Destination::create(['name' => 'New York']);
        $itinerary->destinations()->attach($destination->id);

        $response = $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/itineraries/'.$itinerary->id.'/images', [
                'images' => [
                    UploadedFile::fake()->image('beach.jpg'),
                    UploadedFile::fake()->image('hotel.png'),
                ],
            ])
            ->assertCreated()
            ->assertJsonCount(2, 'images');

        $this->assertDatabaseCount('media', 2);
        $this->assertSame(
            '/storage/'.DB::table('media')->orderBy('id')->value('path'),
            $response->json('images.0.url')
        );
        $this->assertDatabaseHas('media', [
            'model_type' => Itinerary::class,
            'model_id' => $itinerary->id,
            'collection' => 'itinerary_images',
            'disk' => 'public',
            'uploaded_by' => $user->id,
            'original_name' => 'beach.jpg',
        ]);
        foreach (DB::table('media')->pluck('path') as $path) {
            $this->assertStringContainsString('crm/destinations/'.$destination->id.'-new-york/', $path);
            $this->assertStringNotContainsString('/itineraries/'.$itinerary->id.'/', $path);
            Storage::disk('public')->assertExists($path);
        }
    }
    public function test_itinerary_library_can_select_a_cover_image(): void
    {
        Storage::fake('public');
        $user = $this->staff();
        $itinerary = Itinerary::create(['name' => 'Test itinerary', 'queryId' => 0, 'status' => 1]);
        $selectedImage = $itinerary->media()->create([
            'collection' => 'itinerary_images',
            'disk' => 'public',
            'path' => 'crm/itineraries/'.$itinerary->id.'/selected.jpg',
            'original_name' => 'selected.jpg',
            'file_name' => 'selected.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1,
            'uploaded_by' => $user->id,
        ]);
        $otherImage = $itinerary->media()->create([
            'collection' => 'itinerary_images',
            'disk' => 'public',
            'path' => 'crm/itineraries/'.$itinerary->id.'/other.jpg',
            'original_name' => 'other.jpg',
            'file_name' => 'other.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1,
            'uploaded_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->postJson('/itineraries/'.$itinerary->id.'/images/'.$selectedImage->id.'/cover')
            ->assertOk()
            ->assertJson(['message' => 'Cover image selected.']);

        $cover = $itinerary->media()
            ->where('collection', 'itinerary_images')
            ->get()
            ->sortByDesc(fn ($image) => (bool) data_get($image->custom_properties, 'is_cover'))
            ->first();

        $this->assertSame($selectedImage->id, $cover->id);
        $this->assertTrue((bool) data_get($selectedImage->fresh()->custom_properties, 'is_cover'));
        $this->assertNull(data_get($otherImage->fresh()->custom_properties, 'is_cover'));
    }
    public function test_itinerary_media_can_be_selected_for_a_day_item(): void
    {
        Storage::fake('public');
        $user = $this->staff();
        $itinerary = Itinerary::create(['name' => 'Test itinerary', 'queryId' => 0, 'status' => 1]);
        $packageId = DB::table('packages')->insertGetId(['itinerary_id' => $itinerary->id]);
        $destination = Destination::create(['name' => 'New York']);
        $dayItem = PackageDayItem::create(['package_id' => $packageId, 'destination_id' => $destination->id, 'type' => 'activity']);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/itineraries/'.$itinerary->id.'/images', [
                'day_item_id' => $dayItem->id,
                'images' => [UploadedFile::fake()->image('day-one.jpg')],
            ])
            ->assertCreated();

        $image = $itinerary->media()->where('collection', 'itinerary_images')->firstOrFail();
        $this->assertStringContainsString('crm/destinations/'.$destination->id.'-new-york/', $image->path);
        $this->assertNull(data_get($image->custom_properties, 'is_cover'));

        $this->postJson('/itineraries/'.$itinerary->id.'/day-items/'.$dayItem->id.'/image', [
            'media_id' => $image->id,
        ])->assertOk();

        $this->assertSame($image->path, $dayItem->fresh()->image);
        $html = view('itinerary.partials.day-item-image', ['item' => $dayItem->fresh()])->render();
        $this->assertStringContainsString('src="/storage/'.$image->path.'"', $html);
    }
    public function test_itineraries_with_the_same_destination_can_reuse_uploaded_images(): void
    {
        Storage::fake('public');
        $user = $this->staff();
        $destination = Destination::create(['name' => 'Mumbai']);
        $dubai = Destination::create(['name' => 'Dubai']);
        $sourceItinerary = Itinerary::create(['name' => 'Mumbai trip one', 'queryId' => 0, 'status' => 1]);
        $targetItinerary = Itinerary::create(['name' => 'Mumbai trip two', 'queryId' => 0, 'status' => 1]);
        $dubaiItinerary = Itinerary::create(['name' => 'Dubai trip', 'queryId' => 0, 'status' => 1]);
        $sourceItinerary->destinations()->attach($destination->id);
        $targetItinerary->destinations()->attach($destination->id);
        $dubaiItinerary->destinations()->attach($dubai->id);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/itineraries/'.$sourceItinerary->id.'/images', [
                'images' => [UploadedFile::fake()->image('mumbai.jpg')],
            ])
            ->assertCreated();
        $uploadedImage = $sourceItinerary->media()->where('collection', 'itinerary_images')->firstOrFail();
        $this->assertStringContainsString('crm/destinations/'.$destination->id.'-mumbai/', $uploadedImage->path);

        $this->withHeaders(['Accept' => 'application/json'])
            ->post('/itineraries/'.$dubaiItinerary->id.'/images', [
                'images' => [UploadedFile::fake()->image('dubai.jpg')],
            ])
            ->assertCreated();
        $dubaiImage = $dubaiItinerary->media()->where('collection', 'itinerary_images')->firstOrFail();
        $this->assertStringContainsString('crm/destinations/'.$dubai->id.'-dubai/', $dubaiImage->path);

        $legacyImage = $sourceItinerary->media()->create([
            'collection' => 'itinerary_images',
            'disk' => 'public',
            'path' => 'crm/destinations/mumbai/itineraries/'.$sourceItinerary->id.'/old-mumbai.jpg',
            'original_name' => 'old-mumbai.jpg',
            'file_name' => 'old-mumbai.jpg',
            'mime_type' => 'image/jpeg',
            'size' => 1,
            'uploaded_by' => $user->id,
        ]);

        $this->postJson('/itineraries/'.$targetItinerary->id.'/images/'.$uploadedImage->id.'/cover')
            ->assertOk();
        $this->postJson('/itineraries/'.$targetItinerary->id.'/images/'.$legacyImage->id.'/cover')
            ->assertOk();
        $this->postJson('/itineraries/'.$dubaiItinerary->id.'/images/'.$uploadedImage->id.'/cover')
            ->assertNotFound();

        $coverReference = $targetItinerary->media()
            ->where('collection', 'itinerary_images')
            ->where('path', $legacyImage->path)
            ->firstOrFail();
        $this->assertSame($legacyImage->id, (int) data_get($coverReference->custom_properties, 'shared_media_id'));
        $this->assertTrue((bool) data_get($coverReference->fresh()->custom_properties, 'is_cover'));

        $packageId = DB::table('packages')->insertGetId(['itinerary_id' => $targetItinerary->id]);
        $dayItem = PackageDayItem::create([
            'package_id' => $packageId,
            'destination_id' => $destination->id,
            'type' => 'activity',
        ]);
        $this->postJson('/itineraries/'.$targetItinerary->id.'/day-items/'.$dayItem->id.'/image', [
            'media_id' => $uploadedImage->id,
        ])->assertOk();
        $this->assertSame($uploadedImage->path, $dayItem->fresh()->image);
    }
    public function test_itinerary_image_upload_rejects_non_image_files(): void
    {
        Storage::fake('public');
        $user = $this->staff();
        $itinerary = Itinerary::create(['name' => 'Test itinerary', 'queryId' => 0, 'status' => 1]);

        $this->actingAs($user)
            ->from('/itineraries/'.$itinerary->id)
            ->post('/itineraries/'.$itinerary->id.'/images', [
                'images' => [UploadedFile::fake()->create('notes.txt', 1, 'text/plain')],
            ])
            ->assertRedirect('/itineraries/'.$itinerary->id)
            ->assertSessionHasErrors('images.0');
    }
    public function test_itinerary_image_upload_rejects_images_over_50_kilobytes(): void
    {
        Storage::fake('public');
        $user = $this->staff();
        $itinerary = Itinerary::create(['name' => 'Test itinerary', 'queryId' => 0, 'status' => 1]);

        $this->actingAs($user)
            ->withHeaders(['Accept' => 'application/json'])
            ->post('/itineraries/'.$itinerary->id.'/images', [
                'images' => [UploadedFile::fake()->image('oversized.jpg')->size(51)],
            ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('images.0');

        $this->assertDatabaseCount('media', 0);
        $this->assertSame([], Storage::disk('public')->allFiles());
    }
    public function test_final_itinerary_displays_selected_cover_and_day_item_images(): void
    {
        $itinerary = new Itinerary([
            'name' => 'Mumbai escape',
            'start_date' => '2026-12-20',
            'end_date' => '2026-12-20',
            'adult' => 1,
            'child' => 0,
        ]);
        $itinerary->setRelation('queryData', null);
        $itinerary->setRelation('packageTheme', null);
        $itinerary->setRelation('addedBy', null);

        $item = new PackageDayItem([
            'type' => 'activity',
            'name' => 'City tour',
            'image' => 'crm/destinations/1-mumbai/city-tour.jpg',
        ]);
        foreach (['destination', 'activity', 'hotelDetail', 'flightDetail', 'transportationMaster'] as $relation) {
            $item->setRelation($relation, null);
        }

        $html = view('itinerary.final-itinerary', [
            'itinerary' => $itinerary,
            'itineraryCoverImage' => 'crm/destinations/1-mumbai/cover.jpg',
            'package' => null,
            'dayItems' => collect([1 => collect([$item])]),
            'packageSettings' => collect(),
            'organisationSettings' => collect(),
            'packageComments' => collect(),
            'selectedPriceOption' => null,
            'packageTotal' => null,
            'isPublic' => true,
        ])->render();

        $this->assertStringContainsString('/storage/crm/destinations/1-mumbai/cover.jpg', $html);
        $this->assertStringContainsString('/storage/crm/destinations/1-mumbai/city-tour.jpg', $html);
        $this->assertStringContainsString('alt="City tour"', $html);
    }
    public function test_pdf_image_resolver_supports_uploaded_public_storage_images(): void
    {
        Storage::fake('public');
        $relativePath = 'crm/destinations/1-mumbai/city-tour.jpg';
        Storage::disk('public')->put($relativePath, 'image');
        $resolver = new \ReflectionMethod(ItineraryPdf::class, 'resolvePdfImage');
        $resolver->setAccessible(true);

        $resolvedPath = $resolver->invoke(new ItineraryPdf(), $relativePath);

        $this->assertSame(realpath(Storage::disk('public')->path($relativePath)), $resolvedPath);
    }
    public function test_billing_view_uses_the_current_invoice_payments_and_supplier_totals(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        $payment = QueryPayment::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'request_key' => (string) Str::uuid(),
            'amount_minor' => 4001, 'reference' => 'TX-CURRENT', 'method' => 'UPI',
            'paid_on' => now()->toDateString(), 'created_by' => $user->id,
        ]);
        $invoice->setRelation('payments', collect([$payment]));
        $query->setRelation('invoice', $invoice);

        $this->actingAs($user);
        $html = view('billing.billing', [
            'query' => $query,
            'billingPrice' => 100,
            'billingCurrency' => 'INR',
            'supplierTotals' => collect(['INR' => ['amount' => 2500, 'paid' => 1000]]),
            'paymentSchedules' => collect(),
            'hasPaymentGateway' => true,
        ])->render();

        $this->assertStringContainsString('₹ 100', $html);
        $this->assertStringContainsString('₹ 40.01', $html);
        $this->assertStringContainsString('₹ 59.99', $html);
        $this->assertStringContainsString('₹ 75', $html);
        $this->assertStringContainsString('TX-CURRENT', $html);
        $this->assertStringNotContainsString('12,000,000', $html);
        $this->assertStringContainsString('Convenience Fee', $html);
        $this->assertStringContainsString('Send Payment Plan To Mail', $html);
        $this->assertStringContainsString('View Invoice', $html);
    }
    public function test_billing_view_uses_permanent_delete_modal_for_payments(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        $payment = QueryPayment::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'request_key' => (string) Str::uuid(),
            'amount_minor' => 4001, 'reference' => 'TX-DELETE', 'method' => 'UPI',
            'paid_on' => now()->toDateString(), 'created_by' => $user->id,
        ]);
        $invoice->setRelation('payments', collect([$payment]));
        $query->setRelation('invoice', $invoice);
        $viewData = [
            'query' => $query,
            'billingPrice' => 100,
            'billingCurrency' => 'INR',
            'supplierTotals' => collect(),
            'paymentSchedules' => collect(),
            'hasPaymentGateway' => true,
        ];

        $this->actingAs($user);
        $html = view('billing.billing', $viewData)->render();
        $this->assertStringContainsString('/queries/'.$query->id.'/workflow/payments/'.$payment->id, $html);
        $this->assertStringContainsString('data-toggle="modal" data-target="#deletePaymentModal"', $html);
        $this->assertStringContainsString('id="deletePaymentReason"', $html);
        $this->assertStringContainsString('name="_method" value="DELETE"', $html);
        $this->assertStringContainsString('name="reason"', $html);
        $this->assertStringContainsString('This permanently deletes the payment record.', $html);
        $this->assertStringNotContainsString('window.prompt', $html);

        $payment->update(['voided_at' => now(), 'void_reason' => 'Duplicate']);
        $invoice->setRelation('payments', collect([$payment->fresh()]));
        $html = view('billing.billing', $viewData)->render();
        $this->assertStringContainsString('Voided', $html);
        $this->assertStringContainsString('/queries/'.$query->id.'/workflow/payments/'.$payment->id, $html);
    }
    public function test_billing_view_can_submit_an_invoice_for_the_current_query(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user);
        $query->setRelation('invoice', null);

        $this->actingAs($user);
        $html = view('billing.billing', [
            'query' => $query,
            'billingPrice' => 125.5,
            'billingCurrency' => 'INR',
            'supplierTotals' => collect(),
            'paymentSchedules' => collect(),
            'hasPaymentGateway' => true,
        ])->render();

        $this->assertStringContainsString('Generate Invoice', $html);
        $this->assertStringContainsString('/queries/'.$query->id.'/workflow/invoice', $html);
        $this->assertStringContainsString('name="amount" value="125.50"', $html);
        $this->assertStringContainsString('name="currency" value="INR"', $html);
        $this->assertStringContainsString('name="description" value="Invoice for query #'.$query->id.'"', $html);
        $this->assertStringNotContainsString('actionpage.php?action=genrateinvoice', $html);

        Itinerary::create(['name' => 'Accepted trip', 'queryId' => $query->id, 'status' => 1]);
        $this->post('/queries/'.$query->id.'/workflow/invoice', [
            'amount' => '125.50',
            'currency' => 'INR',
            'description' => 'Invoice for query #'.$query->id,
        ])->assertRedirect();
        $this->assertDatabaseHas('query_invoices', [
            'query_id' => $query->id,
            'amount_minor' => 12550,
            'currency' => 'INR',
        ]);
    }
    public function test_schedule_payment_button_opens_a_plan_form_with_available_balance(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        $schedule = QueryPaymentSchedule::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'amount_minor' => 2500,
            'convenience_fee_minor' => 0, 'due_on' => now()->addDay()->toDateString(),
            'remarks' => 'First installment', 'status' => 'pending', 'created_by' => $user->id,
        ]);
        $invoice->setRelation('payments', collect());
        $query->setRelation('invoice', $invoice);

        $this->actingAs($user);
        $html = view('billing.billing', [
            'query' => $query,
            'billingPrice' => 100,
            'billingCurrency' => 'INR',
            'supplierTotals' => collect(),
            'paymentSchedules' => collect([$schedule]),
            'paymentGatewayScheduleIds' => [],
            'hasPaymentGateway' => true,
        ])->render();

        $this->assertStringContainsString('data-target="#createPaymentPlanModal"', $html);
        $this->assertStringContainsString('/queries/'.$query->id.'/workflow/payment-schedules', $html);
        $this->assertStringContainsString('value="75.00"', $html);
        $this->assertStringContainsString('value="paid"', $html);
        $this->assertStringContainsString('Paid</option>', $html);
        $this->assertStringContainsString('<option value="pending" selected>Scheduled</option>', $html);
        $this->assertStringContainsString('Payment Type*', $html);
        $this->assertStringContainsString('name="receipt"', $html);
        $this->assertStringContainsString('Make Payment', $html);
        $this->assertStringContainsString('/workflow/payment-schedules/'.$schedule->id.'/pay', $html);
        $this->assertStringContainsString('data-target="#editPaymentScheduleModal"', $html);
        $this->assertStringContainsString('name="remarks"', $html);
        $this->assertStringContainsString('First installment', $html);
    }
    public function test_payment_schedules_can_be_created_updated_and_deleted_with_balance_limits(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        $this->actingAs($user);
        $url = '/queries/'.$query->id.'/workflow/payment-schedules';
        $data = ['amount' => '40.00', 'convenience_fee' => '2.50', 'due_on' => now()->addDay()->toDateString(), 'status' => 'pending', 'remarks' => 'First installment'];
        $this->post($url, $data)->assertRedirect();
        $schedule = QueryPaymentSchedule::firstOrFail();
        $this->assertSame(4000, (int) $schedule->amount_minor);
        $this->assertSame(250, (int) $schedule->convenience_fee_minor);
        $this->assertSame('pending', $schedule->status);
        $this->assertSame('First installment', $schedule->remarks);

        $this->post($url, array_replace($data, ['amount' => '60.01']))->assertSessionHasErrors('amount');
        $this->put($url.'/'.$schedule->id, array_replace($data, [
            'amount' => '35.00',
            'convenience_fee' => '1.25',
            'remarks' => 'Updated installment',
        ]))->assertRedirect();
        $this->assertSame(3500, (int) $schedule->fresh()->amount_minor);
        $this->assertSame(125, (int) $schedule->fresh()->convenience_fee_minor);
        $this->assertSame('Updated installment', $schedule->fresh()->remarks);
        $this->delete($url.'/'.$schedule->id)->assertRedirect();
        $this->assertDatabaseMissing('query_payment_schedules', ['id' => $schedule->id]);
    }
    public function test_scheduled_installment_can_be_paid_manually_and_receipt_is_linked(): void
    {
        Storage::fake('local');
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        $schedule = QueryPaymentSchedule::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'amount_minor' => 2500,
            'convenience_fee_minor' => 100, 'due_on' => now()->addDay()->toDateString(),
            'remarks' => 'Deposit', 'status' => 'pending', 'created_by' => $user->id,
        ]);
        $data = [
            'amount' => '25.00',
            'request_key' => (string) Str::uuid(),
            'method' => 'Cash',
            'paid_on' => now()->toDateString(),
            'remarks' => 'Received in person',
            'receipt' => UploadedFile::fake()->create('deposit.pdf', 10, 'application/pdf'),
        ];
        $url = '/queries/'.$query->id.'/workflow/payment-schedules/'.$schedule->id.'/pay';

        $this->actingAs($user)->post($url, $data)->assertRedirect();

        $payment = QueryPayment::firstOrFail();
        $this->assertSame('Cash payment', $payment->reference);
        $this->assertSame(2500, (int) $payment->amount_minor);
        $this->assertSame('paid', $schedule->fresh()->status);
        $this->assertSame($payment->id, $schedule->fresh()->query_payment_id);
        $this->assertSame(1, (int) $query->fresh()->statusId);
        Storage::disk('local')->assertExists($payment->receipt_path);
        $this->get('/queries/'.$query->id.'/workflow/payments/'.$payment->id.'/receipt')
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        unset($data['receipt']);
        $this->post($url, $data)->assertRedirect();
        $this->assertDatabaseCount('query_payments', 1);
        $this->post($url, array_replace($data, ['request_key' => (string) Str::uuid()]))->assertStatus(409);
    }
    public function test_scheduled_installment_with_a_payment_link_cannot_be_manually_paid(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        AppSetting::create(['country_code' => 91, 'group_name' => 'payment_gateway', 'key_name' => 'api_key', 'value' => 'test_key']);
        AppSetting::create(['country_code' => 91, 'group_name' => 'payment_gateway', 'key_name' => 'api_secret', 'value' => 'test_secret']);
        $schedule = QueryPaymentSchedule::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'amount_minor' => 2500,
            'convenience_fee_minor' => 0, 'due_on' => now()->addDay()->toDateString(),
            'status' => 'pending', 'created_by' => $user->id,
        ]);
        Http::fake(['https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_scheduled'], 200)]);

        $this->actingAs($user)
            ->post('/queries/'.$query->id.'/workflow/payment-schedules/'.$schedule->id.'/link')
            ->assertRedirect();
        $this->post('/queries/'.$query->id.'/workflow/payment-schedules/'.$schedule->id.'/pay', [
            'amount' => '25.00',
            'request_key' => (string) Str::uuid(),
            'method' => 'Cash',
            'paid_on' => now()->toDateString(),
        ])->assertStatus(409);

        $this->assertSame('pending', $schedule->fresh()->status);
        $this->assertDatabaseCount('query_payments', 0);
    }
    public function test_razorpay_link_is_tokenized_and_captured_payment_is_recorded_once(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        AppSetting::create(['country_code' => 91, 'group_name' => 'payment_gateway', 'key_name' => 'api_key', 'value' => 'test_key']);
        AppSetting::create(['country_code' => 91, 'group_name' => 'payment_gateway', 'key_name' => 'api_secret', 'value' => 'test_secret']);
        $schedule = QueryPaymentSchedule::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'amount_minor' => 10000,
            'convenience_fee_minor' => 500, 'due_on' => now()->addDay()->toDateString(), 'created_by' => $user->id,
        ]);
        Http::fake([
            'https://api.razorpay.com/v1/orders' => Http::response(['id' => 'order_test'], 200),
            'https://api.razorpay.com/v1/payments/pay_test' => Http::response([
                'order_id' => 'order_test', 'status' => 'captured', 'amount' => 10500, 'currency' => 'INR',
            ], 200),
        ]);

        $response = $this->actingAs($user)->post('/queries/'.$query->id.'/workflow/payment-schedules/'.$schedule->id.'/link');
        $response->assertRedirect()->assertSessionHas('payment_link');
        $schedule->refresh();
        $this->assertSame('order_test', $schedule->razorpay_order_id);
        $paymentUrl = $response->getSession()->get('payment_link');
        $token = \Illuminate\Support\Str::afterLast((string) $paymentUrl, '/payment/');
        $this->assertNotSame($token, $schedule->public_token_hash);
        $this->put('/queries/'.$query->id.'/workflow/payment-schedules/'.$schedule->id, [
            'amount' => '100.00', 'convenience_fee' => '0.00', 'due_on' => now()->addDay()->toDateString(),
        ])->assertStatus(409);
        $this->post('/queries/'.$query->id.'/workflow/payment-schedules/'.$schedule->id.'/link')->assertRedirect();
        Http::assertSentCount(1);
        $this->flushSession();
        $this->get('/payment/'.$token)->assertOk()->assertSee('Pay securely');

        $paymentId = 'pay_test';
        $signature = hash_hmac('sha256', 'order_test|'.$paymentId, 'test_secret');
        $callback = ['razorpay_payment_id' => $paymentId, 'razorpay_order_id' => 'order_test', 'razorpay_signature' => $signature];
        $this->post('/payment/'.$token.'/verify', $callback)->assertRedirect();
        $this->post('/payment/'.$token.'/verify', $callback)->assertRedirect();
        $this->assertDatabaseCount('query_payments', 1);
        $this->assertSame('paid', $schedule->fresh()->status);
        $this->assertSame(10000, (int) QueryPayment::first()->amount_minor);
        $this->assertSame(5, (int) $query->fresh()->statusId);
    }
    public function test_payment_plan_email_reports_missing_smtp_configuration(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        $schedule = QueryPaymentSchedule::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'amount_minor' => 1000,
            'due_on' => now()->addDay()->toDateString(), 'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->post('/queries/'.$query->id.'/workflow/payment-plan/email')
            ->assertRedirect()
            ->assertSessionHas('error', 'Payment plan email could not be sent. Check the SMTP settings and try again.');
        $this->post('/queries/'.$query->id.'/workflow/payment-schedules/'.$schedule->id.'/details')
            ->assertRedirect()
            ->assertSessionHas('error', 'Payment details email could not be sent. Check the SMTP settings and try again.');
    }
    public function test_manual_payment_delete_is_permanent_and_audited(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        Storage::fake('local');
        $receiptPath = 'payment-receipts/'.$query->id.'/receipt.pdf';
        Storage::disk('local')->put($receiptPath, 'test receipt');
        $payment = QueryPayment::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'request_key' => (string) Str::uuid(),
            'amount_minor' => 2500, 'reference' => 'TX-VOID', 'method' => 'Bank',
            'paid_on' => now()->toDateString(), 'receipt_path' => $receiptPath, 'created_by' => $user->id,
        ]);

        $this->actingAs($user)->delete('/queries/'.$query->id.'/workflow/payments/'.$payment->id, [
            'reason' => 'Duplicate payment entry',
        ])->assertRedirect();
        $this->assertDatabaseMissing('query_payments', ['id' => $payment->id]);
        Storage::disk('local')->assertMissing($receiptPath);
        $this->assertDatabaseHas('query_logs', [
            'query_id' => $query->id,
            'added_by' => $user->id,
            'log_type' => 'payment_deleted',
            'details' => 'Payment PAY-'.$payment->id.' deleted',
            'status_comment' => 'Duplicate payment entry',
        ]);
        $this->delete('/queries/'.$query->id.'/workflow/payments/'.$payment->id, [
            'reason' => 'Attempt delete again',
        ])->assertNotFound();
    }
    public function test_overpayment_and_negative_payment_are_rejected(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $this->invoiceFor($query, $user);
        $url = '/queries/'.$query->id.'/workflow/payments';
        $this->actingAs($user)->postJson($url, $this->paymentData((string) Str::uuid(), '100.01'))->assertUnprocessable();
        $this->postJson($url, $this->paymentData((string) Str::uuid(), '-1.00'))->assertUnprocessable();
        $this->assertDatabaseCount('query_payments', 0);
    }
    public function test_invoice_requires_accepted_proposal(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user);
        $this->actingAs($user)->postJson('/queries/'.$query->id.'/workflow/invoice', ['amount' => '100', 'currency' => 'INR', 'description' => 'Trip'])->assertUnprocessable();
        $this->assertDatabaseCount('query_invoices', 0);
    }
    public function test_invoice_print_page_renders_invoice_and_payment_details(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $invoice = $this->invoiceFor($query, $user);
        QueryPayment::create([
            'query_id' => $query->id, 'query_invoice_id' => $invoice->id, 'request_key' => (string) Str::uuid(),
            'amount_minor' => 2500, 'reference' => 'TX-PRINT', 'method' => 'Bank',
            'paid_on' => now()->toDateString(), 'created_by' => $user->id,
        ]);

        $this->actingAs($user)
            ->get('/queries/'.$query->id.'/workflow/invoice/print')
            ->assertOk()
            ->assertSee('Invoice INV-'.$invoice->id)
            ->assertSee('Agreed total')
            ->assertSee('TX-PRINT')
            ->assertSee('INR 25.00')
            ->assertSee('Outstanding: INR 75.00');
    }
    public function test_invoice_modal_uses_current_invoice_and_customer_data(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user); $this->invoiceFor($query, $user);
        AppSetting::create([
            'country_code' => config('crm.default_country_code'),
            'group_name' => 'organisation',
            'key_name' => 'organisation_name',
            'value' => 'Test Travel Company',
        ]);

        $this->actingAs($user)
            ->get('/invoice/'.$query->id)
            ->assertOk()
            ->assertSee('Test Travel Company')
            ->assertSee('Test Customer')
            ->assertSee('customer@example.test')
            ->assertSee('Agreed total')
            ->assertSee('INV-1')
            ->assertSee('INR 100.00')
            ->assertDontSee('Mr. Nandu Sai')
            ->assertDontSee('FF/26-27/37');
    }
    public function test_invoice_and_history_roll_back_together(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user);
        Itinerary::create(['name' => 'Trip', 'queryId' => $query->id, 'status' => 1]);
        QueryLog::creating(function () { throw new \RuntimeException('Simulated history failure'); });
        $this->actingAs($user)->postJson('/queries/'.$query->id.'/workflow/invoice', ['amount' => '100', 'currency' => 'INR', 'description' => 'Trip'])->assertStatus(500);
        $this->assertDatabaseCount('query_invoices', 0);
    }
    public function test_acceptance_deletes_other_hotel_options_and_preserves_archived_proposals(): void
    {
        $user = $this->staff(); $query = $this->queryFor($user);
        $proposal = Itinerary::create(['name' => 'Trip', 'queryId' => $query->id, 'status' => 0]);
        $archived = Itinerary::create(['name' => 'Archived', 'queryId' => $query->id, 'status' => 3]);
        $package = DB::table('packages')->insertGetId(['itinerary_id' => $proposal->id]);
        $selectedItem = null;
        $alternativeItem = null;
        foreach ([1, 2] as $option) {
            $item = DB::table('package_day_items')->insertGetId(['package_id' => $package, 'type' => 'accommodation']);
            if ($option === 1) {
                $selectedItem = $item;
            } else {
                $alternativeItem = $item;
            }
            DB::table('package_day_item_hotels')->insert(['package_day_item_id' => $item, 'hotel_options' => $option]);
        }
        $otherItem = DB::table('package_day_items')->insertGetId(['package_id' => $package, 'type' => 'activity']);

        $this->actingAs($user)->postJson('/itineraries/'.$proposal->id.'/accept', ['hotel_options' => 1])->assertOk();
        $this->assertDatabaseCount('package_day_item_hotels', 1);
        $this->assertDatabaseHas('package_day_item_hotels', ['package_day_item_id' => $selectedItem, 'hotel_options' => 1]);
        $this->assertDatabaseMissing('package_day_items', ['id' => $alternativeItem]);
        $this->assertDatabaseHas('package_day_items', ['id' => $otherItem, 'type' => 'activity']);
        $this->assertSame(1, (int) $proposal->fresh()->accepted_hotel_option);
        $this->assertSame(3, (int) $archived->fresh()->status);
        $this->assertSame(5, (int) $query->fresh()->statusId);
    }
}
