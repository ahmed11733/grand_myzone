<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddVerificationColumnsToUsersTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_verified')->default(false)->after('follow_up');
            $table->date('verified_until')->nullable()->after('is_verified');
            $table->unsignedInteger('verified_views_limit')->default(0)->after('verified_until');
            $table->unsignedInteger('verified_views_remaining')->default(0)->after('verified_views_limit');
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
            $table->dropColumn(['is_verified', 'verified_until', 'verified_views_limit', 'verified_views_remaining']);
        });
    }
}
