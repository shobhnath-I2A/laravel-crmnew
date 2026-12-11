<?php

namespace App\Http\Controllers;

use App\Models\Destination;
use App\Models\Query;
use App\Models\QueryNote;
use App\Models\User;
use Illuminate\Http\Request;

class NoteReportController extends Controller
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
        ]);

        $notes = QueryNote::query()
            ->whereHas('queryRecord')
            ->with([
                'author:id,name',
                'queryRecord.status:id,name',
                'queryRecord.destinationCity:id,name',
                'queryRecord.assignedUser:id,name',
            ])
            ->when(!empty($validated['startDate']), function ($query) use ($validated) {
                $query->whereDate('date_added', '>=', $validated['startDate']);
            })
            ->when(!empty($validated['endDate']), function ($query) use ($validated) {
                $query->whereDate('date_added', '<=', $validated['endDate']);
            })
            ->when(!empty($validated['keyword']), function ($query) use ($validated) {
                $keyword = trim($validated['keyword']);
                $query->where(function ($query) use ($keyword) {
                    $query->where('details', 'like', '%' . $keyword . '%')
                        ->orWhereHas('queryRecord', function ($query) use ($keyword) {
                            $query->where('name', 'like', '%' . $keyword . '%')
                                ->orWhere('email', 'like', '%' . $keyword . '%')
                                ->orWhere('mobile', 'like', '%' . $keyword . '%');

                            if (ctype_digit($keyword)) {
                                $query->orWhere('id', $keyword);
                            }
                        });
                });
            })
            ->when(!empty($validated['searchcity']), function ($query) use ($validated) {
                $query->whereHas('queryRecord', function ($query) use ($validated) {
                    $query->where('destination', $validated['searchcity']);
                });
            })
            ->when(!empty($validated['searchusers']), function ($query) use ($validated) {
                $query->whereHas('queryRecord', function ($query) use ($validated) {
                    $query->where('assignTo', $validated['searchusers']);
                });
            })
            ->orderByDesc('date_added')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $destinations = Destination::query()
            ->whereIn('id', Query::query()->select('destination')->distinct())
            ->orderBy('name')
            ->get(['id', 'name']);

        $users = User::query()
            ->whereIn('id', Query::query()->whereNotNull('assignTo')->select('assignTo')->distinct())
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('report.note-report', compact('notes', 'destinations', 'users'));
    }
}
