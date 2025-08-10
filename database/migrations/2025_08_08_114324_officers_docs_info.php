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
        Schema::create('officers_docs_info', function (Blueprint $table) {
            $table->id();
            $table->string('front_card')->nullable();
            $table->string('back_card')->nullable();
            $table->string('persian_pic')->nullable();
            $table->string('id_no');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers_docs_info');
    }
};
