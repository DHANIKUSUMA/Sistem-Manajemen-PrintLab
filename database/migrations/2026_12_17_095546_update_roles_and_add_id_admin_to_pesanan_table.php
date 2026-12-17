<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. Hapus semua user lama yang menggunakan login (role = pengguna)
        DB::table('users')->where('role', 'pengguna')->delete();

        // 2. Lepas constraint enum lama di PostgreSQL jika ada, lalu ubah role 'admin' lama -> 'superadmin'
        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
            DB::table('users')->where('role', 'admin')->update(['role' => 'superadmin']);
            DB::statement("ALTER TABLE users ALTER COLUMN role TYPE VARCHAR(30)");
            DB::statement("ALTER TABLE users ALTER COLUMN role SET DEFAULT 'admin'");
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('superadmin', 'admin'))");
        } else {
            DB::table('users')->where('role', 'admin')->update(['role' => 'superadmin']);
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 30)->default('admin')->change();
            });
        }

        // 3. Tambahkan kolom id_admin (penanggung jawab verifikasi / catat manual) di tabel pesanan
        Schema::table('pesanan', function (Blueprint $table) {
            $table->unsignedBigInteger('id_admin')->nullable()->after('id_user');
            $table->foreign('id_admin')->references('id_user')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('pesanan', function (Blueprint $table) {
            $table->dropForeign(['id_admin']);
            $table->dropColumn('id_admin');
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE users DROP CONSTRAINT IF EXISTS users_role_check');
            DB::table('users')->where('role', 'superadmin')->update(['role' => 'admin']);
            DB::statement("ALTER TABLE users ADD CONSTRAINT users_role_check CHECK (role IN ('admin', 'pengguna'))");
        }
    }
};
