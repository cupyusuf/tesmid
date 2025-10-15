<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $customers = [
            [
                'name' => 'Budi Santoso',
                'email' => 'budi.santoso@example.com',
                'phone_number' => '08123456789',
                'address' => 'Jl. Sudirman No. 123, Jakarta'
            ],
            [
                'name' => 'Siti Rahayu',
                'email' => 'siti.rahayu@example.com',
                'phone_number' => '08234567890',
                'address' => 'Jl. Gatot Subroto No. 45, Bandung'
            ],
            [
                'name' => 'Ahmad Fauzi',
                'email' => 'ahmad.fauzi@example.com',
                'phone_number' => '08345678901',
                'address' => 'Jl. Diponegoro No. 78, Surabaya'
            ]
        ];

        foreach ($customers as $customer) {
            Customer::create($customer);
        }
    }
}
