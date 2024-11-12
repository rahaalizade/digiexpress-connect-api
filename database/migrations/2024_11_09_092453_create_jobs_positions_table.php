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
            $table->foreignIdFor(\App\Models\Teams::class);
            $table->string("name");
            $table->string("name_en")->nullable();
            $table->string("location")->nullable();
            $table->string("working_days")->nullable();
            $table->string("level")->nullable();
            $table->string("age")->nullable();
            $table->string("gender")->nullable();
            $table->boolean("active")->default(false);
            $table->text("description")->nullable();
            $table->text("body");
            $table->text("cover")->nullable();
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
