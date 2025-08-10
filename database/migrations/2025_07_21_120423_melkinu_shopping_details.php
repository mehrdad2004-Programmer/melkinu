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
        Schema::create("melkinu_shopping_details", function(Blueprint $table){
            $table->id();
            $table->string("shop_reason");
            $table->string("commission_price");
            $table->string("visit_time");
            $table->string("shopping_deadline");
            $table->string("shopping_duration");
            $table->string("visiting_no");
            $table->string("not_shopping_reason");
            $table->string("current_address");
            $table->string("job");
            $table->string("tr_code");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_shopping_details");
    }
};
