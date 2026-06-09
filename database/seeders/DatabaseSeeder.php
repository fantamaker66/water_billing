<?php

namespace Database\Seeders;

use App\Models\Bill;
use App\Models\Customer;
use App\Models\Meter;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    private const RATE_PER_UNIT = 500.00;

    public function run(): void
    {
        // Create admin user
        User::create([
            'name'     => 'Admin Operator',
            'username' => 'admin',
            'email'    => 'admin@waterbilling.rw',
            'password' => bcrypt('password'),
            'role'     => 'admin',
        ]);

        // Create sample customers
        $customers = [
            ['name' => 'Jean Pierre Habimana', 'address' => 'KN 14 Ave, Kacyiru, Kigali'],
            ['name' => 'Alice Mukamana',       'address' => 'KG 25 St, Kimihurura, Kigali'],
            ['name' => 'Patrick Niyonzima',     'address' => 'KK 45 Rd, Kicukiro, Kigali'],
            ['name' => 'Grace Uwimana',         'address' => 'KN 78 Blvd, Nyarutarama, Kigali'],
            ['name' => 'Emmanuel Hategeka',     'address' => 'KG 12 Ave, Gaculiro, Kigali'],
            ['name' => 'Diane Nyiransabimana',  'address' => 'KK 32 St, Gikondo, Kigali'],
            ['name' => 'Olivier Mugisha',       'address' => 'KN 56 Rd, Remera, Kigali'],
            ['name' => 'Sarah Uwase',           'address' => 'KG 8 Ave, Kiyovu, Kigali'],
        ];

        foreach ($customers as $data) {
            Customer::create($data);
        }

        // Create meters for each customer with varying readings
        $meterReadings = [1250.50, 850.75, 2100.00, 560.25, 1800.00, 950.60, 3200.00, 430.00];
        $customers = Customer::all();

        foreach ($customers as $index => $customer) {
            Meter::create([
                'cust_id' => $customer->cust_id,
                'reading' => $meterReadings[$index],
            ]);
        }

        // Generate historical bills for the past 3 months
        $meters = Meter::with('customer')->get();

        foreach ($meters as $meter) {
            $prevReading = 0;

            for ($month = 3; $month >= 1; $month--) {
                $currReading = $meter->reading - ((3 - $month) * 200) + rand(-30, 30);
                $currReading = max($prevReading + 50, $currReading);
                $consumption = $currReading - $prevReading;
                $amount = $consumption * self::RATE_PER_UNIT;

                $status = $month <= 1 ? 'paid' : (rand(0, 2) > 0 ? 'paid' : 'pending');

                Bill::create([
                    'cust_id'          => $meter->cust_id,
                    'meter_id'         => $meter->meter_id,
                    'amount'           => $amount,
                    'date'             => Carbon::now()->subMonths(3 - $month)->startOfMonth(),
                    'previous_reading' => $prevReading,
                    'current_reading'  => $currReading,
                    'rate_per_unit'    => self::RATE_PER_UNIT,
                    'status'           => $status,
                ]);

                $prevReading = $currReading;
            }
        }

        $this->command->info('Database seeded successfully!');
        $this->command->info('Admin login: username=admin, password=password');
    }
}
