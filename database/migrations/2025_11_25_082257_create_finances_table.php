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
        Schema::create('finances', function (Blueprint $table) {
            $table->id();
        $table->foreignId('account_id')->constrained();
        $table->enum('type', ['income', 'expense']);
        $table->string('category'); // Gaji, Operasional, Penjualan
        $table->decimal('amount', 15, 2);
        $table->date('transaction_date');
        $table->string('reference_id')->nullable(); // Jika dari transaksi penjualan
        $table->text('description')->nullable();
        $table->string('attachment')->nullable(); // Bukti foto/pdf
        $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('finances');
    }
};
