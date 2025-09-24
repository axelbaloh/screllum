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
        Schema::create('userstories', function (Blueprint $table) {
            $table->id('story_id');
            $table->timestamps();
            $table->string('name');
            $table->text('description');
            $table->unsignedBigInteger('epic_id');

            $table->foreign('epic_id')->references('epic_id')->on('epics')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('userstories');
    }
};
