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
        Schema::create('tickets', function (Blueprint $table) {
            $table->id();
            $table->string('no_tiket')->unique();

            // Foreign Keys
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('opd_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('team_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('technician_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('subcategory_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('source_information_id')->constrained('source_information')->onDelete('restrict');

            // Konten
            $table->string('title');
            $table->timestamp('deadline')->nullable();
            $table->text('description');
            $table->string('attachment')->nullable();
            $table->enum('source', ['Client', 'Helpdesk']);

            // Status & Prioritas 
            $table->enum('priority', ['low', 'medium', 'high', 'urgent'])->index();
            $table->enum('status', ['Baru', 'Proses', 'Pending', 'Menunggu Konfirmasi', 'Selesai']);

            // Timestamps khusus SLA
            $table->timestamp('completed_at')->nullable(); // Saat teknisi selesai
            $table->timestamp('closed_at')->nullable();    // Saat tiket dikonfirmasi selesai sepenuhnya

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tickets');
    }
};
