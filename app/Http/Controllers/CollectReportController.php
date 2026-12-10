<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\PackageQuery;
use App\Models\QueryPayment;
use App\Models\QueryPaymentSchedule;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Facades\Schema;

class CollectReportController extends Controller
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
            : null;
        $endDate = $request->filled('endDate')
            ? Carbon::createFromFormat('d-m-Y', $request->endDate)->endOfDay()
            : null;

        $payments = QueryPayment::query()
            ->whereNull('voided_at')
            ->with(['invoice'])
            ->get();

        $scheduledPaymentIds = QueryPaymentSchedule::query()
            ->whereNotNull('query_payment_id')
            ->pluck('query_payment_id')
            ->all();

        $schedules = QueryPaymentSchedule::query()
            ->with(['queryRecord.assignedUser', 'invoice', 'payment'])
            ->get();

        $portalByEmail = collect();
        if (Schema::hasTable('package_queries')) {
            $portalQueries = PackageQuery::query()
                ->get(['email', 'source', 'url']);

            $portalByEmail = $portalQueries
                ->filter(fn ($item) => filled($item->email))
                ->mapWithKeys(function ($item) {
                    $host = '';
                    if (filled($item->url)) {
                        $host = parse_url((string) $item->url, PHP_URL_HOST) ?: '';
                    }

                    return [strtolower(trim((string) $item->email)) => $item->source ?: $host ?: '-'];
                });
        }

        $records = collect();

        foreach ($schedules as $schedule) {
            $query = $schedule->queryRecord;
            $isPaid = $schedule->status === 'paid' || $schedule->query_payment_id;
            $status = 'Scheduled';
            $date = $schedule->due_on;

            if ($isPaid) {
                $status = 'Paid';
                $date = $schedule->payment?->paid_on ?: $schedule->due_on;
            } elseif ($schedule->due_on && $schedule->due_on->lt(today())) {
                $status = 'Overdue';
            }

            $records->push((object) [
                'queryId' => $schedule->query_id,
                'query' => $query,
                'paymentId' => $schedule->query_payment_id ? 'PAY-' . $schedule->query_payment_id : '-',
                'transactionId' => $schedule->razorpay_order_id ?: '-',
                'method' => $schedule->payment?->method ?: ($schedule->razorpay_order_id ? 'Online' : '-'),
                'amountMinor' => (int) $schedule->amount_minor,
                'date' => $date,
                'status' => $status,
                'portal' => $query
                    ? ($portalByEmail[strtolower(trim((string) $query->email))] ?? $query->leadSource ?: '-')
                    : '-',
            ]);
        }

        foreach ($payments as $payment) {
            if (in_array($payment->id, $scheduledPaymentIds, true)) {
                continue;
            }

            $query = $payment->queryRecord ?? null;
            if (!$query) {
                $query = \App\Models\Query::query()
                    ->with(['destinationCity', 'assignedUser'])
                    ->find($payment->query_id);
            }

            $records->push((object) [
                'queryId' => $payment->query_id,
                'query' => $query,
                'paymentId' => 'PAY-' . $payment->id,
                'transactionId' => $payment->reference ?: '-',
                'method' => $payment->method ?: '-',
                'amountMinor' => (int) $payment->amount_minor,
                'date' => $payment->paid_on,
                'status' => 'Paid',
                'portal' => $query
                    ? ($portalByEmail[strtolower(trim((string) $query->email))] ?? $query->leadSource ?: '-')
                    : '-',
            ]);
        }

        if ($startDate) {
            $records = $records->filter(fn ($record) => $record->date && $record->date->gte($startDate));
        }
        if ($endDate) {
            $records = $records->filter(fn ($record) => $record->date && $record->date->lte($endDate));
        }
        if ($request->filled('keyword')) {
            $keyword = strtolower(trim($request->keyword));
            $records = $records->filter(function ($record) use ($keyword) {
                $query = $record->query;
                return str_contains(strtolower((string) $record->queryId), $keyword)
                    || str_contains(strtolower((string) $record->paymentId), $keyword)
                    || str_contains(strtolower((string) $record->transactionId), $keyword)
                    || str_contains(strtolower((string) ($query->name ?? '')), $keyword)
                    || str_contains(strtolower((string) ($query->email ?? '')), $keyword)
                    || str_contains(strtolower((string) ($query->mobile ?? '')), $keyword);
            });
        }
        if ($request->filled('transectionType')) {
            $type = strtolower($request->transectionType);
            $records = $records->filter(fn ($record) => strtolower((string) $record->method) === $type);
        }
        if ($request->filled('status')) {
            $status = match ((string) $request->status) {
                '1' => 'Paid',
                '2' => 'Scheduled',
                '3' => 'Overdue',
                default => null,
            };
            if ($status) {
                $records = $records->filter(fn ($record) => $record->status === $status);
            }
        }

        $records = $records
            ->sortByDesc(fn ($record) => $record->date?->timestamp ?? 0)
            ->values();

        $perPage = 25;
        $page = max((int) $request->integer('page', 1), 1);
        $collectionRows = $records
            ->forPage($page, $perPage)
            ->values();
        $collection = new LengthAwarePaginator(
            $collectionRows,
            $records->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $receivedMinor = $records
            ->where('status', 'Paid')
            ->sum('amountMinor');
        $pendingMinor = $records
            ->whereIn('status', ['Scheduled', 'Overdue'])
            ->sum('amountMinor');
        $totalMinor = $receivedMinor + $pendingMinor;

        return view('report.collect-report', compact(
            'collection',
            'totalMinor',
            'receivedMinor',
            'pendingMinor',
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
