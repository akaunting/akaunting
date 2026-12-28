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
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            // Not named company_id, which would make the users a record of one company
            $table->unsignedInteger('default_company_id')->nullable()->after('landing_page');
        });

        Schema::table('user_companies', function (Blueprint $table) {
            $table->dateTime('last_opened_at')->nullable();
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('default_company_id');
        });

        Schema::table('user_companies', function (Blueprint $table) {
            $table->dropColumn('last_opened_at');
        });
    }
};
