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
        Schema::create('forms', function (Blueprint $table) {
            $table->id();
            $table->string("slug")->nullable();
            $table->string("title")->nullable();
            $table->string("image")->nullable();
            $table->string("subtitle")->nullable();
            $table->string("description_title")->nullable();
            $table->string("description")->nullable();
            $table->json("schema")->nullable();
            $table->boolean("is_public")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('forms');
    }
};
