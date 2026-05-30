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
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('study_coins');
            $table->string('plan_type')->default('free')->after('email');
            $table->integer('daily_note_views')->default(0)->after('plan_type');
            $table->date('last_note_view_date')->nullable()->after('daily_note_views');
        });

        Schema::table('bounties', function (Blueprint $table) {
            $table->dropColumn('reward_coins');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->integer('study_coins')->default(0);
            $table->dropColumn(['plan_type', 'daily_note_views', 'last_note_view_date']);
        });

        Schema::table('bounties', function (Blueprint $table) {
            $table->integer('reward_coins')->default(0);
        });
    }
};
