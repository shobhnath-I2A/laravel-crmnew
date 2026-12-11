<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Query;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;

class ProfitLossReportController extends Controller
{
    public function index(Request $request)
    {
        $endDateRules = ['nullable', 'date_format:Y-m-d'];
        if ($request->filled('startDate')) {
            $endDateRules[] = 'after_or_equal:startDate';
        }

        $validated = $request->validate([
            'startDate' => ['nullable', 'date_format:Y-m-d'],
            'endDate' => $endDateRules,
            'keyword' => ['nullable', 'string', 'max:255'],
            'searchcity' => ['nullable', 'integer', 'exists:destinations,id'],
            'searchusers' => ['nullable', 'integer', 'exists:users,id'],
            'page' => ['nullable', 'integer', 'min:1'],
        ]);

        $endDate = !empty($validated['endDate'])
            ? Carbon::createFromFormat('Y-m-d', $validated['endDate'])->endOfDay()
            : now()->endOfDay();
        $startDate = !empty($validated['startDate'])
            ? Carbon::createFromFormat('Y-m-d', $validated['startDate'])->startOfDay()
            : $endDate->copy()->startOfMonth();

        $queryBuilder = Query::query()
            ->with([
                'invoice',
                'assignedUser:id,name',
                'destinationCity:id,name',
                'itineraries.packages',
                'supplierBookings.item',
            ])
            ->whereBetween('created_at', [$startDate, $endDate])
            ->when(!empty($validated['keyword']), function ($query) use ($validated) {
                $keyword = trim($validated['keyword']);
                $query->where(function ($query) use ($keyword) {
                    $query->where('name', 'like', '%' . $keyword . '%')
                        ->orWhere('email', 'like', '%' . $keyword . '%')
                        ->orWhere('mobile', 'like', '%' . $keyword . '%');

                    if (ctype_digit($keyword)) {
                        $query->orWhere('id', $keyword);
                    }
                });
            })
            ->when(!empty($validated['searchcity']), function ($query) use ($validated) {
                $query->where('destination', $validated['searchcity']);
            })
            ->when(!empty($validated['searchusers']), function ($query) use ($validated) {
                $query->where('assignTo', $validated['searchusers']);
            });

        $mapRow = static function (Query $query) {
            $sellingMinor = (int) ($query->invoice?->amount_minor ?? 0);
            $buyingMinor = (int) $query->supplierBookings
                ->where('status', '!=', 'cancelled')
                ->sum('amount_minor');
            $packageNames = $query->itineraries
                ->flatMap(fn ($itinerary) => $itinerary->packages)
                ->pluck('name')
                ->filter()
                ->unique()
                ->values()
                ->implode(', ');

            return (object) [
                'query' => $query,
                'package' => $packageNames ?: '-',
                'sellingMinor' => $sellingMinor,
                'buyingMinor' => $buyingMinor,
                'profitMinor' => $sellingMinor - $buyingMinor,
            ];
        };

        $allRows = (clone $queryBuilder)
            ->orderByDesc('created_at')
            ->get()
            ->map($mapRow)
            ->values();

        $perPage = 25;
        $page = (int) ($validated['page'] ?? 1);
        $rows = new LengthAwarePaginator(
            $allRows->forPage($page, $perPage)->values(),
            $allRows->count(),
            $perPage,
            $page,
            ['path' => $request->url(), 'query' => $request->query()]
        );

        $reportBuyingMinor = $allRows->sum('buyingMinor');
        $reportSellingMinor = $allRows->sum('sellingMinor');
        $reportProfitMinor = $allRows->sum('profitMinor');

        $destinations = Destination::query()
            ->whereIn('id', Query::query()->whereNotNull('destination')->select('destination')->distinct())
            ->orderBy('name')
            ->get(['id', 'name']);
        $users = User::query()
            ->whereIn('id', Query::query()->whereNotNull('assignTo')->select('assignTo')->distinct())
            ->orderBy('name')
            ->get(['id', 'name']);
        $startDateValue = $startDate->format('Y-m-d');
        $endDateValue = $endDate->format('Y-m-d');
        $dateRangeLabel = $startDate->format('d M Y') . ' - ' . $endDate->format('d M Y');

        return view('report.profitlossreport', compact(
            'dateRangeLabel',
            'destinations',
            'endDateValue',
            'reportBuyingMinor',
            'reportProfitMinor',
            'reportSellingMinor',
            'rows',
            'startDateValue',
            'users',
        ));
    }
}
