<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('facilities', function (Blueprint $table) {
            $table->engine = 'InnoDB'; // penting untuk FK
            $table->id();
            $table->foreignId('package_id')
                  ->constrained('packages')
                  ->onDelete('cascade');
            $table->string('name');
            $table->timestamps();
            $table->string('image')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('facilities');
    }
};
