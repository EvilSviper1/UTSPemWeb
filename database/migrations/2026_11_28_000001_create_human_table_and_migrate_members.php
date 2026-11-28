<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (! Schema::hasTable('human')) {
            Schema::create('human', function (Blueprint $table) {
                $table->integer('nim')->primary();
                $table->string('nama', 100);
                $table->string('deskripsi', 300);
                $table->string('URL_foto', 2048);
            });
        }

        if (! Schema::hasTable('members')) {
            return;
        }

        foreach (DB::table('members')->orderBy('id')->get() as $member) {
            $nim = filter_var((string) $member->nim, FILTER_VALIDATE_INT, [
                'options' => ['min_range' => 0, 'max_range' => 2147483647],
            ]);

            if ($nim === false) {
                throw new \RuntimeException('Cannot migrate members: NIM values must be non-negative 32-bit integers.');
            }

            DB::table('human')->insertOrIgnore([
                'nim' => $nim,
                'nama' => $member->name,
                'deskripsi' => $member->description,
                'URL_foto' => $member->photo ?? '',
            ]);
        }
    }

    public function down(): void
    {
        // Keep the human table and its records intact on rollback.
    }
};
