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
        Schema::table('general_landings', function (Blueprint $table) {
            $table->string('leader_name')->nullable();
            $table->string('leader_position')->nullable();
            $table->text('leader_greeting')->nullable();
            $table->text('leader_photo')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('general_landings', function (Blueprint $table) {
            $table->dropColumn(['leader_name', 'leader_position', 'leader_greeting', 'leader_photo']);
        });
    }
};
