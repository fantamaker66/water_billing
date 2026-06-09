<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('meters', function (Blueprint $table) {
            $table->id('meter_id');
            $table->unsignedBigInteger('cust_id');
            $table->decimal('reading', 10, 2)->default(0);
            $table->timestamps();

            $table->foreign('cust_id')
                  ->references('cust_id')
                  ->on('customers')
                  ->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('meters');
    }
};
