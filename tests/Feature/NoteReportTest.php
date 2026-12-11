<?php

namespace Tests\Feature;

use App\Http\Controllers\NoteReportController;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class NoteReportTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        config([
            'database.default' => 'sqlite',
            'database.connections.sqlite.database' => ':memory:',
        ]);
        DB::purge('sqlite');

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('destinations', function (Blueprint $table) {
            $table->id();
            $table->string('name');
        });
        Schema::create('query_statuses', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->integer('sort_order')->default(0);
        });
        Schema::create('queries', function (Blueprint $table) {
            $table->id();
            $table->string('mobile');
            $table->string('email');
            $table->string('name');
            $table->string('destination');
            $table->string('leadSource')->nullable();
            $table->integer('adult')->default(1);
            $table->integer('child')->default(0);
            $table->integer('infant')->default(0);
            $table->integer('statusId')->default(1);
            $table->string('assignTo')->nullable();
            $table->timestamps();
        });
        Schema::create('query_notes', function (Blueprint $table) {
            $table->id();
            $table->integer('query_id');
            $table->text('details');
            $table->integer('added_by');
            $table->dateTime('date_added');
            $table->timestamps();
        });
    }

    public function test_report_lists_and_filters_query_notes(): void
    {
        DB::table('users')->insert([
            ['id' => 1, 'name' => 'Assigned Agent'],
            ['id' => 2, 'name' => 'Other Agent'],
        ]);
        DB::table('destinations')->insert([
            ['id' => 1, 'name' => 'Paris'],
            ['id' => 2, 'name' => 'Rome'],
        ]);
        DB::table('query_statuses')->insert([
            ['id' => 1, 'name' => 'New', 'sort_order' => 1],
        ]);
        DB::table('queries')->insert([
            [
                'id' => 10,
                'mobile' => '1111111111',
                'email' => 'client@example.com',
                'name' => 'Paris Client',
                'destination' => '1',
                'leadSource' => 'Website',
                'adult' => 2,
                'child' => 1,
                'infant' => 0,
                'statusId' => 1,
                'assignTo' => '1',
            ],
            [
                'id' => 11,
                'mobile' => '2222222222',
                'email' => 'other@example.com',
                'name' => 'Rome Client',
                'destination' => '2',
                'leadSource' => 'Referral',
                'adult' => 1,
                'child' => 0,
                'infant' => 0,
                'statusId' => 1,
                'assignTo' => '2',
            ],
        ]);
        DB::table('query_notes')->insert([
            [
                'query_id' => 10,
                'details' => 'Send the Paris invoice',
                'added_by' => 1,
                'date_added' => '2026-01-15 10:00:00',
            ],
            [
                'query_id' => 11,
                'details' => 'Follow up next month',
                'added_by' => 2,
                'date_added' => '2026-02-15 10:00:00',
            ],
        ]);

        $view = app(NoteReportController::class)->index(Request::create('/note-report', 'GET', [
            'startDate' => '2026-01-14',
            'endDate' => '2026-01-16',
            'keyword' => 'invoice',
            'searchcity' => '1',
            'searchusers' => '1',
        ]));

        $notes = $view->getData()['notes'];

        $this->assertSame(1, $notes->total());
        $this->assertSame(10, $notes->first()->queryRecord->id);
        $this->assertSame('Paris', $notes->first()->queryRecord->destinationCity->name);
        $this->assertSame('Assigned Agent', $notes->first()->queryRecord->assignedUser->name);
        $this->assertSame('New', $notes->first()->queryRecord->status->name);
    }
}
