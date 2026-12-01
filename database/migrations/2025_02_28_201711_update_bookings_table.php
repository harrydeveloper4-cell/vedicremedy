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
            $table->string('first_name')->after('service_id');
            $table->string('last_name')->after('first_name');
            $table->string('email')->after('last_name');
            $table->string('phone')->after('email');
            $table->string('city')->nullable()->after('phone');
            $table->string('state')->nullable()->after('city');
            $table->text('message')->nullable()->after('state');
            $table->decimal('price', 8, 2)->after('message');
            $table->string('service_type')->nullable()->change();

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
            $table->dropColumn([
                'first_name', 'last_name', 'email', 'phone', 'city', 'state', 'message', 'price'
            ]);
        });
    }
};
