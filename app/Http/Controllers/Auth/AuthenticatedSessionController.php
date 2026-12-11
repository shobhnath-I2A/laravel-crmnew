<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use App\Models\AttendanceSession;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard', absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        if ($request->user() && $request->hasSession()) {
            $now = now();

            $attendanceQuery = AttendanceSession::query()
                ->where('user_id', $request->user()->getKey())
                ->whereNull('logout_at');

            if ($attendanceRecordId = $request->session()->get('_attendance_session_record_id')) {
                $attendanceQuery->whereKey($attendanceRecordId);
            } else {
                $attendanceQuery->where('session_id', $request->session()->getId());
            }

            $attendanceQuery->update([
                'last_activity_at' => $now,
                'logout_at' => $now,
            ]);
        }

        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
