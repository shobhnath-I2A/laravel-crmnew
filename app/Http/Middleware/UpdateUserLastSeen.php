<?php

namespace App\Http\Middleware;

use App\Models\AttendanceSession;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class UpdateUserLastSeen
{
    /**
     * Handle an incoming request.
     *
     * @param  \Closure(\Illuminate\Http\Request): (\Symfony\Component\HttpFoundation\Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        if (auth()->check()) {
            $user = auth()->user();

            if (
                !$user->last_seen_at ||
                $user->last_seen_at->lt(now()->subMinute())
            ) {
                $user->updateQuietly([
                    'last_seen_at' => now(),
                ]);
            }
        }

        $response = $next($request);

        if (auth()->check() && $request->hasSession()) {
            $userId = auth()->id();
            $sessionId = $request->session()->getId();
            $loginAt = $request->session()->pull('_attendance_login_at');

            if ($loginAt) {
                $attendanceSession = AttendanceSession::create([
                    'user_id' => $userId,
                    'session_id' => $sessionId,
                    'login_at' => $loginAt,
                    'last_activity_at' => now(),
                ]);

                $request->session()->put('_attendance_session_record_id', $attendanceSession->getKey());
            }

            $attendanceQuery = AttendanceSession::query()
                ->where('user_id', $userId)
                ->whereNull('logout_at');

            if ($attendanceRecordId = $request->session()->get('_attendance_session_record_id')) {
                $attendanceQuery->whereKey($attendanceRecordId);
            } else {
                $attendanceQuery->where('session_id', $sessionId);
            }

            $attendanceQuery
                ->where('last_activity_at', '<', now()->subMinute())
                ->update(['last_activity_at' => now()]);
        }

        return $response;
    }
}
