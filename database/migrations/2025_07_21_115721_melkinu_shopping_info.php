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
        Schema::create("melkinu_shopping_info", function(Blueprint $table){
            $table->id();
            $table->string("username");
            $table->string("shop_type");
            $table->string("shop_price");
            $table->string("land_type");
            $table->string("province");
            $table->string("city");
            $table->string("region");
            $table->string("tr_code");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_shopping_info");
    }
};
