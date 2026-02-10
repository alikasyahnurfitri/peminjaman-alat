<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{public function up(): void
{
    Schema::create('loans', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->constrained()->onDelete('cascade'); // Siapa yang minjam
        $table->foreignId('tool_id')->constrained()->onDelete('cascade'); // Alat apa
        $table->dateTime('borrow_date'); // Tanggal pinjam
        $table->dateTime('return_date')->nullable(); // Tanggal kembali (diisi nanti)
        // Status: pending (diajukan), approved (disetujui/sedang dipinjam), returned (kembali), rejected (ditolak)
        $table->enum('status', ['pending', 'approved', 'returned', 'rejected'])->default('pending');
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
