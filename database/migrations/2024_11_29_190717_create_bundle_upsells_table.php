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
        Schema::create('bundle_upsells', function (Blueprint $table) {
            $table->id();

            $table->unsignedBigInteger("bundle_id");
            $table->unsignedBigInteger("upsell_id");

            $table->foreign("bundle_id")->references('id')->on("bundles")->onUpdate("cascade")->onDelete("cascade");
            $table->foreign("upsell_id")->references('id')->on("products")->onUpdate("cascade")->onDelete("cascade");

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bundle_upsells');
    }
};