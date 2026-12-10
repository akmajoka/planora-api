<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->unsignedInteger('estimated_minutes')->nullable()->after('priority');
            $table->unsignedBigInteger('actual_seconds')->default(0)->after('estimated_minutes');
            $table->timestamp('timer_started_at')->nullable()->after('actual_seconds');
        });
    }

    public function down(): void
    {
        Schema::table('tasks', function (Blueprint $table) {
            $table->dropColumn(['estimated_minutes', 'actual_seconds', 'timer_started_at']);
        });
    }
};
