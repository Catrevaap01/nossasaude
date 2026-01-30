<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('current_session_id')->nullable()->after('remember_token');
            $table->timestamp('last_activity')->nullable()->after('current_session_id');
            $table->string('last_ip')->nullable()->after('last_activity');
            $table->text('last_user_agent')->nullable()->after('last_ip');
        });
    }

    public function down()
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'current_session_id',
                'last_activity', 
                'last_ip',
                'last_user_agent'
            ]);
        });
    }
};
