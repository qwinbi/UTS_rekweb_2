<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('itineraries', function (Blueprint $table) {
            $table->engine = 'InnoDB'; // penting agar FK bisa dibuat
            $table->id();
            $table->foreignId('package_id')
                  ->constrained('packages')
                  ->onDelete('cascade');
            $table->integer('day'); // Hari ke-1, ke-2, dst.
            $table->string('title')->nullable(); // Contoh: Hari Pertama
            $table->text('time_activity')->nullable(); // Bisa JSON atau teks jam-aktivitas
            $table->timestamps();
            $table->string('image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('itineraries');
    }
};
