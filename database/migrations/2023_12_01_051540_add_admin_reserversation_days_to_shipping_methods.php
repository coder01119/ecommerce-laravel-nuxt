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
        Schema::table('shipping_methods', function (Blueprint $table) {
            //
            $table->unsignedInteger("admin_amount_days_before")->default(1);
            $table->unsignedInteger("admin_amount_days_after")->default(1);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('shipping_methods', function (Blueprint $table) {
            //
            $table->dropColumn("admin_amount_days_before");
            $table->dropColumn("admin_amount_days_after");
        });
    }
};
