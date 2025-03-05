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
        Schema::create('dynamics', function (Blueprint $table) {
            $table->id();
            $table->string("page");
            $table->string("section")->nullable();
            $table->string("icon")->nullable();
            $table->string("title")->nullable();
            $table->string("link")->nullable();
            $table->string("additional")->nullable();
            $table->text("description")->nullable();
            $table->string("color")->nullable();
            $table->text("image")->nullable();
            $table->text("video")->nullable();
            $table->integer("priority")->default(0);
            $table->json("extra")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dynamics');
    }
};
