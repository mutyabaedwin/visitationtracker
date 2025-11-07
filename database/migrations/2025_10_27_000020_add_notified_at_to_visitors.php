<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up()
    {
        Schema::table('visitors', function (Blueprint $table) {
            if (!Schema::hasColumn('visitors', 'notified_at')) {
                $table->timestamp('notified_at')->nullable()->after('time_out');
            }
        });
    }

    public function down()
    {
        Schema::table('visitors', function (Blueprint $table) {
            if (Schema::hasColumn('visitors', 'notified_at')) {
                $table->dropColumn('notified_at');
            }
        });
    }
};
