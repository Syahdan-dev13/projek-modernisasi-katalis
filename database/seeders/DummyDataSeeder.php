<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DummyDataSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $faker = \Faker\Factory::create('id_ID');

        // Create Customers
        for ($i = 0; $i < 20; $i++) {
            $customer = \App\Models\Customer::create([
                'company' => $faker->company,
                'name' => $faker->name,
                'category' => $faker->randomElement(['Petani', 'Mahasiswa', 'Instansi', 'Perusahaan']),
                'email' => $faker->unique()->safeEmail,
                'phone' => $faker->phoneNumber,
                'address' => $faker->address,
                'is_mou' => $faker->boolean,
                'status' => 'Active',
            ]);

            // Create Requests for each customer
            for ($j = 0; $j < rand(1, 5); $j++) {
                \App\Models\TestingRequest::create([
                    'customer_id' => $customer->id,
                    'document_no' => 'REQ-' . date('Ymd') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT),
                    'type' => $faker->randomElement(['Pengujian Benih', 'Pengujian Tanah', 'Pengujian Pupuk', 'Pengujian Residu Pestisida']),
                    'sample_name' => $faker->words(3, true),
                    'size' => rand(10, 1000),
                    'unit' => $faker->randomElement(['g', 'kg', 'ml', 'liter']),
                    'status' => $faker->randomElement(['Permohonan Baru', 'Menunggu Pembayaran', 'Dalam Proses Pengujian', 'LHP Selesai']),
                    'total' => rand(100000, 5000000),
                    'notes' => $faker->boolean(20) ? $faker->sentence : null,
                    'paid_at' => $faker->boolean(50) ? now()->subDays(rand(1, 10)) : null,
                    'estimation_dt' => now()->addDays(rand(5, 14)),
                ]);
            }
        }

        // Create FAQs
        for ($k = 0; $k < 5; $k++) {
            \App\Models\Faq::create([
                'question' => $faker->sentence() . '?',
                'answer' => $faker->paragraph(),
                'is_active' => true,
            ]);
        }
    }
}
