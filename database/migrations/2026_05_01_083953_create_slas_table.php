<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Menjalankan migration untuk membuat tabel slas.
     */
    public function up(): void
    {
        Schema::create('slas', function (Blueprint $table) {
            $table->id();
            $table->string('name'); 
            $table->enum('priority', ['Urgent', 'High', 'Medium', 'Low']);
            $table->integer('response_time')->default(1);
            $table->integer('resolution_time')->default(0); // Disimpan dalam menit
            $table->integer('auto_close_days')->default(24); 
            $table->text('description')->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Membatalkan migration untuk menghapus tabel.
     */
    public function down(): void
    {
        Schema::dropIfExists('slas');
    }
};