<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Ubah enum role users: [guru, murid, admin] → [guru_smk, guru_mts, murid_smk, murid_mts, admin]
     * Ubah enum role verifikasi: [guru, murid]   → [guru_smk, guru_mts, murid_smk, murid_mts]
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            /* ── MySQL: gunakan MODIFY COLUMN untuk ubah ENUM ── */

            /* Step 1 — Perluas ENUM sementara agar menerima nilai lama + baru */
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('guru','murid','admin','guru_smk','guru_mts','murid_smk','murid_mts') NOT NULL DEFAULT 'admin'");
            DB::statement("ALTER TABLE verifikasi MODIFY COLUMN role ENUM('guru','murid','guru_smk','guru_mts','murid_smk','murid_mts') NOT NULL DEFAULT 'guru'");

            /* Step 2 — Migrasi data lama */
            DB::statement("UPDATE users      SET role = 'guru_smk'  WHERE role = 'guru'");
            DB::statement("UPDATE users      SET role = 'murid_smk' WHERE role = 'murid'");
            DB::statement("UPDATE verifikasi SET role = 'guru_smk'  WHERE role = 'guru'");
            DB::statement("UPDATE verifikasi SET role = 'murid_smk' WHERE role = 'murid'");

            /* Step 3 — Persempit ke enum final */
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('guru_smk','guru_mts','murid_smk','murid_mts','admin') NOT NULL DEFAULT 'admin'");
            DB::statement("ALTER TABLE verifikasi MODIFY COLUMN role ENUM('guru_smk','guru_mts','murid_smk','murid_mts') NOT NULL DEFAULT 'guru_smk'");

        } else {
            /* ── SQLite / driver lain: gunakan Schema Builder ── */

            /* Migrasi data */
            DB::table('users')->where('role', 'guru')->update(['role' => 'guru_smk']);
            DB::table('users')->where('role', 'murid')->update(['role' => 'murid_smk']);
            DB::table('verifikasi')->where('role', 'guru')->update(['role' => 'guru_smk']);
            DB::table('verifikasi')->where('role', 'murid')->update(['role' => 'murid_smk']);

            /* Ubah tipe kolom via Schema Builder */
            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['guru_smk', 'guru_mts', 'murid_smk', 'murid_mts', 'admin'])
                      ->default('admin')
                      ->change();
            });

            Schema::table('verifikasi', function (Blueprint $table) {
                $table->enum('role', ['guru_smk', 'guru_mts', 'murid_smk', 'murid_mts'])
                      ->default('guru_smk')
                      ->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("UPDATE users      SET role = 'guru'  WHERE role IN ('guru_smk','guru_mts')");
            DB::statement("UPDATE users      SET role = 'murid' WHERE role IN ('murid_smk','murid_mts')");
            DB::statement("UPDATE verifikasi SET role = 'guru'  WHERE role IN ('guru_smk','guru_mts')");
            DB::statement("UPDATE verifikasi SET role = 'murid' WHERE role IN ('murid_smk','murid_mts')");

            DB::statement("ALTER TABLE users      MODIFY COLUMN role ENUM('guru','murid','admin') NOT NULL DEFAULT 'admin'");
            DB::statement("ALTER TABLE verifikasi MODIFY COLUMN role ENUM('guru','murid') NOT NULL DEFAULT 'guru'");

        } else {
            DB::table('users')->whereIn('role', ['guru_smk', 'guru_mts'])->update(['role' => 'guru']);
            DB::table('users')->whereIn('role', ['murid_smk', 'murid_mts'])->update(['role' => 'murid']);
            DB::table('verifikasi')->whereIn('role', ['guru_smk', 'guru_mts'])->update(['role' => 'guru']);
            DB::table('verifikasi')->whereIn('role', ['murid_smk', 'murid_mts'])->update(['role' => 'murid']);

            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['guru', 'murid', 'admin'])->default('admin')->change();
            });

            Schema::table('verifikasi', function (Blueprint $table) {
                $table->enum('role', ['guru', 'murid'])->default('guru')->change();
            });
        }
    }
};
