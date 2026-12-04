<?php

namespace Tests\Feature;

use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class LoanControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_guests_can_browse_loans_and_find_the_view_link(): void
    {
        $this->withoutVite();
        [$debtorId, $loanId] = $this->insertLoan();

        $response = $this->get(route('loans.index'));

        $response->assertOk()
            ->assertSeeText('Reyes, Ana')
            ->assertSeeText('monthly')
            ->assertSee(route('loans.show', $loanId));
    }

    public function test_guests_see_an_empty_state_when_there_are_no_loans(): void
    {
        $this->withoutVite();

        $this->get(route('loans.index'))
            ->assertOk()
            ->assertSeeText('No loans to display.');
    }

    public function test_guests_can_view_a_loans_recorded_payments(): void
    {
        $this->withoutVite();
        [, $loanId] = $this->insertLoan();

        $scheduleId = DB::table('payment_schedules')->insertGetId([
            'loan_id' => $loanId,
            'date' => '2026-12-01',
            'payable' => 1500,
            'principal' => 1000,
            'interest' => 500,
            'balance' => 0,
        ]);
        $paymentId = DB::table('payments')->insertGetId([
            'receipt_no' => 800000001,
            'paid_at' => '2026-12-01 10:30:00',
            'method' => 'cash',
            'amount' => 1500,
            'payor' => 'Ana Reyes',
        ]);
        DB::table('paid_payment_schedules')->insert([
            'payment_id' => $paymentId,
            'payment_schedule_id' => $scheduleId,
            'amount' => 1500,
            'principal' => 1000,
            'interest' => 500,
        ]);

        $response = $this->get(route('loans.show', $loanId));

        $response->assertOk()
            ->assertViewIs('loans.show')
            ->assertSeeText('800000001')
            ->assertSeeText('Ana Reyes')
            ->assertSeeText('₱1,500.00');
    }

    public function test_the_view_page_returns_not_found_for_a_missing_loan(): void
    {
        $this->get(route('loans.show', 1))->assertNotFound();
    }

    private function insertLoan(): array
    {
        $debtorId = DB::table('debtors')->insertGetId([
            'fname' => 'Ana',
            'lname' => 'Reyes',
            'barangay' => 'Poblacion',
            'town' => 'Dauis',
            'province' => 'Bohol',
            'email' => 'ana@example.test',
            'cell_no' => '09000000001',
            'reference' => 'Leo Reyes',
            'reference_no' => '09000000002',
            'occupation' => 'Teacher',
            'credit_limit' => 30000,
        ]);

        $loanId = DB::table('loans')->insertGetId([
            'debtor_id' => $debtorId,
            'type' => 'monthly',
            'principal' => 15000,
            'terms' => 12,
            'interest_rate' => 18,
            'start_date' => '2026-11-01',
            'end_date' => '2027-10-01',
            'status' => 'approved',
            'release_date' => '2026-11-01',
        ]);

        return [$debtorId, $loanId];
    }
}
