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
        Schema::table('papers', function (Blueprint $table) {
            $table->string("name");
            $table->string("about")->nullable();
            $table->string("file");
            $table->boolean("active")->default(true);
            $table->boolean("visible")->default(true);
            $table->json("extra")->nullable();
            $table->integer("priority")->default(0);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('papers', function (Blueprint $table) {
            $table->dropColumn("name");
            $table->dropColumn("about");
            $table->dropColumn("file");
            $table->dropColumn("active");
            $table->dropColumn("visible");
            $table->dropColumn("extra");
            $table->dropColumn("priority");
        });
    }
};
