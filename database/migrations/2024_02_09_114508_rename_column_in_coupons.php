<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('coupons', function ($table) {
            $table->string('expired_at')->nullable();
        });

        DB::table('coupons')->update([
            'expired_at' => DB::raw('experied_at')
        ]);

        Schema::table('coupons', function ($table) {
            $table->dropColumn('experied_at');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('coupons', function (Blueprint $table) {
            //
        });
    }
};
