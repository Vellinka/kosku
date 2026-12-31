<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
    Schema::create('rooms', function (Blueprint $table) {
        $table->id();
        $table->string('room_number')->unique(); // Misal: A01, B02
        $table->string('type')->default('Standard'); // Standard, AC, VIP
        $table->integer('price'); // Harga sewa per bulan
        $table->enum('status', ['kosong', 'terisi'])->default('kosong');
        $table->text('description')->nullable();
        $table->string('image')->nullable();
        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rooms');
    }
};
