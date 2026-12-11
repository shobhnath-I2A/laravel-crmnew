<?php

namespace App\Http\Controllers;

use App\Models\AttendanceSession;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class AttandanceReportController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'attandancedays' => ['nullable', 'integer', 'in:1,2,3,4'],
            'searchusers' => ['nullable', 'integer', 'exists:users,id'],
        ]);

        $period = (int) ($validated['attandancedays'] ?? 1);
        $today = Carbon::today();

        [$periodTitle, $periodStart, $periodEnd] = match ($period) {
            2 => [
                'Last 7 Days Attendance',
                $today->copy()->subDays(6)->startOfDay(),
                $today->copy()->endOfDay(),
            ],
            3 => [
                'This Month Attendance',
                $today->copy()->startOfMonth(),
                $today->copy()->endOfMonth(),
            ],
            4 => [
                'Last Month Attendance',
                $today->copy()->subMonthNoOverflow()->startOfMonth(),
                $today->copy()->subMonthNoOverflow()->endOfMonth(),
            ],
            default => [
                "Today's Attendance",
                $today->copy()->startOfDay(),
                $today->copy()->endOfDay(),
            ],
        };

        $users = User::query()
            ->where(function ($query) use ($periodStart, $periodEnd) {
                $query->where('status', true)
                    ->orWhereIn('id', AttendanceSession::query()
                        ->select('user_id')
                        ->whereBetween('login_at', [$periodStart, $periodEnd]));
            })
            ->when(!empty($validated['searchusers']), function ($query) use ($validated) {
                $query->whereKey($validated['searchusers']);
            })
            ->orderBy('name')
            ->get(['id', 'name']);

        $sessionsByUser = AttendanceSession::query()
            ->whereBetween('login_at', [$periodStart, $periodEnd])
            ->when(!empty($validated['searchusers']), function ($query) use ($validated) {
                $query->where('user_id', $validated['searchusers']);
            })
            ->orderBy('login_at')
            ->get()
            ->groupBy('user_id');

        $attendanceRows = $users->map(function (User $user) use ($sessionsByUser, $periodEnd) {
            $sessions = $sessionsByUser->get($user->id, collect());
            $workedSeconds = 0;

            foreach ($sessions as $session) {
                $sessionEnd = $session->logout_at ?? $session->last_activity_at;
                if ($sessionEnd->greaterThan($periodEnd)) {
                    $sessionEnd = $periodEnd;
                }

                $workedSeconds += max(0, (int) $session->login_at->diffInSeconds($sessionEnd));
            }

            $lastSession = $sessions->sortByDesc(
                fn (AttendanceSession $session) => $session->last_activity_at->getTimestamp()
            )->first();

            return (object) [
                'user' => $user,
                'firstLogin' => $sessions->first()?->login_at,
                'sessionCount' => $sessions->count(),
                'lastUpdate' => $lastSession?->last_activity_at,
                'type' => $sessions->isEmpty() ? 'Absent' : 'Present',
                'workingHours' => sprintf(
                    '%02d:%02d',
                    intdiv($workedSeconds, 3600),
                    intdiv($workedSeconds % 3600, 60)
                ),
            ];
        });

        $rangeLabel = $periodStart->isSameDay($periodEnd)
            ? $periodStart->format('l, d F Y')
            : $periodStart->format('d M Y') . ' - ' . $periodEnd->format('d M Y');

        return view('report.attandance-report', compact(
            'attendanceRows',
            'period',
            'periodTitle',
            'rangeLabel',
            'users',
        ));
    }
}
