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
    Schema::table('tbl_admin', function (Blueprint $table) {
        $table->string('admin_name');
        $table->string('admin_email')->unique();
        $table->string('admin_password');
        $table->string('admin_phone')->nullable();
    });
}

    /**
     * Reverse the migrations.
     */
   public function down(): void
{
    Schema::table('tbl_admin', function (Blueprint $table) {
        $table->dropUnique(['admin_email']);
        $table->dropColumn([
            'admin_name',
            'admin_email',
            'admin_password',
            'admin_phone'
        ]);
    });
}
};
