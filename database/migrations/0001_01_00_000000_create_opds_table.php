<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Menjalankan migrasi untuk membuat tabel 'opds'.
     */
    public function up(): void
    {
        Schema::create('opds', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Nama OPD
            $table->string('code')->unique(); // Kode OPD yang unik
            $table->string('email')->unique()->nullable(); // Email resmi OPD
            $table->string('address')->nullable(); // Alamat OPD
            $table->string('phone')->nullable(); // Nomor telepon OPD
            $table->boolean('is_active')->default(true); // Status keaktifan OPD
            $table->timestamps();
            $table->softDeletes(); // Menambahkan fitur soft delete
        });
    }

    /**
     * Membatalkan migrasi (menghapus tabel).
     */
    public function down(): void
    {
        Schema::dropIfExists('opds');
    }
};