<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use Illuminate\Database\Eloquent\ModelNotFoundException;
use App\Models\Package;
use App\Models\AppSetting;
use App\Models\Query;
use App\Models\QueryStatus;
use App\Models\Supplier;
use App\Models\User;
use App\Models\Destination;
use App\Models\LeadSource;
use App\Models\Itinerary;
use App\Models\PackageDayItem;
use App\Models\QueryNote;
use App\Models\QueryLog;
use Carbon\Carbon;
use App\Services\ItineraryPricingService;
use App\Services\QueryAccess;
use Exception;


class QueryController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        try {

            $loginUser = Auth::user();
            $queryBuilder = Query::with(['status', 'itineraries']);

            if ($loginUser->role_id == 1 || $loginUser->show_query_status == 2) {
                // show all query
                } elseif ($loginUser->show_query_status == 0) {
                    $queryBuilder->where('assignTo', $loginUser->id);
                } elseif ($loginUser->show_query_status == 1) {
                    $queryBuilder->where('statusId', 5);
            }

            if ($request->filled('statusId')) {
                $queryBuilder->where('statusId', $request->statusId);
            }

            if ($request->filled('startDate')) {
                try {
                    $startDate = Carbon::parse($request->startDate);
                    $queryBuilder->whereDate('startDate', '>=', $startDate->format('Y-m-d'));
                } catch (Exception $e) {
                    // Ignore an invalid date filter.
                }
            }

            if ($request->filled('endDate')) {
                try {
                    $endDate = Carbon::parse($request->endDate);
                    $queryBuilder->whereDate('startDate', '<=', $endDate->format('Y-m-d'));
                } catch (Exception $e) {
                    // Ignore an invalid date filter.
                }
            }

            if ($request->filled('searchcity')) {
                $queryBuilder->where('destination', $request->searchcity);
            }

            if ($request->filled('searchusers')) {
                $queryBuilder->where('assignTo', $request->searchusers);
            }

            if ($request->filled('searchsource')) {
                $queryBuilder->where('leadSource', $request->searchsource);
            }

            if ($request->filled('keyword')) {
                $keyword = trim($request->keyword);
                $queryBuilder->where(function ($query) use ($keyword) {
                    $query->where('submitName', 'like', '%' . $keyword . '%')
                        ->orWhere('name', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%')
                        ->orWhere('mobile', 'like', '%' . $keyword . '%');

                    if (ctype_digit($keyword)) {
                        $query->orWhere('id', (int) $keyword);
                    }
                });
            }

            $queries = $queryBuilder
                ->latest()
                ->paginate(10);

            $queries->appends($request->all());

            $countQuery = Query::query();

            if ($loginUser->role_id == 1 || $loginUser->show_query_status == 2) {
                // show all query
            } elseif ($loginUser->show_query_status == 0) {
                $countQuery->where('assignTo', $loginUser->id);
            } elseif ($loginUser->show_query_status == 1) {
               $countQuery->where('statusId', 5);
            }

            if ($request->filled('startDate')) {
                try {
                    $startDate = Carbon::parse($request->startDate);
                    $countQuery->whereDate('startDate', '>=', $startDate->format('Y-m-d'));
                } catch (Exception $e) {
                    // Ignore an invalid date filter.
                }
            }

            if ($request->filled('endDate')) {
                try {
                    $endDate = Carbon::parse($request->endDate);
                    $countQuery->whereDate('startDate', '<=', $endDate->format('Y-m-d'));
                } catch (Exception $e) {
                    // Ignore an invalid date filter.
                }
            }

            if ($request->filled('searchcity')) {
                $countQuery->where('destination', $request->searchcity);
            }

            if ($request->filled('searchusers')) {
                $countQuery->where('assignTo', $request->searchusers);
            }

            if ($request->filled('searchsource')) {
                $countQuery->where('leadSource', $request->searchsource);
            }

            if ($request->filled('keyword')) {
                $keyword = trim($request->keyword);
                $countQuery->where(function ($query) use ($keyword) {
                    $query->where('submitName', 'like', '%' . $keyword . '%')
                        ->orWhere('name', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%')
                        ->orWhere('mobile', 'like', '%' . $keyword . '%');

                    if (ctype_digit($keyword)) {
                        $query->orWhere('id', (int) $keyword);
                    }
                });
            }

            $totalQueries = (clone $countQuery)->count();

            $statuses = QueryStatus::where('is_active', 1)
                ->orderBy('sort_order')
                ->get();

            $statusCounts = (clone $countQuery)
                ->selectRaw('statusId, COUNT(*) as total')
                ->groupBy('statusId')
                ->pluck('total', 'statusId');

            if ($loginUser->role_id == 3) {
                $users = User::where('id', $loginUser->id)
                    ->where('status', 1)
                    ->get(['id', 'name']);
            } else {
                $users = User::where('status', 1)
                    ->orderBy('name')
                    ->get(['id', 'name']);
            }

            $destinations = Destination::where('status', 1)
                ->orderBy('name')
                ->get(['id', 'name']);

            $leadSources = LeadSource::where('status', 1)
                ->orderBy('name')
                ->get(['id', 'name']);

            return view('queries.index', compact(
                'queries',
                'statuses',
                'statusCounts',
                'totalQueries',
                'users',
                'destinations',
                'leadSources'
            ));
        } catch (Exception $e) {

            Log::error('Error fetching queries: ' . $e->getMessage());

            return view('queries.index', [
                'queries' => collect(),
                'statuses' => collect(),
                'statusCounts' => collect(),
                'totalQueries' => 0,
                'users' => collect(),
                'destinations' => collect(),
                'leadSources' => collect(),
                'error' => 'Unable to fetch queries at this time.'
            ]);
        }
    }

