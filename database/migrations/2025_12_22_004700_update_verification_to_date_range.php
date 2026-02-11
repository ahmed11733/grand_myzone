<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateVerificationToDateRange extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            // Add verified_from column
            $table->date('verified_from')->nullable()->after('is_verified');
            
            // Drop old verified_until column
            $table->dropColumn('verified_until');
            
            // Add new verified_to column
            $table->date('verified_to')->nullable()->after('verified_from');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            // Drop new columns
            $table->dropColumn(['verified_to', 'verified_from']);
            
            // Add back old verified_until column
            $table->date('verified_until')->nullable()->after('is_verified');
        });
    }
}
