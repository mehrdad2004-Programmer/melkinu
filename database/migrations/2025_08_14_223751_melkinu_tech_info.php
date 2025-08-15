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
        Schema::create("melkinu_tech_info", function(Blueprint $table){
            $table->id();
            $table->string("meter")->nullabe();
            //to store MAGHAZE-TEGARI
            $table->string("floor_meter")->nullabe();
            $table->string("baconey_meter")->nullabe();
            $table->string("dahane_meter")->nullabe();
            //to store ZAMIN-MELK-KOLANGI
            $table->string("building_meter")->nullabe();
            $table->string("ground_meter")->nullabe();
            $table->string("meter_on_ground")->nullabe();
            $table->string("usage_type")->nullabe();
            //**************************************** */
            $table->string("bed_room_no");
            $table->string("building_age");
            $table->string("license_status");
            $table->string("land_property");
            $table->string("floor_no");
            $table->string("room_per_meter");
            $table->string("direction");
            $table->string("cash_budget");
            $table->string("rebuild");
            $table->string("cooling");
            $table->string("heating");
            $table->string("floor_type");
            $table->string("wc");
            //to store EJARE
            $table->string("rahn_price")->nullabe();
            $table->string("ejare_price")->nullabe();
            $table->string("rahn_kamel_price")->nullabe();
            //*************************************** */
            $table->string("total_price");
            $table->string("price_per_meter");
            $table->string("tr_code");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_tech_info");
    }
};
