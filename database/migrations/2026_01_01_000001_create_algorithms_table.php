<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('algorithms', function (Blueprint $table) {
            $table->id();
            $table->string('slug')->unique();
            $table->string('name');
            $table->string('category');
            $table->text('description');
            $table->string('time_complexity');
            $table->string('space_complexity');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('algorithms');
    }
};
