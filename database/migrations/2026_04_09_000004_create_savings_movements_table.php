<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('savings_movements', function (Blueprint $table) {
            $table->id();
            $table->foreignId('transfer_id')->constrained()->cascadeOnDelete(); // transfer pemilik/periode tabungan ini
            $table->foreignId('source_transfer_id')->nullable()->constrained('transfers')->nullOnDelete(); // periode asal sisa (untuk sweep)
            $table->string('type'); // allocation_base | allocation_extra | sweep_jajan | sweep_kebutuhan_pokok | sweep_forex
            $table->string('source_category')->nullable(); // jajan | kebutuhan_pokok | forex (untuk sweep)
            $table->unsignedBigInteger('amount');
            $table->string('description')->nullable();
            $table->timestamps();

            $table->index(['transfer_id', 'type']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('savings_movements');
    }
};
