<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::create('sailing_cases_work_flows', function (Blueprint $table) {
        $table->id();
        $table->string('tr_code');
        $table->string('status')->default(0);
        $table->string('officer'); // FK → users
        $table->string('date');
        $table->string('time');
        $table->timestamps();

    });
}


    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sailing_cases_work_flows');
    }
};
