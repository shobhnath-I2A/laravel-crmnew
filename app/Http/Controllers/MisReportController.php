<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Query;

class MisReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'startDate' => 'nullable|date_format:d-m-Y',
            'endDate' => 'nullable|date_format:d-m-Y',
        ]);

        $startDate = $request->filled('startDate')
            ? Carbon::createFromFormat('d-m-Y', $request->startDate)->startOfDay()
            : now()->startOfMonth();
        $endDate = $request->filled('endDate')
            ? Carbon::createFromFormat('d-m-Y', $request->endDate)->endOfDay()
            : now()->endOfDay();

        $base = Query::query()
            ->with([
                'invoice',
                'assignedUser:id,name',
                'destinationCity:id,name',
                'itineraries.packages',
                'supplierBookings.item',
            ])
            ->where('created_at', '>=', $startDate)
            ->where('created_at', '<=', $endDate);

        $mapRow = function (Query $query) {
            $invoice = $query->invoice;
            $sellingMinor = (int) ($invoice->amount_minor ?? 0);

            $costs = [
                'flight' => 0,
                'hotel' => 0,
                'tour' => 0,
                'visa' => 0,
                'cruise' => 0,
            ];

            foreach ($query->supplierBookings as $booking) {
                $type = strtolower((string) ($booking->item->type ?? ''));
                $amount = (int) $booking->amount_minor;

                if ($type === 'flight') {
                    $costs['flight'] += $amount;
                } elseif ($type === 'accommodation') {
                    $costs['hotel'] += $amount;
                } elseif ($type === 'visa') {
                    $costs['visa'] += $amount;
                } elseif ($type === 'cruise') {
                    $costs['cruise'] += $amount;
                } else {
                    $costs['tour'] += $amount;
                }
            }

            $buyingMinor = array_sum($costs);
            $grossProfitMinor = $sellingMinor - $buyingMinor;
            $packageNames = $query->itineraries
                ->flatMap(fn ($itinerary) => $itinerary->packages)
                ->pluck('name')
                ->filter()
                ->unique()
                ->values();

            return (object) [
                'query' => $query,
                'package' => $packageNames->implode(', ') ?: '-',
                'sellingMinor' => $sellingMinor,
                'buyingMinor' => $buyingMinor,
                'costs' => $costs,
                'grossProfitMinor' => $grossProfitMinor,
            ];
        };

        $allRows = (clone $base)
            ->orderByDesc('created_at')
            ->get()
            ->map($mapRow);

        $queries = (clone $base)
            ->orderByDesc('created_at')
            ->paginate(25)
            ->withQueryString();
        $rows = $queries->getCollection()->map($mapRow);

        $queries->setCollection($rows);

        $reportSellingMinor = $allRows->sum('sellingMinor');
        $reportBuyingMinor = $allRows->sum('buyingMinor');
        $reportProfitMinor = $allRows->sum('grossProfitMinor');

        if ($request->boolean('export')) {
            $filename = 'mis-report-' . now()->format('Y-m-d') . '.csv';

            return response()->streamDownload(function () use ($allRows) {
                $handle = fopen('php://output', 'w');
                fputcsv($handle, [
                    'Query ID', 'Query Date', 'Client', 'Email', 'Mobile', 'Destination',
                    'Pax', 'Selling Cost', 'Flight Cost', 'Hotel Cost', 'Tour Cost',
                    'Visa Cost', 'Cruise Cost', 'Total Cost', 'Gross Profit',
                ]);

                foreach ($allRows as $row) {
                    $query = $row->query;
                    fputcsv($handle, [
                        $query->id,
                        $query->created_at?->format('d-m-Y'),
                        $query->name,
                        $query->email,
                        $query->mobile,
                        $query->destinationCity->name ?? '',
                        (int) $query->adult + (int) ($query->child ?? 0) + (int) ($query->infant ?? 0),
                        number_format($row->sellingMinor / 100, 2, '.', ''),
                        number_format($row->costs['flight'] / 100, 2, '.', ''),
                        number_format($row->costs['hotel'] / 100, 2, '.', ''),
                        number_format($row->costs['tour'] / 100, 2, '.', ''),
                        number_format($row->costs['visa'] / 100, 2, '.', ''),
                        number_format($row->costs['cruise'] / 100, 2, '.', ''),
                        number_format($row->buyingMinor / 100, 2, '.', ''),
                        number_format($row->grossProfitMinor / 100, 2, '.', ''),
                    ]);
                }

                fclose($handle);
            }, $filename, ['Content-Type' => 'text/csv']);
        }

        return view('report.mis-report', compact(
            'queries',
            'reportSellingMinor',
            'reportBuyingMinor',
            'reportProfitMinor',
        ));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        //
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        //
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        //
    }
}
