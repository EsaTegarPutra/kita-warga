<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('populations', function (Blueprint $table) {
            $table->id();
            $table->string('kk_number')->index();
            $table->boolean('is_head_of_family')->default(false);
            $table->string('name');
            $table->string('nik', 16)->unique();
            $table->string('npwp')->nullable();
            $table->string('birth_place')->nullable();
            $table->date('birth_date')->nullable();
            $table->enum('gender', ['L', 'P'])->nullable(); // Laki / Perempuan
            $table->enum('blood_type', ['A', 'B', 'AB', 'O'])->nullable();
            $table->text('address')->nullable();
            $table->enum('religion', [
                'islam',
                'kristen',
                'katolik',
                'hindu',
                'budha',
                'konghucu',
                'lainnya'
            ])->nullable();
            $table->enum('education_level', [
                'tidak_sekolah',
                'sd',
                'smp',
                'sma',
                'd3',
                's1',
                's2',
                's3'
            ])->nullable();
            $table->string('education_institution_name')->nullable();
            $table->string('education_major')->nullable();
            $table->boolean('is_employed')->default(false);
            $table->string('occupation')->nullable();
            $table->enum('nationality', ['WNI', 'WNA'])->default('WNI');
            $table->enum('marital_status', [
                'belum_menikah',
                'menikah',
                'cerai_hidup',
                'cerai_mati'
            ])->nullable();
            $table->enum('family_role', [
                'kepala_keluarga',
                'istri',
                'anak',
                'orang_tua',
                'saudara',
                'lainnya'
            ])->default('lainnya');
            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('populations');
    }
};
