<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('packages', function (Blueprint $table) {
            $table->engine = 'InnoDB'; // penting agar FK bisa dibuat
            $table->id(); // bigint unsigned
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('destination')->nullable();
            $table->text('description')->nullable();
            $table->decimal('price', 12, 2);
            $table->string('duration');
            $table->enum('status', ['active', 'inactive'])->default('active');
            $table->string('image')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('packages');
    }
};
