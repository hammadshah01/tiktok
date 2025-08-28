<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('videos', function (Blueprint $table) {
            $table->id(); // id bigint unsigned primary key auto_increment
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); // user_id bigint unsigned with foreign key
            $table->string('title')->nullable();
            $table->text('tags')->nullable();
            $table->text('description')->nullable();
            $table->string('video')->nullable(); // path to video file
            $table->string('publisher', 400)->nullable();
            $table->string('genre', 400)->nullable();
            $table->string('producer', 400)->nullable();
            $table->string('pg', 400)->nullable();
            $table->timestamps(); // created_at and updated_at
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('videos');
    }
};
