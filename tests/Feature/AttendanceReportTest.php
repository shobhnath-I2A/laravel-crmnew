<?php

namespace Tests\Feature;

use App\Http\Controllers\AttandanceReportController;
use App\Models\AttendanceSession;
use Carbon\Carbon;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class AttendanceReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
            'session.driver' => 'array',
            'cache.default' => 'array',
        ]);
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->boolean('status')->default(true);
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
        Schema::create('attendance_sessions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id');
            $table->string('session_id');
            $table->timestamp('login_at');
            $table->timestamp('last_activity_at');
            $table->timestamp('logout_at')->nullable();
            $table->timestamps();
        });
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    public function test_report_summarizes_attendance_and_filters_by_period_and_user(): void
    {
        Carbon::setTestNow(Carbon::parse('2026-12-11 12:00:00'));

        DB::table('users')->insert([
            ['id' => 1, 'name' => 'Present User', 'email' => 'present@example.com', 'password' => 'unused'],
            ['id' => 2, 'name' => 'Earlier User', 'email' => 'earlier@example.com', 'password' => 'unused'],
        ]);
        $this->addSession(1, 'session-1', '2026-12-11 08:00:00', '2026-12-11 09:00:00', '2026-12-11 09:00:00');
        $this->addSession(1, 'session-2', '2026-12-11 10:00:00', '2026-12-11 11:30:00', null);
        $this->addSession(2, 'session-3', '2026-12-05 08:00:00', '2026-12-05 09:00:00', '2026-12-05 09:00:00');

        $todayView = app(AttandanceReportController::class)->index(Request::create('/attandance-report', 'GET'));
        $todayRows = $todayView->getData()['attendanceRows']->keyBy(fn ($row) => $row->user->id);

        $this->assertSame(2, $todayRows->count());
        $this->assertSame('Present', $todayRows[1]->type);
        $this->assertSame(2, $todayRows[1]->sessionCount);
        $this->assertSame('08:00 AM', $todayRows[1]->firstLogin->format('h:i A'));
        $this->assertSame('11:30 AM', $todayRows[1]->lastUpdate->format('h:i A'));
        $this->assertSame('02:30', $todayRows[1]->workingHours);
        $this->assertSame('Absent', $todayRows[2]->type);

        $weekView = app(AttandanceReportController::class)->index(Request::create('/attandance-report', 'GET', [
            'attandancedays' => '2',
            'searchusers' => '2',
        ]));
        $weekRows = $weekView->getData()['attendanceRows'];

        $this->assertCount(1, $weekRows);
        $this->assertSame('Earlier User', $weekRows->first()->user->name);
        $this->assertSame('Present', $weekRows->first()->type);
    }

    public function test_login_and_logout_are_recorded_as_an_attendance_session(): void
    {
        DB::table('users')->insert([
            'id' => 1,
            'name' => 'Login User',
            'email' => 'login@example.com',
            'password' => Hash::make('secret-password'),
        ]);

        $this->post('/login', [
            'email' => 'login@example.com',
            'password' => 'secret-password',
        ])->assertRedirect();

        $attendance = AttendanceSession::query()->firstOrFail();
        $this->assertSame(1, $attendance->user_id);
        $this->assertNotEmpty($attendance->session_id);
        $this->assertSame($attendance->id, session()->get('_attendance_session_record_id'));
        $this->assertSame($attendance->session_id, session()->getId());
        $this->assertNull($attendance->logout_at);

        $this->post('/logout')->assertRedirect('/');

        $this->assertNotNull($attendance->fresh()->logout_at);
    }

    private function addSession(
        int $userId,
        string $sessionId,
        string $loginAt,
        string $lastActivityAt,
        ?string $logoutAt
    ): void {
        AttendanceSession::query()->create([
            'user_id' => $userId,
            'session_id' => $sessionId,
            'login_at' => $loginAt,
            'last_activity_at' => $lastActivityAt,
            'logout_at' => $logoutAt,
        ]);
    }
}
