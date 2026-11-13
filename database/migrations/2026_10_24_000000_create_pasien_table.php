
<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        if (Schema::hasTable('pasien')) {
            return;
        }

        Schema::create('pasien', function (Blueprint $table) {
            $table->id();
            $table->string('rm', 20)->unique();
            $table->string('nama', 100);
            $table->date('tgl_lahir')->nullable();
            $table->string('domisili', 255);
            $table->string('kontak_nama', 100);
            $table->string('kontak_telp', 20);
            $table->timestamps();
        });
    }

    public function down(): void
    {
    }
};
