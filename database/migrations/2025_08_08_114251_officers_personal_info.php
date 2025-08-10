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
        Schema::create('officers_personal_info', function (Blueprint $table) {
            $table->id();
            $table->string('fname');
            $table->string('lname');
            $table->string("id_no");
            $table->string('shenasname_no');
            $table->string('exp_place');
            $table->string('birth_date');
            $table->string('phone_no');
            $table->string('sm_no'); //stands for social media no
            $table->string('living_type');
            $table->string('telephone_no');
            $table->string('zip_code');
            $table->string('friend_no');
            $table->string('married_status');
            $table->string('car_type');
            $table->string('status')->default("1");
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers_personal_info');
    }
};
