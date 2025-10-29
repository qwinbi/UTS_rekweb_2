<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('extra_costs', function (Blueprint $table) {
            $table->engine = 'InnoDB'; // penting agar FK bisa dibuat
            $table->id();
            $table->foreignId('package_id')
                  ->constrained('packages')
                  ->onDelete('cascade');
            $table->string('name');
            $table->decimal('price', 12, 2)->default(0);
            $table->timestamps();
            $table->string('image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('extra_costs');
    }
};
