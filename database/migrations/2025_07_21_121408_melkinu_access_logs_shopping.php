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
        Schema::create("melkinu_access_logs_shopping", function(Blueprint $table){
            $table->id();
            $table->string("tr_code");
            $table->string("date");
            $table->string("time");
            $table->string("ip_address");
            $table->string("user_agent");
            $table->string("status")->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists("melkinu_access_logs_shopping");
    }
};
