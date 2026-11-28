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
            return;
        }

        Schema::create('human_nim_upgrade', function (Blueprint $table) {
            $table->string('nim', 20)->primary();
            $table->string('nama', 100);
            $table->string('deskripsi', 300);
            $table->string('URL_foto', 2048);
        });

        foreach (DB::table('human')->orderBy('nim')->get() as $member) {
            DB::table('human_nim_upgrade')->insert([
                'nim' => (string) $member->nim,
                'nama' => $member->nama,
                'deskripsi' => $member->deskripsi,
                'URL_foto' => $member->URL_foto,
            ]);
        }

        Schema::drop('human');
        Schema::rename('human_nim_upgrade', 'human');
    }

    public function down(): void
    {
        // NIMs may exceed the old integer range, so rollback cannot safely restore the old schema.
    }
};
