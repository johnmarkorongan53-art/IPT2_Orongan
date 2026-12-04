<x-layouts.app title="Loan {{ $loan->id }}">
    <div class="flex flex-col gap-6">
        <div>
            <a href="{{ route('loans.index') }}" class="text-sm font-semibold text-teal-700 hover:underline dark:text-teal-300">← Back to loans</a>
            <h1 class="mt-3 text-3xl font-semibold tracking-tight sm:text-4xl">Loan #{{ $loan->id }}</h1>
        </div>

        <dl class="grid grid-cols-1 gap-4 rounded-xl border border-stone-200 bg-white p-5 sm:grid-cols-2 lg:grid-cols-4 dark:border-stone-800 dark:bg-stone-900">
            <div><dt class="text-sm text-stone-500">Debtor</dt><dd class="mt-1 font-semibold">{{ $loan->debtor->lname }}, {{ $loan->debtor->fname }}</dd></div>
            <div><dt class="text-sm text-stone-500">Type</dt><dd class="mt-1 font-semibold capitalize">{{ $loan->type }}</dd></div>
            <div><dt class="text-sm text-stone-500">Terms</dt><dd class="mt-1 font-semibold">{{ $loan->terms }}</dd></div>
            <div><dt class="text-sm text-stone-500">Principal</dt><dd class="mt-1 font-semibold">₱{{ number_format($loan->principal, 2) }}</dd></div>
            <div><dt class="text-sm text-stone-500">Interest Rate</dt><dd class="mt-1 font-semibold">{{ number_format($loan->interest_rate, 2) }}%</dd></div>
            <div><dt class="text-sm text-stone-500">Release Date</dt><dd class="mt-1 font-semibold">{{ $loan->release_date->format('M d, Y') }}</dd></div>
            <div><dt class="text-sm text-stone-500">Status</dt><dd class="mt-1 font-semibold capitalize">{{ $loan->status }}</dd></div>
        </dl>

        <section class="flex flex-col gap-3">
            <h2 class="text-xl font-semibold">Recorded Payments</h2>
            <div class="overflow-x-auto rounded-xl border border-stone-200 bg-white dark:border-stone-800 dark:bg-stone-900">
                <table class="w-full whitespace-nowrap text-left text-sm">
                    <thead class="border-b border-stone-200 bg-stone-50 dark:border-stone-800 dark:bg-stone-900">
                        <tr><th class="px-5 py-3">Date</th><th class="px-5 py-3">OR No</th><th class="px-5 py-3">Payee</th><th class="px-5 py-3 text-right">Amount</th></tr>
                    </thead>
                    <tbody class="divide-y divide-stone-200 dark:divide-stone-800">
                        @forelse ($payments as $payment)
                            <tr><td class="px-5 py-4">{{ $payment->paid_at->format('M d, Y') }}</td><td class="px-5 py-4 tabular-nums">{{ $payment->receipt_no }}</td><td class="px-5 py-4">{{ $payment->payor }}</td><td class="px-5 py-4 text-right tabular-nums">₱{{ number_format($payment->amount, 2) }}</td></tr>
                        @empty
                            <tr><td colspan="4" class="px-5 py-10 text-center text-stone-600 dark:text-stone-400">No payments recorded.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>
    </div>
</x-layouts.app>
