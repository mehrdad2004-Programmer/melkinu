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
        Schema::create('officers_educational_info', function (Blueprint $table) {
            $table->id();
            $table->string('collaboration_fields');
            $table->string('courses');
            $table->string('when_ready');
            $table->string('licenses');
            $table->string('id_no');
            $table->string('work_places');
            $table->string('other_jobs');
            $table->string('success');
            $table->string('now_job');
            $table->string('suggested_salary');
            $table->string('how_know_us');
            $table->string('long_collaboration');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('officers_educational_info');
    }
};
