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
    Schema::create('sailing_cases_requests', function (Blueprint $table) {
        $table->id();
        $table->string('username'); // FK → users
        $table->string('case_no'); // ارتباط متنی با پرونده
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
        Schema::dropIfExists('sailing_cases_requests');
    }
};
