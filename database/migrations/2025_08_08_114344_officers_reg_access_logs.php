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
        Schema::create('officers_reg_access_logs', function (Blueprint $table) {
            $table->id();
            $table->string('expert'); //the expert in melikinu who registered an officer
            $table->string('date');
            $table->string('time');
            $table->string('id_no'); //the registered officer
            $table->string("type");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers_reg_access_logs');
    }
};
