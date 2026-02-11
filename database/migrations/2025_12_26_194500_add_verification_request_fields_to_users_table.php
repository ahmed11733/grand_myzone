<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVerificationRequestFieldsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->date('requested_verified_from')->nullable()->after('verified_to');
            $table->date('requested_verified_to')->nullable()->after('requested_verified_from');
            $table->string('verification_request_status')->nullable()->after('requested_verified_to');
            $table->text('verification_request_notes')->nullable()->after('verification_request_status');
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
            $table->dropColumn([
                'requested_verified_from',
                'requested_verified_to',
                'verification_request_status',
                'verification_request_notes',
            ]);
        });
    }
}
