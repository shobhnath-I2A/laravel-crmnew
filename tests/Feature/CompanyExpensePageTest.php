<?php

namespace Tests\Feature;

use App\Models\CompanyExpense;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CompanyExpensePageTest extends TestCase
{
    use RefreshDatabase;

    public function test_company_expense_page_is_available_at_the_standalone_url(): void
    {
        $this->actingAs(User::factory()->create());

        CompanyExpense::create([
            'payment_type' => 1,
            'amount' => 125.50,
            'remark' => 'Office promotion',
            'payment_date' => '2026-12-15',
            'status' => 1,
        ]);

        $this->get('/company-expense')
            ->assertOk()
            ->assertSee('Advertising')
            ->assertSee('Office promotion')
            ->assertSee('/company-expense');
    }

    public function test_company_expense_can_be_added_through_the_page_route(): void
    {
        $this->actingAs(User::factory()->create());

        $this->postJson('/company-expense', [
            'paymentType' => 14,
            'amount' => 250.75,
            'payment_date' => '2026-12-15',
            'status' => 2,
            'remark' => 'Taxi',
        ])->assertOk()
            ->assertJsonPath('success', true);

        $this->assertDatabaseHas('company_expenses', [
            'payment_type' => 14,
            'amount' => 250.75,
            'status' => 2,
            'remark' => 'Taxi',
        ]);
    }
}
