<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Carbon\Carbon;
use App\Models\QueryTask;
use App\Models\User;

class TaskFollowupReportController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
        $request->validate([
            'startDate' => 'nullable|date_format:d-m-Y',
            'endDate' => 'nullable|date_format:d-m-Y',
            'searchusers' => 'nullable|integer',
        ]);

        $startDate = $request->filled('startDate')
            ? Carbon::createFromFormat('d-m-Y', $request->startDate)->startOfDay()
            : null;
        $endDate = $request->filled('endDate')
            ? Carbon::createFromFormat('d-m-Y', $request->endDate)->endOfDay()
            : null;

        $base = QueryTask::query()
            ->with([
                'queryData.assignedUser',
                'assignedUser',
            ]);

        if ($startDate) {
            $base->where(function ($query) use ($startDate) {
                $query->where('reminderDate', '>=', $startDate)
                    ->orWhere(function ($query) use ($startDate) {
                        $query->whereNull('reminderDate')
                            ->where('created_at', '>=', $startDate);
                    });
            });
        }

        if ($endDate) {
            $base->where(function ($query) use ($endDate) {
                $query->where(function ($query) use ($endDate) {
                    $query->whereNotNull('reminderDate')
                        ->where('reminderDate', '<=', $endDate);
                })->orWhere(function ($query) use ($endDate) {
                    $query->whereNull('reminderDate')
                        ->where('created_at', '<=', $endDate);
                });
            });
        }

        if ($request->filled('keyword')) {
            $keyword = trim($request->keyword);
            $base->where(function ($query) use ($keyword) {
                $query->where('details', 'like', "%{$keyword}%")
                    ->orWhere('taskType', 'like', "%{$keyword}%")
                    ->orWhereHas('queryData', function ($query) use ($keyword) {
                        $query->where('name', 'like', "%{$keyword}%")
                            ->orWhere('email', 'like', "%{$keyword}%")
                            ->orWhere('mobile', 'like', "%{$keyword}%");
                    });
            });
        }

        if ($request->filled('searchusers')) {
            $base->where(function ($query) use ($request) {
                $query->where('assignTo', $request->searchusers)
                    ->orWhereHas('queryData', function ($query) use ($request) {
                        $query->where('assignTo', $request->searchusers);
                    });
            });
        }

        $tasks = (clone $base)
            ->orderByRaw('CASE WHEN reminderDate IS NULL THEN 1 ELSE 0 END')
            ->orderBy('reminderDate')
            ->orderByDesc('id')
            ->paginate(25)
            ->withQueryString();

        $scheduledTasks = (clone $base)
            ->whereNotNull('reminderDate')
            ->count();
        $doneTasks = (clone $base)
            ->where('status', 1)
            ->count();
        $pendingTasks = (clone $base)
            ->where('status', 0)
            ->count();

        $users = User::query()
            ->where('status', 1)
            ->orderBy('name')
            ->get(['id', 'name']);

        return view('report.task-followup-report', compact(
            'tasks',
            'scheduledTasks',
            'doneTasks',
            'pendingTasks',
            'users',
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
