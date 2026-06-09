<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('admin')->after('password');
            $table->unsignedBigInteger('cust_id')->nullable()->after('role');

            $table->foreign('cust_id')
                  ->references('cust_id')
                  ->on('customers')
                  ->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['cust_id']);
            $table->dropColumn(['role', 'cust_id']);
        });
    }
};
