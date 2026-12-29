<?php

use App\Http\Controllers\ActivityController;
use App\Http\Controllers\ActivityRateController;
use App\Http\Controllers\AutomationController;
use App\Http\Controllers\BranchMasterController;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\CurrencyExchangeMasterController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DayItineraryMasterController;
use App\Http\Controllers\DestinationController;
use App\Http\Controllers\EmailLogController;
use App\Http\Controllers\HotelController;
use App\Http\Controllers\HotelRateController;
use App\Http\Controllers\HotelRoomTypeController;
use App\Http\Controllers\ItineraryController;
use App\Http\Controllers\ItineraryPdf;
use App\Http\Controllers\ItineraryPriceController;
use App\Http\Controllers\LeadController;
use App\Http\Controllers\LeadSourceController;
use App\Http\Controllers\MealPlanMasterController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\PackageController;
use App\Http\Controllers\PackageCommentController;
use App\Http\Controllers\PackageDaysItemController;
use App\Http\Controllers\PackageThemeController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\QueryController;
use App\Http\Controllers\QueryGuestController;
use App\Http\Controllers\QueryLogController;
use App\Http\Controllers\QueryMailController;
use App\Http\Controllers\QueryTaskController;
use App\Http\Controllers\QuotationController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\ShareItineraryController;
use App\Http\Controllers\SmtpSettingController;
use App\Http\Controllers\StaffController;
use App\Http\Controllers\SupplierController;
use App\Http\Controllers\TransferMasterController;
use App\Http\Controllers\TransferMasterRateListController;
use App\Http\Controllers\WeatherSettingController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\BillController;
use App\Http\Controllers\NoteBookMasterController;
use App\Http\Controllers\FlyerProjectController;
use App\Http\Controllers\CampaignController;
use App\Http\Controllers\ClientGroupController;
use App\Http\Controllers\MarketingDashboardController;
use App\Http\Controllers\EmailTemplateController;
use App\Http\Controllers\LandingPageController;
use App\Http\Controllers\PackageTipsController;

Route::get('/shared-itinerary/{token}', [ShareItineraryController::class, 'publicShow'])
    ->middleware('throttle:60,1')
    ->name('itinerary-share.public');

if (! function_exists('permissionResource')) {
    function permissionResource($uri, $controller, $module)
    {
        Route::get($uri, [$controller, 'index'])
            ->middleware("module.permission:$module,view")
            ->name("$uri.index");

        Route::get("$uri/create", [$controller, 'create'])
            ->middleware("module.permission:$module,add")
            ->name("$uri.create");

        Route::post($uri, [$controller, 'store'])
            ->middleware("module.permission:$module,add")
            ->name("$uri.store");

        Route::get("$uri/{id}", [$controller, 'show'])
            ->middleware("module.permission:$module,view")
            ->name("$uri.show");

        Route::get("$uri/{id}/edit", [$controller, 'edit'])
            ->middleware("module.permission:$module,edit")
            ->name("$uri.edit");

        Route::put("$uri/{id}", [$controller, 'update'])
            ->middleware("module.permission:$module,edit")
            ->name("$uri.update");

        Route::delete("$uri/{id}", [$controller, 'destroy'])
            ->middleware("module.permission:$module,delete")
            ->name("$uri.destroy");
    }
}

Route::get('/', function () {
    return auth()->check()
        ? redirect()->route('dashboard')
        : redirect()->route('login');
});

