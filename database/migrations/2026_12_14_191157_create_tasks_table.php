<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations. 🐒↩️
     */
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('delegated_by')->constrained('users')->cascadeOnDelete();
            $table->foreignId('delegated_to')->constrained('users')->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->foreignId('category_id')->constrained('categories');
            $table->enum('category', ['soporte','redes','programacion','reuniones','inventario'])->default('programacion');
            $table->enum('priority',['baja','media','alta'])->default('media');
            $table->enum('status',['sin iniciar','atrasada','en progreso','casi completa','verificando','finalizada']);
            $table->date('started_at')->nullable();
            $table->date('finished_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
