<?php

namespace App\Console\Commands;

use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

#[Signature('app:migrate-legacy-data')]
#[Description('Migrate legacy data from old tables (cms_*, *_old, requests) to new clean Laravel tables')]
class MigrateLegacyData extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        $this->info('Starting legacy data migration...');

        // Disable foreign key checks for truncation and insertion
        Schema::disableForeignKeyConstraints();

        // Define the migration steps
        $steps = [
            'provinces' => function () {
                DB::table('provinces')->truncate();
                $items = DB::table('cms_provinsis')->where('id', 12)->get();
                foreach ($items as $item) {
                    DB::table('provinces')->insert([
                        'id' => $item->id,
                        'kd_prov' => $item->kd_prov,
                        'name' => $item->name,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'cities' => function () {
                DB::table('cities')->truncate();
                $items = DB::table('cms_kabupatens')->where('id_cms_provinsis', 12)->get();
                foreach ($items as $item) {
                    DB::table('cities')->insert([
                        'id' => $item->id,
                        'province_id' => $item->id_cms_provinsis,
                        'kd_prov' => $item->kd_prov,
                        'kd_kab' => $item->kd_kab,
                        'name' => $item->name,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'users' => function () {
                DB::table('users')->truncate();
                $items = DB::table('cms_users')->where('id_cms_privileges', '!=', 5)->get();
                foreach ($items as $item) {
                    DB::table('users')->insert([
                        'id' => $item->id,
                        'name' => $item->name ?? $item->email ?? 'User ' . $item->id,
                        'email' => $item->email ?? 'staff' . $item->id . '@katalisbptph.com',
                        'password' => $item->password ?? bcrypt('password'),
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'customers' => function () {
                DB::table('customers')->truncate();
                $items = DB::table('cms_users')->where('id_cms_privileges', 5)->get();
                foreach ($items as $item) {
                    DB::table('customers')->insert([
                        'id' => $item->id,
                        'company' => $item->company,
                        'name' => $item->name ?? $item->email ?? 'Customer ' . $item->id,
                        'category' => $item->kategori,
                        'email' => $item->email ?? 'customer' . $item->id . '@katalisbptph.com',
                        'phone' => $item->phone,
                        'address' => $item->address,
                        'is_mou' => $item->is_mou ?? 0,
                        'status' => $item->status ?? 'Active',
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'information_categories' => function () {
                DB::table('information_categories')->truncate();
                $items = DB::table('cms_information_categories')->get();
                foreach ($items as $item) {
                    DB::table('information_categories')->insert([
                        'id' => $item->id,
                        'name' => $item->name,
                        'status' => $item->status ?? 'Active',
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'informations' => function () {
                DB::table('informations')->truncate();
                $items = DB::table('cms_informations')->get();
                foreach ($items as $item) {
                    DB::table('informations')->insert([
                        'id' => $item->id,
                        'information_category_id' => $item->id_cms_information_categories,
                        'name' => $item->name,
                        'description' => $item->description,
                        'file' => $item->file,
                        'url' => $item->url,
                        'status' => $item->status ?? 'Active',
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'parameters' => function () {
                DB::table('parameters')->truncate();
                $items = DB::table('parameters_old')->get();
                foreach ($items as $item) {
                    DB::table('parameters')->insert([
                        'id' => $item->id,
                        'type' => $item->type,
                        'parameter' => $item->parameter,
                        'noik' => $item->noik,
                        'price' => $item->price,
                        'status' => $item->status ?? 'Active',
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'faqs' => function () {
                DB::table('faqs')->truncate();
                $items = DB::table('faqs_old')->get();
                foreach ($items as $item) {
                    DB::table('faqs')->insert([
                        'id' => $item->id,
                        'question' => $item->question,
                        'answer' => $item->answer,
                        'is_active' => (isset($item->status) && $item->status === 'Active') ? 1 : 0,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'testing_requests' => function () {
                DB::table('testing_requests')->truncate();
                $items = DB::table('requests')->get();
                foreach ($items as $item) {
                    DB::table('testing_requests')->insert([
                        'id' => $item->id,
                        'customer_id' => $item->id_cms_users,
                        'document_no' => $item->document_no,
                        'type' => $item->type,
                        'sample_name' => $item->name,
                        'size' => $item->size ?? 0,
                        'unit' => $item->unit ?? 'g',
                        'status' => $item->status ?? 'Permohonan Baru',
                        'total' => $item->total ?? 0,
                        'notes' => $item->notes,
                        'paid_at' => $item->paid_at,
                        'estimation_dt' => $item->estimation_dt,
                        'result_description' => $item->kesimpulan,
                        'test_date' => $item->ready_test_at,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'analyst_tasks' => function () {
                DB::table('analyst_tasks')->truncate();
                $items = DB::table('analyst_tasks_old')->get();
                foreach ($items as $item) {
                    DB::table('analyst_tasks')->insert([
                        'id' => $item->id,
                        'testing_request_id' => $item->request_id,
                        'analyst_id' => $item->id_cms_analyst,
                        'staff_id' => $item->id_cms_staff,
                        'parameter' => $item->parameter,
                        'metode' => $item->metode,
                        'harga_text' => $item->harga_text,
                        'harga' => $item->harga,
                        'noik' => $item->noik,
                        'status' => $item->status,
                        'ready_test_at' => $item->ready_test_at,
                        'finish_test_at' => $item->finish_test_at,
                        'attachment' => $item->attachment,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'ratings' => function () {
                DB::table('ratings')->truncate();
                $items = DB::table('ratings_old')->get();
                foreach ($items as $item) {
                    DB::table('ratings')->insert([
                        'id' => $item->id,
                        'customer_id' => $item->id_cms_users,
                        'testing_request_id' => $item->request_id,
                        'questions' => $item->questions,
                        'notes' => $item->notes,
                        'rating' => $item->rating,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
            'histories' => function () {
                DB::table('histories')->truncate();
                $items = DB::table('histories_old')->get();
                foreach ($items as $item) {
                    DB::table('histories')->insert([
                        'id' => $item->id,
                        'testing_request_id' => $item->request_id,
                        'user_id' => $item->id_cms_users,
                        'notes' => $item->notes,
                        'created_at' => $item->created_at ?? now(),
                        'updated_at' => $item->updated_at ?? now(),
                    ]);
                }
                return count($items);
            },
        ];

        foreach ($steps as $tableName => $migrationLogic) {
            $this->info("Migrating table '{$tableName}'...");
            try {
                $count = $migrationLogic();
                $this->info("Success: Migrated {$count} records to '{$tableName}'.");
            } catch (\Exception $e) {
                $this->error("Error migrating table '{$tableName}': " . $e->getMessage());
            }
        }

        Schema::enableForeignKeyConstraints();
        $this->info('Legacy data migration completed successfully!');
    }
}
