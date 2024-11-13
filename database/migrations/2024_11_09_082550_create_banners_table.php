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
        Schema::create('banners', function (Blueprint $table) {
            $table->id();
            $table->enum("type", [
                "A", // 1,600px * 64px
                "B", // 2464px * 424px
                "C", // 856px * 428px
                "X",
            ])->default("A");
            $table->text("image")->default("");
            $table->text("image_mobile")->nullable()->default("");
            $table->string("link")->default("#");
            $table->boolean("active")->default(true);
            $table->string("page")->default("n/a");
            $table->string("section")->default("n/a");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('banners');
    }
};
