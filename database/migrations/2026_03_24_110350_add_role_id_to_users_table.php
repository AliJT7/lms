<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->foreignId('role_id')->nullable()->after('password')->constrained('roles')->onDelete('cascade');
        });

        // Migrate data
        $roles = DB::table('roles')->pluck('id', 'name');
        
        foreach (['admin', 'teacher', 'student'] as $roleName) {
            if (isset($roles[$roleName])) {
                DB::table('users')
                    ->where('role', $roleName)
                    ->update(['role_id' => $roles[$roleName]]);
            }
        }

        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('role');
            $table->foreignId('role_id')->nullable(false)->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            //
        });
    }
};
