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
        Schema::create('shipping_method_packing_items', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("shipping_method_id");
            $table->text("name");
            $table->unsignedBigInteger("count")->default(1);
            $table->timestamps();

            $table->foreign("shipping_method_id")->references("id")->on("shipping_methods");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('shipping_method_packing_items');
    }
};
