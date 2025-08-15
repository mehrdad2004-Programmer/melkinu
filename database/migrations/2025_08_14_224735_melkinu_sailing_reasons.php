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
        Schema::create("melkinu_sailing_reasons", function(Blueprint $table){
            $table->id();
            $table->string("reason");
            $table->string("new_sailing_info")->nullabe();
            $table->string("fast_sailing_price");
            $table->string("visiting_time");
            $table->string("sailing_deadline");
            $table->string("how_long_sailing");
            $table->string("customer_no");
            $table->string("not_sailing_reason");
            $table->string("tr_code");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_sailing_reasons");
    }
};
