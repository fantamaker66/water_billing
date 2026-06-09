<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('bills', function (Blueprint $table) {
            $table->id('bill_id');
            $table->unsignedBigInteger('cust_id');
            $table->unsignedBigInteger('meter_id');
            $table->decimal('amount', 10, 2);
            $table->date('date');
            $table->decimal('previous_reading', 10, 2)->default(0);
            $table->decimal('current_reading', 10, 2)->default(0);
            $table->decimal('rate_per_unit', 8, 2)->default(500.00);
            $table->enum('status', ['pending', 'paid', 'overdue'])->default('pending');
            $table->timestamps();

            $table->foreign('cust_id')
                  ->references('cust_id')
                  ->on('customers')
                  ->onDelete('cascade');

            $table->foreign('meter_id')
                  ->references('meter_id')
                  ->on('meters')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('bills');
    }
};
