<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->dropUnique(['email']);

            $table->unique(['company_id', 'telefone'], 'company_users_company_phone_unique');
            $table->unique(['company_id', 'email'], 'company_users_company_email_unique');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('company_users', function (Blueprint $table) {
            $table->dropUnique('company_users_company_phone_unique');
            $table->dropUnique('company_users_company_email_unique');

            $table->unique('email');
        });
    }
};
