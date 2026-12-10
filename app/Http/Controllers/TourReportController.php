<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\Destination;
use App\Models\Itinerary;
use App\Models\User;

class TourReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'startDate' => 'nullable|date_format:d-m-Y',
            'endDate' => 'nullable|date_format:d-m-Y',
            'searchcity' => 'nullable|integer',
            'searchusers' => 'nullable|integer',
        ]);

        $startDate = null;
        $endDate = null;

        if ($request->filled('startDate')) {
            $startDate = Carbon::createFromFormat('d-m-Y', $request->startDate)->startOfDay();
        }

        if ($request->filled('endDate')) {
            $endDate = Carbon::createFromFormat('d-m-Y', $request->endDate)->endOfDay();
        }

        $base = Itinerary::query()
            ->with([
                'queryData.status',
                'queryData.assignedUser',
                'destinations',
            ])
            ->where('queryId', '>', 0);

        if ($startDate) {
            $base->whereDate('end_date', '>=', $startDate->toDateString());
        }

        if ($endDate) {
            $base->whereDate('start_date', '<=', $endDate->toDateString());
        }

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);
            $base->where(function ($query) use ($keyword) {
                $query->where('name', 'like', "%{$keyword}%")
                    ->orWhereHas('queryData', function ($query) use ($keyword) {
                        $query->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%")
                            ->orWhere('mobile', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('searchcity')) {
            $destinationId = (int) $request->searchcity;
            $base->where(function ($query) use ($destinationId) {
                $query->whereHas('destinations', function ($destinationQuery) use ($destinationId) {
                    $destinationQuery->where('destinations.id', $destinationId);
                })->orWhereHas('queryData', function ($query) use ($destinationId) {
                    $query->where('destination', $destinationId);
                });
            });
        }

        if ($request->filled('searchusers')) {
            $base->whereHas('queryData', function ($query) use ($request) {
                $query->where('assignTo', $request->searchusers);
            });
        }

        $tours = (clone $base)
            ->orderBy('start_date')
            ->paginate(25)
            ->withQueryString();

        $calendarMode = $request->boolean('cal');
        $calendarMonth = $request->filled('calMonth')
            ? Carbon::createFromFormat('Y-m', $request->calMonth)->startOfMonth()
            : now()->startOfMonth();
        $calendarTours = $calendarMode
            ? (clone $base)
                ->whereDate('start_date', '<=', $calendarMonth->copy()->endOfMonth()->toDateString())
                ->whereDate('end_date', '>=', $calendarMonth->copy()->startOfMonth()->toDateString())
                ->orderBy('start_date')
                ->get()
            : collect();

        $totalTours = (clone $base)->count();
        $completedTours = (clone $base)
            ->whereDate('end_date', '<', today()->toDateString())
            ->count();
        $upcomingTours = max($totalTours - $completedTours, 0);

        $destinations = Destination::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);
        $users = User::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('report.tour-report', compact(
            'tours',
            'totalTours',
            'completedTours',
            'upcomingTours',
            'destinations',
            'users',
            'calendarMode',
            'calendarMonth',
            'calendarTours',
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