Route::middleware(['auth', 'verified', 'restrict.ip'])->group(function () {

    // Route::get('/dashboard', function () {
    //     return view('dashboard');
    // })->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])
        ->middleware('auth')
        ->name('dashboard');
    Route::get('/marketing-dashboard', [MarketingDashboardController::class, 'index'])
        ->name('marketing-dashboard');
    Route::get('campaigns', [CampaignController::class,'index'])->name('campaigns');
    Route::get('/client-group', [ClientGroupController::class, 'index'])->name('client-group');
    Route::get('/mail-template', [EmailTemplateController::class, 'index'])->name('mail-template');
    Route::resource('landing-page', LandingPageController::class)
        ->only(['index', 'create', 'store', 'edit', 'update']);


    Route::get('/flyer-designer', [FlyerProjectController::class, 'designerIndex'])
        ->name('flyer-designer.index');
    Route::get('/flyer-designer/projects', [FlyerProjectController::class, 'designerProjects'])
        ->name('flyer-designer.projects');
    Route::post('/flyer-designer/projects', [FlyerProjectController::class, 'createDesignerProject'])
        ->name('flyer-designer.projects.store');
    Route::delete('/flyer-designer/projects/{flyerProject}', [FlyerProjectController::class, 'deleteDesignerProject'])
        ->name('flyer-designer.projects.destroy');

    Route::get('itineraries/insert', [ItineraryController::class, 'insertItinerary'])
        ->name('itineraries.insert');

    Route::post('itineraries/insert/{itinerary}', [ItineraryController::class, 'insertToQuery'])
        ->name('itineraries.insert.to.query');

    Route::get('/queries/export', [QueryController::class, 'export'])
        ->middleware('module.permission:Query,view')
        ->name('queries.export');
    permissionResource('queries', QueryController::class, 'Query');
    permissionResource('clients', ClientController::class, 'Client');
    Route::get('package-query/{id}/convert', [LeadController::class, 'convertToQuery'])
        ->middleware('module.permission:PackageQuery,edit')
        ->name('package-query.convert');

    permissionResource('package-query', LeadController::class, 'PackageQuery');
    permissionResource('itineraries', ItineraryController::class, 'Itinerary');
    permissionResource('hotels', HotelController::class, 'Hotel');
    permissionResource('room-type', HotelRoomTypeController::class, 'RoomType');
    permissionResource('activities', ActivityController::class, 'Activity');
    permissionResource('transfers', TransferMasterController::class, 'Transfer');
    permissionResource('suppliers', SupplierController::class, 'Supplier');
    // permissionResource('itineraries-price', ItineraryPriceController::class, 'ItineraryPrice');

    // Route::get('itineraries-price/{id}', [ItineraryPriceController::class, 'index'])
    // ->name('itineraries-price.index');

    // Route::get('/itineraries-final/{id}', [ItineraryController::class, 'finalItinerary'])
    //     ->name('itineraries.final')
    //     ->middleware('module.permission:itineraries-final,view');
    Route::get('/online-users', [StaffController::class, 'onlineUsers'])->name('online-users');

    Route::get('/get-activities-by-destination/{destination_id}', [ActivityController::class, 'getByDestination'])
        ->name('activities.by.destination');

    Route::get('/itineraries/{id}', [ItineraryController::class, 'show'])
        ->name('itineraries.show');

    Route::post('/itineraries/{itinerary}/images', [ItineraryController::class, 'uploadImages'])
        ->middleware('module.permission:Itinerary,edit')
        ->name('itineraries.images.store');

    Route::post('/itineraries/{itinerary}/images/{mediaId}/cover', [ItineraryController::class, 'selectCoverImage'])
        ->middleware('module.permission:Itinerary,edit')
        ->name('itineraries.images.cover');

    Route::post('/itineraries/{itinerary}/day-items/{packageDayItemId}/image', [ItineraryController::class, 'selectDayItemImage'])
        ->middleware('module.permission:Itinerary,edit')
        ->name('itineraries.day-items.image');

    Route::get('/itineraries-price/{id}', [ItineraryPriceController::class, 'index'])
        ->name('itineraries-price.index');

    Route::post('/itineraries-price/{id}/billing', [ItineraryPriceController::class, 'updateBilling'])
        ->middleware('module.permission:Itinerary,edit')
        ->name('itineraries-price.billing.update');

    Route::post('/itineraries-price/{id}/markup', [ItineraryPriceController::class, 'updateMarkup'])
        ->middleware('module.permission:Itinerary,edit')
        ->name('itineraries-price.markup.update');

    Route::get('/pricing/{item}/edit', [ItineraryPriceController::class, 'edit'])
        ->name('pricing.edit');

    Route::post('/pricing/{item}/update', [ItineraryPriceController::class, 'updatePricing'])
        ->name('pricing.update');

    Route::get('/itineraries-final/{id}', [ItineraryController::class, 'finalItinerary'])
        ->name('itineraries.final');

    Route::post('/package-comments', [PackageCommentController::class, 'store'])
        ->name('package-comments.store');

    Route::post('/queries/assign-user', [QueryController::class, 'assignUser'])
        ->name('queries.assign-user');
    Route::post('/queries/bulk-assign-user', [QueryController::class, 'bulkAssignUser'])
        ->name('queries.bulk-assign-user');
    Route::post('/queries/{queryId}/supplier-communication', [QueryMailController::class, 'sendSupplierCommunication'])
        ->middleware('module.permission:Supplier,add')
        ->middleware('throttle:10,1')
        ->name('queries.supplier-communication.send');
    Route::post('/query/add-note', [QueryController::class, 'addNote'])
        ->name('query.addNote');

    Route::post('/query-logs', [QueryLogController::class, 'store'])
        ->name('query_logs.store');

    Route::get('/leads/create', [LeadController::class, 'create'])->name('leads.create');
    Route::post('/leads', [LeadController::class, 'store'])->name('leads.store');

    Route::resource('query-guests', QueryGuestController::class)
        ->middleware('module.permission:Guest,view');

    Route::resource('query-tasks', QueryTaskController::class)
        ->middleware('module.permission:Task,view');

    Route::resource('itinery-setup', PackageController::class);

    Route::get('/check-reminders', [QueryTaskController::class, 'checkReminders'])
        ->middleware('module.permission:Task,view');

    Route::post('/task-done/{id}', [QueryTaskController::class, 'markDone'])
        ->middleware('module.permission:Task,edit');

    Route::get('/itinerary/day-details', [ItineraryController::class, 'getDayDetails'])
        ->middleware('module.permission:Itinerary,view')
        ->name('itinerary.day.details');

    Route::get( '/itinerary/package-terms', [PackageTipsController::class, 'index'] )->name('itinerary.package-terms');
    Route::get('/package-terms/{id}/edit', [PackageTipsController::class, 'edit'] )->name('package-tips.edit');
    Route::put('/package-terms/{id}', [PackageTipsController::class, 'update'] )->name('package-tips.update');
    Route::delete('/package-terms/{id}', [PackageTipsController::class, 'destroy'] )->name('package-tips.destroy');

    Route::get('/itinerary/acccomodation', [ItineraryController::class, 'createAccomodation'])
        ->middleware('module.permission:Itinerary,edit')
        ->name('itinerary.day.accomodation');

    Route::post('/itinerary/store-acccomodation', [ItineraryController::class, 'storeAccomodation'])
        ->middleware('module.permission:Itinerary,edit')
        ->name('itinerary.storeaccomodation');

    Route::get('/load-hotels', [ItineraryController::class, 'loadHotels'])->name('load.hotels')
        ->middleware('module.permission:Itinerary,view');

    Route::get('/load-hotel-data', [ItineraryController::class, 'loadHotelData'])->name('load.hotel.data')
        ->middleware('module.permission:Itinerary,view');
    Route::get('/load-meal-plans', [HotelController::class, 'loadMealPlans'])
        ->name('load.meal.plans');

    Route::post('/itineraries/{id}/duplicate', [ItineraryController::class, 'duplicate'])
        ->name('itineraries.duplicate');

    Route::get('/itineraries/{itinerary}/share', [ItineraryController::class, 'share'])
        ->name('itineraries.share');

    Route::post('/itineraries/{id}/archive', [ItineraryController::class, 'archive'])
        ->name('itineraries.archive');

    Route::post('/itineraries/{itinerary}/unarchive', [ItineraryController::class, 'unarchive'])
        ->name('itineraries.unarchive');

    Route::post('/itineraries/{id}/accept', [ItineraryController::class, 'markAccepted'])->name('itineraries.accept');

    Route::post('/queries/{id}/change-status', [QueryController::class, 'changeStatus'])
        ->name('queries.change-status');

    Route::get('/transfers-list', [TransferMasterController::class, 'getalltransfer'])->name('transfers.list');

    Route::get('/view-quotation/{id}', [QuotationController::class, 'show'])->name('view.quotation');

    Route::resource('hotels-rates', HotelRateController::class)
        ->middleware('module.permission:Hotel,edit');

    Route::get('/get-hotels/{destination}', [HotelController::class, 'getHotels'])
        ->middleware('module.permission:Hotel,view');

    Route::resource('activities-rates', ActivityRateController::class)
        ->middleware('module.permission:Activity,edit');

    Route::resource('destinations', DestinationController::class)
        ->middleware('module.permission:Itinerary,view');

    Route::resource('package-days-items', PackageDaysItemController::class)
        ->middleware('module.permission:Itinerary,edit');

    Route::get('/get-master-data', [PackageDaysItemController::class, 'getMasterData'])
        ->middleware('module.permission:Itinerary,view');

    Route::resource('transfer-rate-list', TransferMasterRateListController::class)
        ->middleware('module.permission:Transfer,edit');

    Route::resource('meal-plan-master', MealPlanMasterController::class)
        ->middleware('module.permission:MealPlan,view');

    Route::resource('day-itinerary-master', DayItineraryMasterController::class)
        ->middleware('module.permission:Itinerary,view');

    Route::resource('lead-source', LeadSourceController::class)
        ->middleware('module.permission:Query,edit');

    Route::resource('package-theme', PackageThemeController::class)
        ->middleware('module.permission:Itinerary,edit');

    Route::resource('weather-setting', WeatherSettingController::class);
    Route::get('weather-setting/{id}/weather', [WeatherSettingController::class, 'fetchWeather'])
        ->name('weather-setting.weather');
    Route::post('weather-setting/{id}/refresh', [WeatherSettingController::class, 'refreshWeather'])
        ->name('weather-setting.refresh');

    Route::resource('currency-exchange', CurrencyExchangeMasterController::class);
    // Route::get('itinerary-pdf/{id}', [ItineraryPdf::class, 'create']) ->name('itinerary-pdf.create');
    // Route::get('itinerary-pdf/{id}', [ItineraryPdf::class, 'show']) ->name('itinerary-pdf.show');

    Route::get('itinerary-pdf/create/{id}', [ItineraryPdf::class, 'create'])->name('itinerary-pdf.create');
    Route::get('itinerary-pdf/{id}', [ItineraryPdf::class, 'show'])->name('itinerary-pdf.show');

    Route::get('itinerary-share/create/{id}', [ShareItineraryController::class, 'create'])
        ->middleware('module.permission:Itinerary,view')
        ->name('itinerary-share.create');
    Route::post('itinerary-share/{id}', [ShareItineraryController::class, 'updateSharing'])
        ->middleware('module.permission:Itinerary,edit')
        ->name('itinerary-share.update');

    Route::middleware(['auth', 'admin.only'])->group(function () {
        Route::resource('settings', SettingController::class);
        Route::get('/organisation/settings', [SettingController::class, 'createOrganization'])
            ->name('settings.createorganization');
        Route::post('/organisation/settings', [SettingController::class, 'saveOrganisation'])
            ->name('settings.organisation.save');
        Route::post('/default/settings', [SettingController::class, 'saveDefault'])
            ->name('settings.default.save');
        Route::post('/payment-gateway/settings', [SettingController::class, 'savePaymentGateway'])
            ->name('settings.payment.save');
        Route::post('/package-inclusions/settings', [SettingController::class, 'savePackageInclusions'])
            ->name('settings.package-inclusions.save');
        Route::resource('staff', StaffController::class);
        Route::resource('roles', RoleController::class);
        Route::resource('branch-master', BranchMasterController::class);
        Route::resource('automation', AutomationController::class);
        Route::resource('smtp-setting', SmtpSettingController::class);
    });


    Route::get( '/itineraries/by-destination', [ItineraryController::class, 'getItineryByDestination'] );
    // Route::get('/settings/organisation', [SettingController::class, 'createOrganization'])
    // ->name('settings.createorganization');

    // Route::post('/settings/organisation', [SettingController::class, 'saveOrganisation'])
    // ->name('settings.organisation.save');

    // Route::post('/settings/default', [SettingController::class, 'saveDefault'])
    //     ->name('settings.default.save');

    // Route::post('/settings/payment-gateway', [SettingController::class, 'savePaymentGateway'])
    //     ->name('settings.payment.save');
    // Route::post('/settings/package-inclusions', [SettingController::class, 'savePackageInclusions'])
    //     ->name('settings.package-inclusions.save');

    Route::get('/notifications/unread-count', [NotificationController::class, 'unreadCount']);
    Route::get('/notifications/latest', [NotificationController::class, 'latest']);
    Route::post('/notifications/{id}/mark-read', [NotificationController::class, 'markRead']);

    Route::get('/invoice/{id}', [BillController::class, 'show'])->name('invoice.show');
    Route::get('/payment-link/{id}', [BillController::class, 'send_payment_link_to_mail'])->name('payment-link.send');
    Route::get('/schedule-payment/{id}', [BillController::class, 'edit'])->name('schedule-payment.edit');
    Route::prefix('billing')->name('billing.')->group(function () {

        Route::post('/payments', [BillController::class, 'store'])
            ->name('payments.store');

        Route::put('/payments/{id}', [BillController::class, 'update'])
            ->name('payments.update');

        Route::delete('/payments/{id}', [BillController::class, 'destroy'])
            ->name('payments.destroy');

    });

    Route::get('/notebook', [NoteBookMasterController::class, 'index'])->name('notebook.index');
    Route::post('/notebook', [NoteBookMasterController::class, 'store'])->name('notebook.store');
    Route::put('/notebook/{id}', [NoteBookMasterController::class, 'update'])->name('notebook.update');
    Route::delete('/notebook/{id}', [NoteBookMasterController::class, 'destroy'])->name('notebook.destroy');

    Route::get('/test-broadcast', function () {
        $notification = (object) [
            'id' => 999,
            'lead_id' => 123,
            'type' => 'lead',
            'title' => 'Test Lead',
            'message' => 'This is test notification',
            'data' => [],
        ];

        event(new \App\Events\LeadNotificationCreated($notification, auth()->id()));

        return 'sent';
    });
});

Route::get('/landing-page/{slug}', [LandingPageController::class, 'showPublic'])
    ->name('landing-page.public');
Route::get('/landing-page/{slug}/packages/{itineraryId}/preview', [ShareItineraryController::class, 'publicLandingPagePreview'])
    ->name('landing-page.package-preview');
Route::post('/landing-page/{slug}/enquiries', [LandingPageController::class, 'storePublicEnquiry'])
    ->middleware('throttle:10,1')
    ->name('landing-page.enquiries.store');

Route::middleware('auth')->group(function () {
    Route::resource('email-logs', EmailLogController::class)->only(['index', 'show', 'destroy']);
    Route::resource('compose-email', QueryMailController::class);
});

Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    Route::post('/my-profile/password', [ProfileController::class, 'passwordUpdate'])
        ->name('profile.password.update');
});

require __DIR__.'/auth.php';
require __DIR__.'/report.php';
require __DIR__.'/query-workflow.php';
require __DIR__.'/admin-website.php';
require __DIR__.'/company-expenses.php';
