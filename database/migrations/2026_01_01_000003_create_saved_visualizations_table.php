<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('saved_visualizations', function (Blueprint $table) {
            $table->id();
            // Demo ownership only. Replace with a foreign key to users when auth is added.
            $table->unsignedBigInteger('user_id')->default(1)->index();
            $table->string('type', 20); // tree or graph
            $table->string('name', 120);
            $table->json('data');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('saved_visualizations');
    }
};
