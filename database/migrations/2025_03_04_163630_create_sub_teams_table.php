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
        Schema::create('sub_teams', function (Blueprint $table) {
            $table->id();
            $table->foreignIdFor(\App\Models\Team::class);

            $table->string("name")->nullable();
            $table->string("name_en")->nullable();
            $table->string("manager_name")->nullable();
            $table->string("manager_position")->nullable();
            $table->text("manager_image")->nullable();
            $table->text("cover")->nullable();
            $table->text("description_title")->nullable();
            $table->text("description")->nullable();

            $table->boolean("visible")->default(true);
            $table->integer("members")->default(0);
            $table->text("chart")->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sub_teams');
    }
};
