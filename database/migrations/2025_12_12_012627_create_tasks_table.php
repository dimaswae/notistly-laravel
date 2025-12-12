<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();

            // Relasi ke user
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Isi task
            $table->string('title');
            $table->text('description')->nullable();

            // Deadline
            $table->dateTime('due_date')->nullable();

            // Prioritas: low, medium, high
            $table->enum('priority', ['low', 'medium', 'high'])->default('medium');

            // Checklist (list of subtasks)
            $table->json('checklist')->nullable(); 
            // Contoh JSON: [{"text":"Buy milk","done":false}, {"text":"Send email","done":true}]

            // Status
            $table->boolean('completed')->default(false);

            // Untuk fitur trash
            $table->softDeletes();
            $table->timestamps();

            // Index untuk optimasi
            $table->index(['user_id', 'completed', 'priority']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
