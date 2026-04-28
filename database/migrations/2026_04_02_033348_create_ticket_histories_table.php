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
        Schema::create('ticket_histories', function (Blueprint $table) {
            $table->id();
            $table->foreignId('ticket_id')->constrained()->onDelete('cascade');
            // Gunakan nullOnDelete agar jika admin/user dihapus, history tiket tetap terbaca
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();

            // Status saat itu (Baru, Proses, Pending, Selesai)
            $table->enum('status', ['Baru', 'Proses', 'Pending', 'Selesai']);

            // Nama status untuk tampilan timeline (misal: 'Laporan diteruskan ke teknisi')
            $table->string('status_label')->nullable();

            // Kolom untuk 'Alasan Pending' atau 'Keterangan Perbaikan'
            $table->text('note')->nullable();

            // Kolom untuk lampiran foto hasil pengerjaan dari teknisi
            $table->string('image')->nullable();

            $table->softDeletes();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ticket_histories');
    }
};
