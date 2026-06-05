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
    Schema::create('plants', function (Blueprint $table) {
        $table->id();

        $table->string('name');
        $table->string('species')->nullable();

        $table->date('acquisition_date')->nullable();

        $table->string('location')->nullable();

        $table->string('main_photo')->nullable();

        $table->timestamps();
    });
}
    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('plants');
    }
};
