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
        // 1. Buat ENUM type kalau belum ada
        DB::statement("
        DO $$
        BEGIN
            IF NOT EXISTS (SELECT 1 FROM pg_type WHERE typname = 'employment_status') THEN
                CREATE TYPE employment_status AS ENUM ('bekerja', 'belum_bekerja');
            END IF;
        END
        $$;
    ");

        // 2. Ubah kolom ke ENUM + CAST EXPLICIT
        DB::statement("
        ALTER TABLE populations
        ALTER COLUMN is_employed DROP DEFAULT,
        ALTER COLUMN is_employed TYPE employment_status
        USING (
            CASE
                WHEN is_employed::text IN ('1', 'true', 't') THEN 'bekerja'::employment_status
                ELSE 'belum_bekerja'::employment_status
            END
        );
    ");
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::statement("
        ALTER TABLE populations
        ALTER COLUMN is_employed TYPE boolean
        USING (
            CASE
                WHEN is_employed = 'bekerja' THEN true
                ELSE false
            END
        );
    ");

        DB::statement("DROP TYPE IF EXISTS employment_status;");
    }

};
