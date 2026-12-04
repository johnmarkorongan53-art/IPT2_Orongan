<?php

namespace App\Http\Controllers;

use App\Models\Loan;
use App\Models\Payment;
use Illuminate\View\View;

class LoanController extends Controller
{
    public function index(): View
    {
        $loans = Loan::query()
            ->with('debtor:id,fname,lname')
            ->orderByDesc('id')
            ->paginate(25);

        return view('loans.index', ['loans' => $loans]);
    }

    public function show(Loan $loan): View
    {
        $loan->load('debtor', 'paymentSchedules');

        $scheduleIds = $loan->paymentSchedules->pluck('id');
        $payments = Payment::query()
            ->whereHas('paidPaymentSchedules', function ($query) use ($scheduleIds): void {
                $query->whereIn('payment_schedule_id', $scheduleIds);
            })
            ->orderByDesc('paid_at')
            ->orderByDesc('id')
            ->get();

        return view('loans.show', ['loan' => $loan, 'payments' => $payments]);
    }
}
