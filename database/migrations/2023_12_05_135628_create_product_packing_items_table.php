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
        Schema::create('product_packing_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("product_id");
            $table->text("name");
            $table->unsignedBigInteger("count")->nullable();
            $table->unsignedBigInteger("linked_product_id")->nullable();
            $table->unsignedBigInteger("sort")->default(1);
            $table->timestamps();

            $table->foreign("product_id")->references("id")->on("products");
            $table->foreign("linked_product_id")->references("id")->on("products");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('product_packing_items');
    }
};
