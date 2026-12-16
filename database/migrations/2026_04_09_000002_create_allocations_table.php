<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('allocations', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_id')->constrained()->cascadeOnDelete();
            $table->string('category'); // jajan | forex | kebutuhan_pokok | tabungan
            $table->unsignedBigInteger('allocated_amount'); // jatah awal untuk kategori ini
            $table->unsignedBigInteger('swept_out_amount')->default(0); // sisa yang disapu ke tabungan saat TF baru masuk (untuk jajan/pokok/forex)
            $table->timestamps();

            $table->unique(['transfer_id', 'category']);
            $table->index('category');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('allocations');
    }
};
