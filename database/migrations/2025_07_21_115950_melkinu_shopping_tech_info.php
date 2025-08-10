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
        Schema::create("melkinu_shopping_tech_info", function(Blueprint $table){
            $table->id();
            $table->string("meter");
            $table->string("bed_roo_no");
            $table->string("building_age");
            $table->string("sanad_status");
            $table->string("land_property");
            $table->string("room_per_floor");
            $table->string("land_direction");
            $table->string("pay_type");
            $table->string("chash_budget");
            $table->string("beianeh");
            $table->string("tahator")->nullable();
            $table->string("tr_code");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_shopping_tech_info");
    }
};
