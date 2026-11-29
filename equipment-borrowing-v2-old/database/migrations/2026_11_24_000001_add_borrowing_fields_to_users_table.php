<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role')->default('borrower')->after('email');
            $table->string('borrower_type')->nullable()->after('role');
            $table->string('phone', 30)->nullable()->after('borrower_type');
            $table->boolean('is_active')->default(true)->after('phone');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'borrower_type', 'phone', 'is_active']);
        });
    }
};