    public function export(Request $request)
    {
        $user = Auth::user();
        $queries = Query::with(['status', 'originCity', 'destinationCity', 'assignedUser']);

        if ($user->role_id != 1 && $user->show_query_status != 2) {
            if ($user->show_query_status == 0) {
                $queries->where('assignTo', $user->id);
            } elseif ($user->show_query_status == 1) {
                $queries->where('statusId', 5);
            }
        }

        if ($request->filled('statusId')) {
            $queries->where('statusId', $request->statusId);
        }

        foreach (['startDate' => '>=', 'endDate' => '<='] as $dateFilter => $operator) {
            if ($request->filled($dateFilter)) {
                try {
                    $date = Carbon::parse($request->input($dateFilter));
                    $queries->whereDate('startDate', $operator, $date->toDateString());
                } catch (Exception $e) {
                    // Ignore an invalid date filter, as the listing does.
                }
            }
        }

        if ($request->filled('searchcity')) {
            $queries->where('destination', $request->searchcity);
        }

        if ($request->filled('searchusers')) {
            $queries->where('assignTo', $request->searchusers);
        }

        if ($request->filled('searchsource')) {
            $queries->where('leadSource', $request->searchsource);
        }

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);
            $queries->where(function ($query) use ($keyword) {
                $query->where('submitName', 'like', '%' . $keyword . '%')
                    ->orWhere('name', 'like', '%' . $keyword . '%')
                    ->orWhere('email', 'like', '%' . $keyword . '%')
                    ->orWhere('mobile', 'like', '%' . $keyword . '%');

                if (ctype_digit($keyword)) {
                    $query->orWhere('id', (int) $keyword);
                }
            });
        }

        return response()->streamDownload(function () use ($queries) {
            $handle = fopen('php://output', 'w');
            fputcsv($handle, [
                'Query ID', 'Client', 'Submitted By', 'Email', 'Mobile', 'Origin',
                'Destination', 'Start Date', 'End Date', 'Adults', 'Children',
                'Infants', 'Lead Source', 'Assigned To', 'Status', 'Details',
            ]);

            $queries->orderBy('id')->chunk(500, function ($batch) use ($handle) {
                foreach ($batch as $query) {
                    fputcsv($handle, [
                        $query->id,
                        $query->name,
                        $query->submitName,
                        $query->email,
                        $query->mobile,
                        $query->originCity->name ?? '',
                        $query->destinationCity->name ?? '',
                        $query->startDate,
                        $query->endDate,
                        $query->adult,
                        $query->child,
                        $query->infant,
                        $query->leadSource,
                        $query->assignedUser->name ?? '',
                        $query->status->name ?? '',
                        $query->details,
                    ]);
                }
            });

            fclose($handle);
        }, 'queries-' . now()->format('Y-m-d') . '.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    // public function index(Request $request)
    // {
    //     try {

    //         $loginUser = Auth::user();

    //         $queryBuilder = Query::with(['status', 'itineraries']);

    //         if ($request->filled('statusId')) {
    //             $queryBuilder->where('statusId', $request->statusId);
    //         }

    //         $queries = $queryBuilder
    //             ->latest()
    //             ->paginate(10);

    //         $queries->appends($request->all());

    //         $totalQueries = Query::count();

    //         $statuses = QueryStatus::where('is_active', 1)
    //             ->orderBy('sort_order')
    //             ->get();

    //         $statusCounts = Query::selectRaw('statusId, COUNT(*) as total')
    //             ->groupBy('statusId')
    //             ->pluck('total', 'statusId');

    //         if ($loginUser->role_id == 3) {
    //             $users = User::where('id', $loginUser->id)
    //                 ->where('status', 1)
    //                 ->get(['id', 'name']);
    //         } else {
    //             $users = User::where('status', 1)
    //                 ->orderBy('name')
    //                 ->get(['id', 'name']);
    //         }

    //         return view('queries.index', compact(
    //             'queries',
    //             'statuses',
    //             'statusCounts',
    //             'totalQueries',
    //             'users'
    //         ));
    //     } catch (Exception $e) {

    //         Log::error('Error fetching queries: ' . $e->getMessage());

    //         return view('queries.index', [
    //             'queries' => collect(),
    //             'statuses' => collect(),
    //             'statusCounts' => collect(),
    //             'totalQueries' => 0,
    //             'users' => collect(),
    //             'error' => 'Unable to fetch queries at this time.'
    //         ]);
    //     }
    // }
    // public function index(Request $request)
    // {
    //     try {

    //         $queryBuilder = Query::with('status');

    //         if ($request->filled('statusId')) {
    //             $queryBuilder->where('statusId', $request->statusId);
    //         }

    //         $queries = $queryBuilder
    //             ->latest()
    //             ->paginate(10);

    //         $queries->appends($request->all());

    //         $totalQueries = Query::count();

    //         $statuses = QueryStatus::where('is_active', 1)
    //             ->orderBy('sort_order')
    //             ->get();

    //         $statusCounts = Query::selectRaw('statusId, COUNT(*) as total')
    //             ->groupBy('statusId')
    //             ->pluck('total', 'statusId');

    //         return view('queries.index', compact(
    //             'queries',
    //             'statuses',
    //             'statusCounts',
    //             'totalQueries'
    //         ));
    //     } catch (Exception $e) {

    //         Log::error('Error fetching queries: ' . $e->getMessage());

    //         return view('queries.index', [
    //             'queries' => collect(),
    //             'statuses' => collect(),
    //             'statusCounts' => collect(),
    //             'totalQueries' => 0,
    //             'error' => 'Unable to fetch queries at this time.'
    //         ]);
    //     }
    // }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        return view('queries.add-query');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'mobile' => 'required|digits:10',
                'email' => 'required|email',
                'submitName' => 'nullable|string|max:255',
                'name' => 'required|string|max:255',
                'querytype' => 'required|string|max:100',
                'travelMonth' => 'nullable|string|max:50',
                'origin' => 'required|string|max:100',
                'destination' => 'required|string|max:100',
                'adult' => 'required|integer|min:1',
                'child' => 'nullable|integer|min:0',
                'infant' => 'nullable|integer|min:0',
                'leadSource' => 'nullable|string|max:100',
                'priorityStatus' => 'nullable|integer',
                'assignTo' => 'nullable|string|max:100',
                'serviceId' => 'nullable|string|max:100',
                'details' => 'nullable|string',
                'startDate' => 'required|date',
                'endDate' => 'required|date',
            ]);
            $validated['created_by'] = auth()->id();
            $validated['startDate'] = Carbon::parse($request->startDate)->format('Y-m-d');
            $validated['endDate'] = Carbon::parse($request->endDate)->format('Y-m-d');

            $query = Query::create($validated);
            return response()->json([
                'status' => true,
                'message' => 'Query created successfully',
                'data' => $query
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $ve->errors()
            ], 422);
        } catch (\Exception $e) {
            return response()->json([
                'status' => false,
                'message' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(Request $request, $id)
    {
        try {
            $tab = $request->query('tab', 'details');
            $status = $request->query('status', 'active');

            $allowedTabs = [
                'details',
                'proposals',
                'mails',
                'followups',
                'suppliers-communication',
                'post-sales-supplier',
                'voucher',
                'billing',
                'guest-documents',
                'history',
            ];

            if (! in_array($tab, $allowedTabs)) {
                $tab = 'details';
            }

            $query = QueryAccess::scope(Query::with([
                'status',
                'notes.author',
                'itineraries' => function ($q) use ($status) {
                    $q->with('addedBy');

                    if ((string) $status === '3') {
                        $q->where('status', 3);
                    } else {
                        $q->whereIn('status', [0, 1, 2]);
                    }

                    $q->latest();
                },
            ]), auth()->user())->findOrFail($id);

            if ($tab === 'guest-documents') {
                $query->load('guests.documents');
            }

            if ($tab === 'history') {
                $query->load('history.author');
            }

            if ($tab === 'proposals' && $query->itineraries->isNotEmpty()) {
                $packages = Package::whereIn(
                    'itinerary_id',
                    $query->itineraries->pluck('id')
                )->get(['id', 'itinerary_id']);
                $pricingItems = PackageDayItem::with(['hotels', 'hotelDetail', 'price'])
                    ->whereIn('package_id', $packages->pluck('id'))
                    ->whereNotIn('type', ['daydetail', 'null', ''])
                    ->whereNotNull('type')
                    ->get()
                    ->groupBy('package_id');
                $packagesByItinerary = $packages->groupBy('itinerary_id');
                $pricingService = app(ItineraryPricingService::class);

                foreach ($query->itineraries as $itinerary) {
                    $packageIds = $packagesByItinerary->get($itinerary->id, collect())->pluck('id');
                    $itineraryItems = $packageIds
                        ->flatMap(fn ($packageId) => $pricingItems->get($packageId, collect()))
                        ->values();
                    $optionTotals = $pricingService->calculateHotelOptionTotals(
                        $itineraryItems,
                        9,
                        10,
                        0,
                        10,
                        74,
                        0
                    )['optionTotals'];
                    $hotelOptions = collect($optionTotals)
                        ->sortKeys(SORT_NUMERIC)
                        ->map(fn ($total, $option) => [
                            'value' => (string) $option,
                            'price' => (float) $total,
                            'label' => 'Option ' . $option . ' : ₹ ' . number_format((float) $total, 2),
                        ])
                        ->values();

                    if ($hotelOptions->isEmpty()) {
                        $hotelOptions->push([
                            'value' => '1',
                            'price' => (float) ($itinerary->website_cost ?? 0),
                            'label' => 'Option 1 : ₹ ' . number_format((float) ($itinerary->website_cost ?? 0), 2),
                        ]);
                    }

                    $selectedOption = $itinerary->accepted_hotel_option
                        ?? array_key_first($optionTotals);
                    $optionTotal = $selectedOption !== null
                        ? ($optionTotals[$selectedOption] ?? null)
                        : null;

                    $itinerary->setAttribute('proposal_hotel_options', $hotelOptions->all());
                    $itinerary->setAttribute('proposal_price_option', $optionTotal !== null ? $selectedOption : null);
                    $itinerary->setAttribute(
                        'proposal_price',
                        $optionTotal ?? $itinerary->website_cost
                    );
                }
            }

            $statuses = QueryStatus::where('is_active', 1)
                ->orderBy('sort_order')
                ->get();

            $suppliers = collect();
            $supplierDayItems = collect();
            $postSaleItems = collect();
            $billingPrice = null;
            $billingCurrency = 'INR';
            $supplierTotals = collect();
            $paymentSchedules = collect();
            $paymentGatewayScheduleIds = [];

            if ($tab === 'suppliers-communication') {
                $query->loadMissing('destinationCity');
                $suppliers = Supplier::with('destination')
                    ->where('status', 1)
                    ->latest()
                    ->get();
                $supplierDayItems = PackageDayItem::with([
                    'destination',
                    'hotelDetail.hotel',
                    'flightDetail',
                    'activity',
                    'transportationMaster',
                ])
                    ->whereHas('package.itinerary', function ($q) use ($query) {
                        $q->where('queryId', $query->id);
                    })
                    ->where('status', 1)
                    ->whereNotNull('type')
                    ->whereNotIn('type', ['daydetail', 'null', ''])
                    ->orderBy('day')
                    ->orderBy('day_order')
                    ->get();
            }

            if ($tab === 'post-sales-supplier') {
                $postSaleItems = PackageDayItem::with([
                    'package.itinerary',
                    'supplier',
                ])
                    ->whereHas('package.itinerary', function ($q) use ($query) {
                        $q->where('queryId', $query->id);
                    })
                    ->orderBy('type')
                    ->orderBy('day')
                    ->get()
                    ->groupBy('type');
            }

            if ($tab === 'billing') {
                $query->load(['invoice.payments', 'invoice.schedules.payment', 'invoice.schedules.creator', 'supplierBookings']);
                $paymentSchedules = $query->invoice?->schedules ?? collect();
                $gatewayCountries = $paymentSchedules
                    ->map(fn ($schedule) => $schedule->creator?->country_code ?? $schedule->creator?->user_country ?? 91)
                    ->unique()
                    ->values();
                $paymentGatewaySettings = AppSetting::whereIn('country_code', $gatewayCountries)
                    ->where('group_name', 'payment_gateway')
                    ->whereIn('key_name', ['api_key', 'api_secret'])
                    ->get()
                    ->groupBy('country_code');
                $paymentGatewayScheduleIds = $paymentSchedules
                    ->filter(function ($schedule) use ($paymentGatewaySettings) {
                        $countryCode = $schedule->creator?->country_code ?? $schedule->creator?->user_country ?? 91;
                        $settings = $paymentGatewaySettings->get($countryCode, collect())->pluck('value', 'key_name');
                        return filled($settings->get('api_key')) && filled($settings->get('api_secret'));
                    })
                    ->pluck('id')
                    ->all();
                $supplierTotals = $query->supplierBookings
                    ->where('status', '!=', 'cancelled')
                    ->groupBy('currency')
                    ->map(fn ($bookings) => [
                        'amount' => $bookings->sum('amount_minor'),
                        'paid' => $bookings->sum('paid_minor'),
                    ]);

                $acceptedItinerary = $query->itineraries()
                    ->where('status', 1)
                    ->with('packages')
                    ->latest('id')
                    ->first();

                if ($acceptedItinerary) {
                    $acceptedPackages = $acceptedItinerary->packages;
                    $pricingItems = PackageDayItem::with(['hotels', 'hotelDetail', 'price'])
                        ->whereIn('package_id', $acceptedPackages->pluck('id'))
                        ->whereNotIn('type', ['daydetail', 'null', ''])
                        ->whereNotNull('type')
                        ->get();
                    $priceTotals = app(ItineraryPricingService::class)->calculateHotelOptionTotals(
                        $pricingItems,
                        9,
                        10,
                        0,
                        10,
                        74,
                        0
                    )['optionTotals'];
                    $selectedOption = $acceptedItinerary->accepted_hotel_option
                        ?? array_key_first($priceTotals);
                    $billingPrice = $selectedOption !== null
                        ? ($priceTotals[$selectedOption] ?? null)
                        : null;
                    $billingPrice ??= $acceptedItinerary->website_cost;
                }

                if ($query->invoice) {
                    $billingPrice = $query->invoice->amount_minor / 100;
                    $billingCurrency = $query->invoice->currency;
                }
            }

            return view('queries.view-query', compact(
                'query',
                'tab',
                'suppliers',
                'supplierDayItems',
                'postSaleItems',
                'status',
                'statuses',
                'billingPrice',
                'billingCurrency',
                'supplierTotals',
                'paymentSchedules',
                'paymentGatewayScheduleIds'
            ));
        } catch (ModelNotFoundException $e) {
            abort(404);
        } catch (Exception $e) {
            Log::error('Error fetching query: ' . $e->getMessage());

            return redirect()
                ->route('queries.index')
                ->with('error', 'Query not found.');
        }
    }
    // public function show(Request $request, $id)
    // {
    //     try {
    //         $tab = $request->query('tab', 'details');
    //         $status = $request->query('status', 'active');

    //         $allowedTabs = [
    //             'details',
    //             'proposals',
    //             'mails',
    //             'followups',
    //             'suppliers-communication',
    //             'post-sales-supplier',
    //             'voucher',
    //             'billing',
    //             'guest-documents',
    //             'history',
    //         ];

    //         if (! in_array($tab, $allowedTabs)) {
    //             $tab = 'details';
    //         }

    //         $query = Query::with([
    //             'itineraries' => function ($q) use ($status) {

    //                 if ((string) $status === '3') {
    //                     $q->where('status', 3);
    //                 } else {
    //                     $q->whereIn('status', [0, 1, 2]);
    //                 }

    //                 $q->latest();
    //             },
    //         ])->findOrFail($id);

    //         $suppliers = collect();
    //         $postSaleItems = collect();

    //         if ($tab === 'suppliers-communication') {
    //             $suppliers = Supplier::with('destination')
    //                 ->where('status', 1)
    //                 ->latest()
    //                 ->get();
    //         }

    //         if ($tab === 'post-sales-supplier') {
    //             $postSaleItems = PackageDayItem::with([
    //                 'package.itinerary',
    //                 'supplier',
    //             ])
    //                 ->whereHas('package.itinerary', function ($q) use ($query) {
    //                     $q->where('queryId', $query->id);
    //                 })
    //                 ->orderBy('type')
    //                 ->orderBy('day')
    //                 ->get()
    //                 ->groupBy('type');
    //         }

    //         return view('queries.view-query', compact(
    //             'query',
    //             'tab',
    //             'suppliers',
    //             'postSaleItems',
    //             'status'
    //         ));
    //     } catch (Exception $e) {
    //         Log::error('Error fetching query: ' . $e->getMessage());

    //         return redirect()
    //             ->route('queries.index')
    //             ->with('error', 'Query not found.');
    //     }
    // }
    // public function show(Request $request, $id)
    // {
    //     try {
    //         $tab = $request->query('tab', 'details');

    //         $allowedTabs = [
    //             'details',
    //             'proposals',
    //             'mails',
    //             'followups',
    //             'suppliers-communication',
    //             'post-sales-supplier',
    //             'voucher',
    //             'billing',
    //             'guest-documents',
    //             'history',
    //         ];

    //         if (! in_array($tab, $allowedTabs)) {
    //             $tab = 'details';
    //         }

    //         $query = Query::with([
    //             'itineraries',
    //         ])->findOrFail($id);

    //         $suppliers = collect();
    //         $postSaleItems = collect();

    //         if ($tab === 'suppliers-communication') {
    //             $suppliers = Supplier::with('destination')
    //                 ->where('status', 1)
    //                 ->latest()
    //                 ->get();
    //         }
    //         $postSaleItems = collect();

    //         if ($tab === 'post-sales-supplier') {
    //             $postSaleItems = PackageDayItem::with([
    //                 'package.itinerary',
    //                 'supplier',
    //             ])
    //                 ->whereHas('package.itinerary', function ($q) use ($query) {
    //                     $q->where('queryId', $query->id);
    //                 })
    //                 // ->whereNotIn('type', ['Leisure'])
    //                 // ->whereNotNull('title')
    //                 ->orderBy('type')
    //                 ->orderBy('day')
    //                 // ->orderBy('start_date')
    //                 ->get()
    //                 ->groupBy('type');
    //         }

    //         return view('queries.view-query', compact(
    //             'query',
    //             'tab',
    //             'suppliers',
    //             'postSaleItems'
    //         ));
    //     } catch (Exception $e) {
    //         Log::error('Error fetching query: ' . $e->getMessage());

    //         return redirect()
    //             ->route('queries.index')
    //             ->with('error', 'Query not found.');
    //     }
    // }
    // public function show(Request $request, $id)
    // {
    //     try {
    //         // $query = Query::findOrFail($id);
    //         $tab = $request->query('tab', 'details');
    //         $query = Query::with('itineraries')->findOrFail($id);
    //         $suppliers = collect();

    //     if ($tab === 'suppliers-communication') {
    //         $suppliers = Supplier::with('destination')
    //             ->latest()
    //             ->get();
    //     }
    //     if ($tab === 'post-sales-supplier') {
    //         $suppliers = Supplier::with('destination')
    //             ->latest()
    //             ->get();
    //     }

    //     return view('queries.view-query', compact('query', 'tab', 'suppliers'));
    //         // return view('queries.view-query', compact('query', 'tab'));
    //     } catch (Exception $e) {
    //         Log::error('Error fetching query: ' . $e->getMessage());
    //         return redirect()->route('queries.index')
    //             ->with('error', 'Query not found.');
    //     }
    // }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        try {
            $query = Query::findOrFail($id);
            return view('queries.edit-query', compact('query'));
        } catch (Exception $e) {
            Log::error('Error fetching query: ' . $e->getMessage());
            return redirect()->route('queries.index')
                ->with('error', 'Query not found.');
        }
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, $id)
    {
        try {
            $validated = $request->validate([
                'mobile' => 'required|digits:10',
                'email' => 'required|email',
                'submitName' => 'nullable|string|max:255',
                'name' => 'required|string|max:255',
                'querytype' => 'required|string|max:100',
                'travelMonth' => 'nullable|string|max:50',
                'origin' => 'required|string|max:100',
                'destination' => 'required|string|max:100',
                'adult' => 'required|integer|min:1',
                'child' => 'nullable|integer|min:0',
                'infant' => 'nullable|integer|min:0',
                'leadSource' => 'nullable|string|max:100',
                'priorityStatus' => 'nullable|integer',
                'assignTo' => 'nullable|string|max:100',
                'serviceId' => 'nullable|string|max:100',
                'details' => 'nullable|string',
                'startDate' => 'required|date',
                'endDate' => 'required|date',
            ]);

            $query = Query::findOrFail($id);

            $validated['startDate'] = Carbon::parse($validated['startDate'])->format('Y-m-d');
            $validated['endDate'] = Carbon::parse($validated['endDate'])->format('Y-m-d');
            $validated['child'] = $validated['child'] ?? 0;
            $validated['infant'] = $validated['infant'] ?? 0;

            $query->update($validated);

            return response()->json([
                'status' => true,
                'message' => 'Query updated successfully',
                'data' => $query
            ]);
        } catch (\Illuminate\Validation\ValidationException $ve) {
            return response()->json([
                'status' => false,
                'message' => 'Validation Failed',
                'errors' => $ve->errors()
            ], 422);
        } catch (Exception $e) {

            Log::error('Error updating query: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Update failed'
            ], 500);
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }

    public function changeStatus(Request $request, $id)
    {
        $request->validate([
            'statusId' => 'required|exists:query_statuses,id',
        ]);

        if ((int) $request->statusId === 5) {
            return response()->json([
                'status' => false,
                'message' => 'You can not mark as confirmed manually.'
            ], 403);
        }

        $query = Query::findOrFail($id);

        $query->update([
            'statusId' => $request->statusId
        ]);

        return response()->json([
            'status' => true,
            'message' => 'Query status updated successfully'
        ]);
    }

    public function assignUser(Request $request)
    {
        try {
            $loginUser = auth()->user();

            if ($loginUser->role_id == 3 && $request->user_id != $loginUser->id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Sales Executive cannot assign query to other users.'
                ], 403);
            }

            $query = Query::findOrFail($request->query_id);
            // dd($query);
            $query->assignTo = $request->user_id;
            $query->save();

            return response()->json([
                'status' => true,
                'message' => 'User assigned successfully'
            ]);
        } catch (\Exception $e) {
            Log::error('Error Assign user: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Update failed'
            ], 500);
        }
    }
    public function bulkAssignUser(Request $request)
    {
        try {
            $queryIds = $request->input('query_ids', $request->input('assignall', []));
            if (!is_array($queryIds)) {
                $queryIds = [$queryIds];
            }

            $validated = validator([
                'query_ids' => $queryIds,
                'user_id' => $request->input('user_id'),
            ], [
                'query_ids' => 'required|array|min:1',
                'query_ids.*' => 'integer|exists:queries,id',
                'user_id' => 'required|integer|exists:users,id',
            ])->validate();

            $loginUser = auth()->user();
            if ($loginUser->role_id == 3 && (int) $validated['user_id'] !== (int) $loginUser->id) {
                return response()->json([
                    'status' => false,
                    'message' => 'Sales Executive cannot assign queries to other users.'
                ], 403);
            }

            Query::whereIn('id', $validated['query_ids'])
                ->update(['assignTo' => $validated['user_id']]);

            $message = count($validated['query_ids']) . ' queries assigned successfully';
            if (!$request->expectsJson() && !$request->ajax()) {
                return redirect()->route('queries.index')->with('success', $message);
            }

            return response()->json([
                'status' => true,
                'message' => $message
            ]);
        } catch (\Illuminate\Validation\ValidationException $e) {
            if (!$request->expectsJson() && !$request->ajax()) {
                return redirect()->route('queries.index')->withErrors(['bulk_assign' => 'Please select queries and a valid user.']);
            }

            return response()->json([
                'status' => false,
                'message' => 'Please select queries and a valid user.',
                'errors' => $e->errors()
            ], 422);
        } catch (\Exception $e) {
            Log::error('Error bulk assigning queries: ' . $e->getMessage());

            return response()->json([
                'status' => false,
                'message' => 'Bulk assignment failed'
            ], 500);
        }
    }

    public function addNote(Request $request)
    {
        $request->validate([
            'queryid' => 'required|integer|exists:queries,id',
            'details' => 'required|string|max:5000',
        ]);

        $queryId = $request->queryid;
        $details = $request->details;

        $userId = Auth::id();

        DB::transaction(function () use ( $queryId, $details,$userId ) {

            // Create note
            QueryNote::create([
                'query_id'     => $queryId,
                'details'     => $details,
                'added_by'     => $userId,
                'date_added'   => now(),
            ]);

            // Create activity log
            QueryLog::create([
                'details'       => 'Note Created',
                'query_id'       => $queryId,
                'added_by'       => $userId,
                'date_added'     => now(),
                'status_comment' => $details,
                'log_type'       => 'add_note',
            ]);
        });

        $note = QueryNote::with('author')->where('query_id', $queryId)->latest('id')->first();

        if (! $request->expectsJson()) {
            return redirect()
                ->route('queries.show', ['id' => $queryId, 'tab' => 'details'])
                ->with('success', 'Note added successfully.');
        }

        return response()->json([
            'success' => true,
            'message' => 'Note added successfully.',
            'note' => [
                'details' => $note->details,
                'author' => $note->author?->name ?? 'Unknown User',
                'date' => $note->date_added?->format('d M Y, h:i A') ?? now()->format('d M Y, h:i A'),
            ],
        ]);
    }
}
