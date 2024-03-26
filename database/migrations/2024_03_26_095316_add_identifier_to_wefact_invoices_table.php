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
        Schema::table('wefact_invoices', function (Blueprint $table) {
            $table->string("identifier", 255);
            $table->unsignedBigInteger("status");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('wefact_invoices', function (Blueprint $table) {
            //
        });
    }
};
