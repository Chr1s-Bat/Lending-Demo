<?php

namespace Database\Seeders;

use App\Models\Collection;
use App\Models\Debtor;
use App\Models\Installment;
use App\Models\Loan;
use App\Models\PaymentAllocation;
use Carbon\Carbon;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class DailyCollectionSeeder extends Seeder
{
    public function run(): void
    {
        $datesToSeed = [
            '2026-12-09',
            '2026-08-05',
        ];

        $oldCollections = Collection::whereIn(DB::raw('DATE(collected_at)'), $datesToSeed)->get();
        foreach ($oldCollections as $old) {
            $old->allocations()->delete();
            $old->delete();
        }

        // Keep Jose Matalo's reference entry on 2026-08-05
        $debtor = Debtor::firstOrCreate(
            ['first_name' => 'Jose', 'last_name' => 'Matalo'],
            [
                'address' => 'Poblacion, Tubigon, Bohol',
                'phone_number' => '09123451234',
            ]
        );

        $loan = Loan::updateOrCreate(
            ['id' => 12345],
            [
                'debtor_id' => $debtor->id,
                'principal' => 25200.00,
                'type' => 'monthly',
                'terms' => 12,
                'balance' => 1300.00,
            ]
        );

        $inst1 = Installment::updateOrCreate(
            ['id' => 3345],
            [
                'loan_id' => $loan->id,
                'due_date' => '2026-06-05',
                'amount_due' => 2100.00,
                'balance' => 0.00,
            ]
        );

        $inst2 = Installment::updateOrCreate(
            ['id' => 3346],
            [
                'loan_id' => $loan->id,
                'due_date' => '2026-07-05',
                'amount_due' => 2100.00,
                'balance' => 0.00,
            ]
        );

        $inst3 = Installment::updateOrCreate(
            ['id' => 3347],
            [
                'loan_id' => $loan->id,
                'due_date' => '2026-08-05',
                'amount_due' => 2100.00,
                'balance' => 1300.00,
            ]
        );

        $joseCollection = Collection::create([
            'loan_id' => $loan->id,
            'collected_at' => '2026-08-05 09:05:55',
            'amount' => 5000.00,
        ]);

        PaymentAllocation::create([
            'collection_id' => $joseCollection->id,
            'installment_id' => $inst1->id,
            'amount_allocated' => 2100.00,
            'remaining_balance' => 0.00,
        ]);

        PaymentAllocation::create([
            'collection_id' => $joseCollection->id,
            'installment_id' => $inst2->id,
            'amount_allocated' => 2100.00,
            'remaining_balance' => 0.00,
        ]);

        PaymentAllocation::create([
            'collection_id' => $joseCollection->id,
            'installment_id' => $inst3->id,
            'amount_allocated' => 800.00,
            'remaining_balance' => 1300.00,
        ]);

        $existingLoans = Loan::with('debtor')
            ->whereHas('debtor')
            ->get();

        if ($existingLoans->isEmpty()) {
            return;
        }

        // Seed 100 collections on each date (2026-12-09 and 2026-08-05)
        foreach ($datesToSeed as $targetDate) {
            for ($i = 0; $i < 100; $i++) {
                $currentLoan = $existingLoans[$i % $existingLoans->count()];

                $hour = rand(8, 17);
                $minute = rand(0, 59);
                $second = rand(0, 59);
                $collectedAt = sprintf('%s %02d:%02d:%02d', $targetDate, $hour, $minute, $second);

                $randomDates = [];
                while (count($randomDates) < 3) {
                    $candidateDate = Carbon::create(2024, 1, 1)
                        ->addDays(rand(0, 1460))
                        ->format('Y-m-d');
                    $randomDates[$candidateDate] = true;
                }
                $datesList = array_keys($randomDates);
                sort($datesList);

                $totalCollectionAmount = 0;
                $allocationRecords = [];

                foreach ($datesList as $dueDate) {
                    $amountDue = rand(8, 45) * 100;

                    if (rand(0, 1) === 1) {
                        $paidAmount = $amountDue;
                        $remainingBalance = 0;
                    } else {
                        $paidAmount = rand(2, max(2, (int) ($amountDue / 100) - 1)) * 100;
                        $remainingBalance = $amountDue - $paidAmount;
                    }

                    $totalCollectionAmount += $paidAmount;

                    $installment = Installment::create([
                        'loan_id' => $currentLoan->id,
                        'due_date' => $dueDate,
                        'amount_due' => $amountDue,
                        'balance' => $remainingBalance,
                    ]);

                    $allocationRecords[] = [
                        'installment_id' => $installment->id,
                        'amount_allocated' => $paidAmount,
                        'remaining_balance' => $remainingBalance,
                    ];
                }

                $collection = Collection::create([
                    'loan_id' => $currentLoan->id,
                    'collected_at' => $collectedAt,
                    'amount' => $totalCollectionAmount,
                ]);

                foreach ($allocationRecords as $alloc) {
                    PaymentAllocation::create([
                        'collection_id' => $collection->id,
                        'installment_id' => $alloc['installment_id'],
                        'amount_allocated' => $alloc['amount_allocated'],
                        'remaining_balance' => $alloc['remaining_balance'],
                    ]);
                }
            }
        }
    }
}