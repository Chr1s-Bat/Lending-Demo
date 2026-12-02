<?php

namespace Database\Seeders;

use App\Models\Debtor;
use App\Models\Loan;
use Illuminate\Database\Seeder;

class LendingSeeder extends Seeder
{
    public function run(): void
    {
        // Keep the original debtor from your screenshot
        $adrian = Debtor::updateOrCreate(
            ['id' => 158],
            [
                'last_name' => 'Abad',
                'first_name' => 'Adrian',
                'address' => 'Poblacion, Minglanilla, Cebu',
                'phone_number' => '09000000158',
            ]
        );

        Loan::updateOrCreate(
            ['id' => 250],
            [
                'debtor_id' => $adrian->id,
                'principal' => 31000.00,
                'type' => 'weekly',
                'terms' => 36,
                'balance' => 0,
            ]
        );

        Loan::updateOrCreate(
            ['id' => 251],
            [
                'debtor_id' => $adrian->id,
                'principal' => 21000.00,
                'type' => 'monthly',
                'terms' => 24,
                'balance' => 15470,
            ]
        );

        // Realistic local names and Cebu/Bohol addresses for 100 more debtors
        $firstNames = [
            'Juan', 'Maria', 'Jose', 'Ana', 'Mark', 'John', 'Grace', 'Angel', 'Christian', 'Kristine',
            'Ryan', 'Camille', 'Joshua', 'Nicole', 'Daniel', 'Andrea', 'Kevin', 'Bianca', 'Carlo', 'Jasmine',
            'Rafael', 'Trisha', 'Paolo', 'Bea', 'Miguel', 'Clarissa', 'Gabriel', 'Katrina', 'Angelo', 'Janelle',
            'Patrick', 'Mae', 'Kenneth', 'Hazel', 'Bryan', 'Rose', 'Vincent', 'Joy', 'Jerome', 'Denise'
        ];

        $lastNames = [
            'Reyes', 'Santos', 'Cruz', 'Bautista', 'Ocampo', 'Garcia', 'Mendoza', 'Torres', 'Tomas', 'Andrada',
            'Castillo', 'Flores', 'Villanueva', 'Ramos', 'Aquino', 'Navarro', 'Salazar', 'Dela Cruz', 'Morales', 'Castro',
            'Alvarez', 'Sarmiento', 'Pascual', 'Caballero', 'Villareal', 'Evangelista', 'Magbanua', 'Padilla', 'Soriano', 'Ferrer'
        ];

        $addresses = [
            'Poblacion, Minglanilla, Cebu',
            'Tunghaan, Minglanilla, Cebu',
            'Linao, Minglanilla, Cebu',
            'Pakigne, Minglanilla, Cebu',
            'Tabunok, Talisay City, Cebu',
            'Lawaan I, Talisay City, Cebu',
            'Poblacion, City of Naga, Cebu',
            'Inayagan, City of Naga, Cebu',
            'Lahug, Cebu City, Cebu',
            'Mabolo, Cebu City, Cebu',
            'Guadalupe, Cebu City, Cebu',
            'Banilad, Mandaue City, Cebu',
            'Subangdaku, Mandaue City, Cebu',
            'Pajo, Lapu-Lapu City, Cebu',
            'Marigondon, Lapu-Lapu City, Cebu',
            'Poblacion, Carcar City, Cebu',
            'Poblacion, San Fernando, Cebu',
            'Poblacion, Tubigon, Bohol',
            'Centro, Tagbilaran City, Bohol',
            'Poblacion, Consolacion, Cebu'
        ];

        $loanTypes = ['weekly', 'monthly'];
        $termsList = [12, 18, 24, 36];

        for ($i = 1; $i <= 100; $i++) {
            $debtor = Debtor::create([
                'first_name' => $firstNames[array_rand($firstNames)],
                'last_name' => $lastNames[array_rand($lastNames)],
                'address' => $addresses[array_rand($addresses)],
                'phone_number' => '09' . str_pad((string) rand(100000000, 999999999), 9, '0', STR_PAD_LEFT),
            ]);

            // Create 1 to 3 loans for each debtor
            $loanCount = rand(1, 3);
            for ($j = 0; $j < $loanCount; $j++) {
                $principal = rand(5, 50) * 1000;
                $balance = rand(0, 1) === 0 ? 0 : rand(1000, $principal);

                Loan::create([
                    'debtor_id' => $debtor->id,
                    'principal' => $principal,
                    'type' => $loanTypes[array_rand($loanTypes)],
                    'terms' => $termsList[array_rand($termsList)],
                    'balance' => $balance,
                ]);
            }
        }
    }
}
