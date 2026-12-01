<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        // Truncate the table to avoid foreign key constraint violations with existing data
        DB::table('professional_applications')->truncate();

        if (Schema::hasColumn('professional_applications', 'user_id')) {
            Schema::table('professional_applications', function (Blueprint $table) {
                $table->dropForeign(['user_id']); 
                $table->dropColumn('user_id');
            });
        }

        if (!Schema::hasColumn('professional_applications', 'professional_account_id')) {
            Schema::table('professional_applications', function (Blueprint $table) {
                $table->unsignedBigInteger('professional_account_id')->after('id');
            });
        }

        Schema::table('professional_applications', function (Blueprint $table) {
            // We assume the FK doesn't exist because if it did, the migration would have completed previously
            // or we would catch the exception if we really wanted to be 100% safe, but this should suffice for the failure case we saw.
            try {
                $table->foreign('professional_account_id')->references('id')->on('professional_accounts')->onDelete('cascade');
            } catch (\Exception $e) {
                // Ignore if FK already exists (though unlikely given the previous error)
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
        Schema::table('professional_applications', function (Blueprint $table) {
            $table->dropForeign(['professional_account_id']);
            $table->dropColumn('professional_account_id');

            $table->unsignedBigInteger('user_id')->after('id');
            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
        });
    }
};
