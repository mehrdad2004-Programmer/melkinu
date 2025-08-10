<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('sailing_cases', function (Blueprint $table) {
        $table->id();
        $table->string('title');
        $table->string('meter');
        $table->string('city');
        $table->string('region');
        $table->string('floors');
        $table->string('price');
        $table->string('trend')->default(0);
        $table->string('date');
        $table->string('time');
        $table->string('author'); // FK → users
        $table->timestamps();

    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sailing_cases');
    }
};
