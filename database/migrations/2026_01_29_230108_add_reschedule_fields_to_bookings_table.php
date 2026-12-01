<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('bookings', function (Blueprint $table) {
            if (!Schema::hasColumn('bookings', 'rescheduled_count')) {
                $table->integer('rescheduled_count')->default(0)->after('status');
            }
            if (!Schema::hasColumn('bookings', 'original_date')) {
                $table->datetime('original_date')->nullable()->after('rescheduled_count');
            }
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['rescheduled_count', 'original_date']);
        });
    }
};
