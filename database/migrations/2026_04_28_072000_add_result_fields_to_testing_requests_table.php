<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('testing_requests', function (Blueprint $table) {
            $table->text('result_description')->nullable();
            $table->date('test_date')->nullable();
            $table->string('lab_head_name')->nullable()->default('Kepala Laboratorium');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('testing_requests', function (Blueprint $table) {
            $table->dropColumn(['result_description', 'test_date', 'lab_head_name']);
        });
    }
};
