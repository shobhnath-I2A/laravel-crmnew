<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Query;
use App\Models\QueryPaymentSchedule;
use App\Models\QueryTask;
use App\Models\QueryStatus;
use App\Models\Destination;
use Illuminate\Support\Facades\DB;
class DashboardController extends Controller
{
    /**
     * Display a listing of the resource.
     */

    public function index()
    {
        $today = now()->startOfDay();
        $tomorrow = $today->copy()->addDay();

        $monthStart = $today->copy()->startOfMonth();
        $nextMonthStart = $monthStart->copy()->addMonth();
        $yearStart = $today->copy()->startOfYear();
        $nextYearStart = $yearStart->copy()->addYear();

        /*
         * Apply your existing portal/user access restrictions here.
         * Every dashboard query below inherits this scope.
         */
        $baseQuery = Query::query();

        $totalQueries = (clone $baseQuery)->count();

        $todayQueries = (clone $baseQuery)
            ->where('created_at', '>=', $today)
            ->where('created_at', '<', $tomorrow)
            ->count();

        // Assumes the status column is named "statusid".
        $statusCounts = (clone $baseQuery)
            ->select('statusid')
            ->selectRaw('COUNT(*) AS total')
            ->groupBy('statusid')
            ->pluck('total', 'statusid');

        $proposalSent = (int) ($statusCounts[8] ?? 0);
        $totalProConf = (int) ($statusCounts[9] ?? 0);
        $totalConfirmed = (int) ($statusCounts[5] ?? 0);
        $totalLost = (int) ($statusCounts[7] ?? 0);

        /*
         * Monthly query totals.
         * MONTH() is supported by MySQL/MariaDB.
         */
        $monthlyCounts = (clone $baseQuery)
            ->where('created_at', '>=', $yearStart)
            ->where('created_at', '<', $nextYearStart)
            ->selectRaw('MONTH(created_at) AS month_number, COUNT(*) AS total')
            ->groupByRaw('MONTH(created_at)')
            ->pluck('total', 'month_number');

        $monthlyChart = [];

        for ($month = 1; $month <= 12; $month++) {
            $monthlyChart[] = [
                'country' => $yearStart->copy()->month($month)->format('M'),
                'visits' => (int) ($monthlyCounts[$month] ?? 0),
            ];
        }

        $hour = (int) now()->format('H');

        $greeting = $hour < 12
            ? 'Good Morning'
            : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
        // dd($monthlyCounts, $monthlyChart);

        $statusChart = QueryStatus::query()
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get(['id', 'name'])
            ->map(function (QueryStatus $status) use ($statusCounts, $totalQueries) {
                $value = (int) ($statusCounts[$status->id] ?? 0);

                return [
                    'name' => $status->name,
                    'value' => $value,
                    'share' => $totalQueries > 0
                        ? number_format(($value / $totalQueries) * 100, 1, '.', '')
                        : '0.0',
                ];
            })
            ->values()
            ->all();

        $topDestinations = Destination::query()
            ->join('queries', 'queries.destination', '=', 'destinations.id')
            ->select('destinations.id', 'destinations.name')
            ->selectRaw('COUNT(queries.id) AS query_count')
            ->groupBy('destinations.id', 'destinations.name')
            ->orderByDesc('query_count')
            ->orderBy('destinations.name')
            ->limit(5)
            ->get();

        $leadSourceExpression = "COALESCE(NULLIF(TRIM(leadSource), ''), 'Unspecified')";
        $leadSourceQueries = (clone $baseQuery)
            ->selectRaw("{$leadSourceExpression} AS source_name")
            ->addSelect('statusId');
        $topLeadSources = Query::query()
            ->fromSub($leadSourceQueries, 'query_lead_sources')
            ->select('source_name')
            ->selectRaw('COUNT(*) AS total_queries')
            ->selectRaw('SUM(CASE WHEN statusId = 5 THEN 1 ELSE 0 END) AS confirmed_queries')
            ->groupBy('source_name')
            ->orderByDesc('total_queries')
            ->orderBy('source_name')
            ->limit(15)
            ->get();

        $topSalesReps = (clone $baseQuery)
            ->join('users', 'users.id', '=', 'queries.assignTo')
            ->select('users.id', 'users.name')
            ->selectRaw('COUNT(queries.id) AS assigned_queries')
            ->selectRaw('SUM(CASE WHEN queries.statusId = 5 THEN 1 ELSE 0 END) AS confirmed_queries')
            ->groupBy('users.id', 'users.name')
            ->orderByDesc('assigned_queries')
            ->orderBy('users.name')
            ->limit(15)
            ->get();

        $paymentCollection = QueryPaymentSchedule::query()
            ->with([
                'queryRecord:id,name',
                'invoice:id,currency',
            ])
            ->where('status', 'pending')
            ->whereIn('query_id', (clone $baseQuery)->select('id'))
            ->orderBy('due_on')
            ->orderBy('id')
            ->limit(12)
            ->get();

        $pendingFollowups = QueryTask::query()
            ->with([
                'queryData:id,name',
                'assignedUser:id,name',
            ])
            ->where('status', 0)
            ->whereIn('queryId', (clone $baseQuery)->select('id'))
            ->orderByRaw('CASE WHEN reminderDate IS NULL THEN 1 ELSE 0 END')
            ->orderBy('reminderDate')
            ->orderBy('id')
            ->limit(12)
            ->get();

        $currencyTotals = static function ($rows): array {
            $totals = collect($rows)
                ->mapWithKeys(fn ($row) => [$row->currency => (int) $row->total_minor])
                ->all();
            ksort($totals);

            return $totals;
        };

        $invoiceTotalsForPeriod = function ($start, $end) use ($baseQuery, $currencyTotals): array {
            $rows = DB::table('query_invoices')
                ->whereIn('query_id', (clone $baseQuery)->select('queries.id'))
                ->where('created_at', '>=', $start)
                ->where('created_at', '<', $end)
                ->select('currency')
                ->selectRaw('SUM(amount_minor) AS total_minor')
                ->groupBy('currency')
                ->get();

            return $currencyTotals($rows);
        };

        $paymentTotalsForPeriod = function ($start, $end) use ($baseQuery, $currencyTotals): array {
            $rows = DB::table('query_payments AS payments')
                ->join('query_invoices AS invoices', 'invoices.id', '=', 'payments.query_invoice_id')
                ->whereNull('payments.voided_at')
                ->whereIn('payments.query_id', (clone $baseQuery)->select('queries.id'))
                ->where('payments.paid_on', '>=', $start->toDateString())
                ->where('payments.paid_on', '<', $end->toDateString())
                ->select('invoices.currency')
                ->selectRaw('SUM(payments.amount_minor) AS total_minor')
                ->groupBy('invoices.currency')
                ->get();

            return $currencyTotals($rows);
        };

        $todaySales = $invoiceTotalsForPeriod($today, $tomorrow);
        $todayCollections = $paymentTotalsForPeriod($today, $tomorrow);
        $monthSales = $invoiceTotalsForPeriod($monthStart, $nextMonthStart);
        $monthCollections = $paymentTotalsForPeriod($monthStart, $nextMonthStart);
        $yearSales = $invoiceTotalsForPeriod($yearStart, $nextYearStart);
        $yearCollections = $paymentTotalsForPeriod($yearStart, $nextYearStart);

        $monthExpenseRows = DB::table('query_supplier_bookings')
            ->whereIn('query_id', (clone $baseQuery)->select('queries.id'))
            ->where('status', '!=', 'cancelled')
            ->where('created_at', '>=', $monthStart)
            ->where('created_at', '<', $nextMonthStart)
            ->select('currency')
            ->selectRaw('SUM(amount_minor) AS total_minor')
            ->groupBy('currency')
            ->get();
        $monthExpenses = $currencyTotals($monthExpenseRows);

        $paidByInvoice = DB::table('query_payments')
            ->whereNull('voided_at')
            ->whereIn('query_id', (clone $baseQuery)->select('queries.id'))
            ->select('query_invoice_id')
            ->selectRaw('SUM(amount_minor) AS paid_minor')
            ->groupBy('query_invoice_id');

        $pendingCollectionRows = DB::table('query_invoices AS invoices')
            ->leftJoinSub($paidByInvoice, 'payment_totals', function ($join) {
                $join->on('payment_totals.query_invoice_id', '=', 'invoices.id');
            })
            ->whereIn('invoices.query_id', (clone $baseQuery)->select('queries.id'))
            ->select('invoices.currency')
            ->selectRaw(
                'SUM(CASE WHEN invoices.amount_minor > COALESCE(payment_totals.paid_minor, 0)
                    THEN invoices.amount_minor - COALESCE(payment_totals.paid_minor, 0)
                    ELSE 0 END) AS total_minor'
            )
            ->groupBy('invoices.currency')
            ->get();
        $pendingCollections = $currencyTotals($pendingCollectionRows);

        $supplierPendingRows = DB::table('query_supplier_bookings')
            ->whereIn('query_id', (clone $baseQuery)->select('queries.id'))
            ->where('status', '!=', 'cancelled')
            ->select('currency')
            ->selectRaw(
                'SUM(CASE WHEN amount_minor > paid_minor
                    THEN amount_minor - paid_minor
                    ELSE 0 END) AS total_minor'
            )
            ->groupBy('currency')
            ->get();
        $supplierPending = $currencyTotals($supplierPendingRows);

        // Change "dashboard" if your Blade view has a different name.
        return view('dashboard', compact(
            'greeting',
            'todayQueries',
            'totalQueries',
            'proposalSent',
            'totalProConf',
            'totalConfirmed',
            'totalLost',
            'monthlyChart',
            'statusChart',
            'topDestinations',
            'topLeadSources',
            'topSalesReps',
            'todaySales',
            'todayCollections',
            'monthSales',
            'monthExpenses',
            'monthCollections',
            'pendingCollections',
            'supplierPending',
            'yearSales',
            'yearCollections',
            'paymentCollection',
            'pendingFollowups',
        ))->with('reportYear', $yearStart->year);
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
