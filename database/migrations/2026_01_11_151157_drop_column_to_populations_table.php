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
        Schema::table('populations', function (Blueprint $table) {
            $table->dropColumn('education_institution_name');
            $table->dropColumn('education_major');
            $table->dropColumn('kk_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('populations', function (Blueprint $table) {
            $table->string('education_institution_name')->nullable();
            $table->string('education_major')->nullable();
            $table->string('kk_type')->nullable();
        });
    }
};
