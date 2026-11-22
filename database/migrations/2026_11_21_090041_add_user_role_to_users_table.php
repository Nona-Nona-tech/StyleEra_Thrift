<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    
    public function up(): void
    {
        DB::statement("
            ALTER TABLE `users`
            MODIFY COLUMN `role`
            ENUM('admin', 'customer', 'user')
            NOT NULL DEFAULT 'customer'
        ");
    }

    public function down(): void
    {
        if (DB::table('users')->where('role', 'user')->exists()) {
            throw new \RuntimeException(
                'Cannot remove the user role while employee accounts still use it.'
            );
        }
        
        DB::statement("
            ALTER TABLE `users`
            MODIFY COLUMN `role`
            ENUM('admin', 'customer')
            NOT NULL DEFAULT 'customer'
        ");
    }
};
