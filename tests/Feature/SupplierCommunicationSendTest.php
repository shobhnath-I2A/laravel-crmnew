<?php

namespace Tests\Feature;

use App\Http\Controllers\QueryMailController;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SupplierCommunicationSendTest extends TestCase
{
    protected function setUp(): void
    {
        parent::setUp();

        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email');
            $table->string('password');
            $table->integer('role_id')->nullable();
            $table->integer('user_country')->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->timestamp('last_seen_at')->nullable();
            $table->timestamps();
        });
        Schema::create('queries', function (Blueprint $table) {
            $table->id();
        });
        Schema::create('suppliers', function (Blueprint $table) {
            $table->id();
            $table->boolean('status')->default(true);
            $table->string('email')->nullable();
        });
        Schema::create('email_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('query_id')->nullable();
            $table->string('from_email')->nullable();
            $table->string('to_email');
            $table->string('cc')->nullable();
            $table->string('subject')->nullable();
            $table->longText('message')->nullable();
            $table->string('status')->default('pending');
            $table->text('error_message')->nullable();
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });
        Schema::create('smtp_settings', function (Blueprint $table) {
            $table->id();
            $table->unsignedInteger('country_code')->default(91);
            $table->string('from_name');
            $table->string('email_account');
            $table->text('email_password');
            $table->string('smtp_server');
            $table->integer('email_port')->default(587);
            $table->string('security_type')->default('tls');
            $table->boolean('status')->default(true);
            $table->timestamps();
        });
    }

    public function test_selected_active_suppliers_receive_logged_enquiry_emails(): void
    {
        DB::table('queries')->insert(['id' => 55]);
        DB::table('suppliers')->insert([
            ['id' => 42, 'status' => true, 'email' => 'tokyo@example.test'],
            ['id' => 43, 'status' => true, 'email' => 'osaka@example.test'],
        ]);
        DB::table('smtp_settings')->insert([
            'country_code' => 91,
            'from_name' => 'CRM Test',
            'email_account' => 'crm@example.test',
            'email_password' => 'test-password',
            'smtp_server' => 'smtp.example.test',
            'email_port' => 587,
            'security_type' => 'tls',
            'status' => true,
        ]);
        $user = User::create([
            'name' => 'Admin',
            'email' => 'admin@example.test',
            'password' => 'test-password',
            'role_id' => 1,
        ]);
        $this->actingAs($user);

        Mail::shouldReceive('purge')->twice()->with('smtp')->andReturnNull();
        Mail::shouldReceive('html')->twice()->andReturnNull();

        $request = Request::create('/queries/55/supplier-communication', 'POST', [
            'supplier_ids' => [42, 43],
            'subject' => 'Tokyo enquiry',
            'ccmail' => 'manager@example.test',
            'EmailDetails' => '<p>Dynamic enquiry content</p>',
        ]);
        $response = app(QueryMailController::class)->sendSupplierCommunication($request, 55);

        $this->assertSame(
            route('queries.show', ['id' => 55, 'tab' => 'suppliers-communication']),
            $response->getTargetUrl()
        );
        $this->assertDatabaseCount('email_logs', 2);
        $this->assertDatabaseHas('email_logs', [
            'query_id' => 55,
            'to_email' => 'tokyo@example.test',
            'cc' => 'manager@example.test',
            'subject' => 'Tokyo enquiry',
            'status' => 'sent',
        ]);
        $this->assertDatabaseHas('email_logs', [
            'query_id' => 55,
            'to_email' => 'osaka@example.test',
            'status' => 'sent',
        ]);
    }
}
