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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger("category_id")->nullable();
            $table->text("name");
            $table->unsignedInteger("stock");
            $table->unsignedDouble("price");
            $table->unsignedBigInteger("parent_id");
            $table->timestamps();

            $table->foreign("category_id")->references('id')->on("categories")->onUpdate("cascade")->nullOnDelete();
            $table->foreign("parent_id")->references('id')->on("products")->onUpdate("cascade")->onDelete("cascade");
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};