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
        Schema::create("melkinu_sailing_info", function(Blueprint $table){
            $table->id();
            $table->string("owner_fname");
            $table->string("owner_lname");
            $table->string("owner_phone");
            $table->string("sailing_type");
            $table->string("land_type");
            $table->string("region");
            $table->string("province");
            $table->string("city");
            $table->string("street");
            $table->string("alley");
            $table->string("number");
            $table->string("room_no");
            $table->string("tr_code");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_sailing_info");
    }
};
