<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('user_progress', function (Blueprint $table) {
            $table->id();
            // This starter stores user IDs but intentionally does not implement authentication.
            $table->unsignedBigInteger('user_id');
            $table->string('algorithm_slug');
            $table->boolean('completed')->default(false);
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->unique(['user_id', 'algorithm_slug']);
            $table->foreign('algorithm_slug')->references('slug')->on('algorithms')->cascadeOnDelete();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_progress');
    }
};
