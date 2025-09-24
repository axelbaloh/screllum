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
        Schema::create('comments', function (Blueprint $table) {
            $table->id('comment_id');
            $table->timestamps();
            $table->text('content');
            $table->unsignedBigInteger('epic_id');
            $table->unsignedBigInteger('story_id');
            $table->unsignedBigInteger('user_id');

            $table->foreign('epic_id')->references('epic_id')->on('epics')->onDelete('cascade');
            $table->foreign('story_id')->references('story_id')->on('userstories')->onDelete('cascade');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('comments');
    }
};
