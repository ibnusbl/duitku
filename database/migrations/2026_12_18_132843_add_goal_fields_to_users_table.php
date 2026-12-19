<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('goal_title', 100)->nullable()->after('email');$table->unsignedBigInteger('goal_amount')->nullable()->after('goal_title');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {$table->dropColumn(['goal_title', 'goal_amount']);
        });
    }
};