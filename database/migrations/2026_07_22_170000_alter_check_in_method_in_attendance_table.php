<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (Schema::hasTable('attendance')) {
<<<<<<< HEAD
            if (DB::getDriverName() === 'sqlite') {
                Schema::table('attendance', function ($table) {
                    $table->string('check_in_method', 50)->default('manual')->change();
                    $table->string('check_out_method', 50)->nullable()->change();
                });
            } else {
                DB::statement("ALTER TABLE attendance MODIFY COLUMN check_in_method VARCHAR(50) NOT NULL DEFAULT 'manual'");
                DB::statement("ALTER TABLE attendance MODIFY COLUMN check_out_method VARCHAR(50) NULL");
            }
=======
            DB::statement("ALTER TABLE attendance MODIFY COLUMN check_in_method VARCHAR(50) NOT NULL DEFAULT 'manual'");
            DB::statement("ALTER TABLE attendance MODIFY COLUMN check_out_method VARCHAR(50) NULL");
>>>>>>> e634e45e0abb75ec7702a424fcd4cd7b81fb8853
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // No down migration needed
    }
};
