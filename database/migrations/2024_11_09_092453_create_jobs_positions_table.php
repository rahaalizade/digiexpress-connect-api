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
        Schema::create('job_positions', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Team::class);
            $table->unsignedInteger("cando_id")->nullable();
            $table->string("cando_url")->nullable();
            $table->string("name")->nullable();
            $table->string("name_en")->nullable();
            $table->string("location")->nullable();
            $table->string("working_days")->nullable();
            $table->string("level")->nullable();
            $table->string("age")->nullable();
            $table->string("gender")->nullable();
            $table->text("description")->nullable();
            $table->text("body")->nullable();
            $table->text("cover")->nullable();
            $table->json("cando_data")->nullable();
            $table->boolean("active")->default(true);
            $table->boolean("visible")->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('job_positions');
    }
};
