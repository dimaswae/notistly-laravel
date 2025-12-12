<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('notes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->string('title');
            $table->text('content')->nullable();
            $table->json('tags')->nullable(); // Menyimpan tag sebagai array JSON
            $table->string('color', 7)->default('#FFFFFF');
            $table->boolean('pinned')->default(false);
            $table->softDeletes(); // Untuk fitur Trash
            $table->timestamps();
            $table->index(['user_id', 'pinned']); // Optimasi query
        });
    }
    public function down(): void { Schema::dropIfExists('notes'); }
};