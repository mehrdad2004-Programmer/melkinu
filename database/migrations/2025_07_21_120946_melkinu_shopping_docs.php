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
        Schema::create("melkinu_shopping_docs", function(Blueprint $table){
            $table->id();
            $table->string("title");
            $table->string("place_exp");
            $table->string("id_no");
            $table->string("tr_code");
            $table->string("date");
            $table->string("time");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_shopping_docs");
    }
};
