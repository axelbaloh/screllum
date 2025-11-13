<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasColumn('userstories', 'state_id')) {
            Schema::table('userstories', function (Blueprint $table) {
                try {
                    $table->dropForeign(['state_id']);
                } catch (\Throwable $e) {
                    // ignore if FK does not exist
                }
                $table->dropColumn('state_id');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (!Schema::hasColumn('userstories', 'state_id')) {
            Schema::table('userstories', function (Blueprint $table) {
                $table->foreignId('state_id')->nullable()->after('epic_id')->constrained('states', 'state_id')->nullOnDelete();
            });
        }
    }
};
