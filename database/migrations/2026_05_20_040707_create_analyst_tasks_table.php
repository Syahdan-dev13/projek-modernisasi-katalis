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
        Schema::create('analyst_tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('testing_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('analyst_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('staff_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('parameter');
            $table->string('metode');
            $table->string('harga_text');
            $table->integer('harga');
            $table->string('noik')->nullable();
            $table->string('status');
            $table->timestamp('ready_test_at')->nullable();
            $table->timestamp('finish_test_at')->nullable();
            $table->string('attachment')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('analyst_tasks');
    }
};
