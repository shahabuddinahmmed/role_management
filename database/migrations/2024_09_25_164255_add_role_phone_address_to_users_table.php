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
        Schema::table('users', function (Blueprint $table) {
            $table->unsignedBigInteger('role_id')->nullable()->after('id'); 
            $table->string('phone')->unique()->nullable()->after('remember_token');           
            $table->string('address')->nullable()->after('phone');
            $table->string('profile')->nullable()->after('address');
            $table->tinyInteger('status')->default(1)->comment('1=Active, 0=Inactive')->after('profile');
            $table->tinyInteger('is_delete')->default(0)->comment('1=Yes, 0=No')->after('status');           
    
            // Create foreign key constraint for role_id
            $table->foreign('role_id')->references('id')->on('roles')->onDelete('set null');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropForeign(['role_id']);
            $table->dropColumn(['role_id', 'phone', 'address','profile','status','is_delete']);
        });
    }
};
