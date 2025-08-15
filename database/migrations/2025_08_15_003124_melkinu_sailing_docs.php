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
        Schema::create("melkinu_sailing_docs", function(Blueprint $table){
            $table->id();
            $table->string("id_card");
            $table->string("tr_code");
            $table->string("place_exp");
            $table->string("id_no");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_sailing_docs");
    }
};
