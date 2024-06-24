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
        Schema::table('quote_product_items', function (Blueprint $table) {
            $table->unsignedBigInteger("parent_id")->nullable();
            $table->foreign("parent_id")->references('id')->on("quote_product_items")->onUpdate("cascade")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('quote_product_items', function (Blueprint $table) {
            //
        });
    }
};