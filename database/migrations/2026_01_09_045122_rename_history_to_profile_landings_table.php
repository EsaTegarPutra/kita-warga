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
        Schema::table('profile_landings', function (Blueprint $table) {
            $table->renameColumn('history', 'history_description');
            $table->text('history_picture')->nullable()->after('history_description');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('profile_landings', function (Blueprint $table) {
            $table->renameColumn('history_description', 'history');
            $table->dropColumn('history_picture');
        });
    }
};
