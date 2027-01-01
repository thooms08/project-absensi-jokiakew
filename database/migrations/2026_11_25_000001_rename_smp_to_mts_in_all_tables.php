<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Rename nilai enum 'smp' → 'mts' di semua tabel yang sudah berjalan:
     *   - users.role          : guru_smp → guru_mts, murid_smp → murid_mts
     *   - verifikasi.role     : guru_smp → guru_mts, murid_smp → murid_mts
     *   - mapel.jenis_sekolah : smp → mts
     *   - kelas.jenis_sekolah : smp → mts
     */
    public function up(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            /* ── users ── */
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('guru_smk','guru_smp','guru_mts','murid_smk','murid_smp','murid_mts','admin') NOT NULL DEFAULT 'admin'");
            DB::statement("UPDATE users SET role = 'guru_mts'  WHERE role = 'guru_smp'");
            DB::statement("UPDATE users SET role = 'murid_mts' WHERE role = 'murid_smp'");
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('guru_smk','guru_mts','murid_smk','murid_mts','admin') NOT NULL DEFAULT 'admin'");

            /* ── verifikasi ── */
            DB::statement("ALTER TABLE verifikasi MODIFY COLUMN role ENUM('guru_smk','guru_smp','guru_mts','murid_smk','murid_smp','murid_mts') NOT NULL DEFAULT 'guru_smk'");
            DB::statement("UPDATE verifikasi SET role = 'guru_mts'  WHERE role = 'guru_smp'");
            DB::statement("UPDATE verifikasi SET role = 'murid_mts' WHERE role = 'murid_smp'");
            DB::statement("ALTER TABLE verifikasi MODIFY COLUMN role ENUM('guru_smk','guru_mts','murid_smk','murid_mts') NOT NULL DEFAULT 'guru_smk'");

            /* ── mapel ── */
            DB::statement("ALTER TABLE mapel MODIFY COLUMN jenis_sekolah ENUM('smk','smp','mts') NOT NULL DEFAULT 'smk'");
            DB::statement("UPDATE mapel SET jenis_sekolah = 'mts' WHERE jenis_sekolah = 'smp'");
            DB::statement("ALTER TABLE mapel MODIFY COLUMN jenis_sekolah ENUM('smk','mts') NOT NULL DEFAULT 'smk'");

            /* ── kelas ── */
            DB::statement("ALTER TABLE kelas MODIFY COLUMN jenis_sekolah ENUM('smk','smp','mts') NOT NULL DEFAULT 'smk'");
            DB::statement("UPDATE kelas SET jenis_sekolah = 'mts' WHERE jenis_sekolah = 'smp'");
            DB::statement("ALTER TABLE kelas MODIFY COLUMN jenis_sekolah ENUM('smk','mts') NOT NULL DEFAULT 'smk'");

        } else {
            /* ── SQLite: cukup UPDATE data, tipe TEXT ── */
            DB::table('users')->where('role', 'guru_smp')->update(['role' => 'guru_mts']);
            DB::table('users')->where('role', 'murid_smp')->update(['role' => 'murid_mts']);
            DB::table('verifikasi')->where('role', 'guru_smp')->update(['role' => 'guru_mts']);
            DB::table('verifikasi')->where('role', 'murid_smp')->update(['role' => 'murid_mts']);
            DB::table('mapel')->where('jenis_sekolah', 'smp')->update(['jenis_sekolah' => 'mts']);
            DB::table('kelas')->where('jenis_sekolah', 'smp')->update(['jenis_sekolah' => 'mts']);

            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['guru_smk', 'guru_mts', 'murid_smk', 'murid_mts', 'admin'])
                      ->default('admin')->change();
            });
            Schema::table('verifikasi', function (Blueprint $table) {
                $table->enum('role', ['guru_smk', 'guru_mts', 'murid_smk', 'murid_mts'])
                      ->default('guru_smk')->change();
            });
            Schema::table('mapel', function (Blueprint $table) {
                $table->enum('jenis_sekolah', ['smk', 'mts'])->default('smk')->change();
            });
            Schema::table('kelas', function (Blueprint $table) {
                $table->enum('jenis_sekolah', ['smk', 'mts'])->default('smk')->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('guru_smk','guru_smp','guru_mts','murid_smk','murid_smp','murid_mts','admin') NOT NULL DEFAULT 'admin'");
            DB::statement("UPDATE users SET role = 'guru_smp'  WHERE role = 'guru_mts'");
            DB::statement("UPDATE users SET role = 'murid_smp' WHERE role = 'murid_mts'");
            DB::statement("ALTER TABLE users MODIFY COLUMN role ENUM('guru_smk','guru_smp','murid_smk','murid_smp','admin') NOT NULL DEFAULT 'admin'");

            DB::statement("ALTER TABLE verifikasi MODIFY COLUMN role ENUM('guru_smk','guru_smp','guru_mts','murid_smk','murid_smp','murid_mts') NOT NULL DEFAULT 'guru_smk'");
            DB::statement("UPDATE verifikasi SET role = 'guru_smp'  WHERE role = 'guru_mts'");
            DB::statement("UPDATE verifikasi SET role = 'murid_smp' WHERE role = 'murid_mts'");
            DB::statement("ALTER TABLE verifikasi MODIFY COLUMN role ENUM('guru_smk','guru_smp','murid_smk','murid_smp') NOT NULL DEFAULT 'guru_smk'");

            DB::statement("ALTER TABLE mapel MODIFY COLUMN jenis_sekolah ENUM('smk','smp','mts') NOT NULL DEFAULT 'smk'");
            DB::statement("UPDATE mapel SET jenis_sekolah = 'smp' WHERE jenis_sekolah = 'mts'");
            DB::statement("ALTER TABLE mapel MODIFY COLUMN jenis_sekolah ENUM('smk','smp') NOT NULL DEFAULT 'smk'");

            DB::statement("ALTER TABLE kelas MODIFY COLUMN jenis_sekolah ENUM('smk','smp','mts') NOT NULL DEFAULT 'smk'");
            DB::statement("UPDATE kelas SET jenis_sekolah = 'smp' WHERE jenis_sekolah = 'mts'");
            DB::statement("ALTER TABLE kelas MODIFY COLUMN jenis_sekolah ENUM('smk','smp') NOT NULL DEFAULT 'smk'");

        } else {
            DB::table('users')->where('role', 'guru_mts')->update(['role' => 'guru_smp']);
            DB::table('users')->where('role', 'murid_mts')->update(['role' => 'murid_smp']);
            DB::table('verifikasi')->where('role', 'guru_mts')->update(['role' => 'guru_smp']);
            DB::table('verifikasi')->where('role', 'murid_mts')->update(['role' => 'murid_smp']);
            DB::table('mapel')->where('jenis_sekolah', 'mts')->update(['jenis_sekolah' => 'smp']);
            DB::table('kelas')->where('jenis_sekolah', 'mts')->update(['jenis_sekolah' => 'smp']);

            Schema::table('users', function (Blueprint $table) {
                $table->enum('role', ['guru_smk', 'guru_smp', 'murid_smk', 'murid_smp', 'admin'])
                      ->default('admin')->change();
            });
            Schema::table('verifikasi', function (Blueprint $table) {
                $table->enum('role', ['guru_smk', 'guru_smp', 'murid_smk', 'murid_smp'])
                      ->default('guru_smk')->change();
            });
            Schema::table('mapel', function (Blueprint $table) {
                $table->enum('jenis_sekolah', ['smk', 'smp'])->default('smk')->change();
            });
            Schema::table('kelas', function (Blueprint $table) {
                $table->enum('jenis_sekolah', ['smk', 'smp'])->default('smk')->change();
            });
        }
    }
};
