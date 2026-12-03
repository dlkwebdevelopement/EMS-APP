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
        Schema::table('asset_maintenances', function (Blueprint $table) {
<<<<<<< HEAD
            if (!Schema::hasColumn('asset_maintenances', 'received_at')) {
                $table->timestamp('received_at')->nullable()->after('maintenance_at');
            }
            if (\Illuminate\Support\Facades\DB::getDriverName() === 'sqlite') {
                $table->string('status', 50)->default('pending')->change();
            } else {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE asset_maintenances MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending'");
            }
=======
            $table->timestamp('received_at')->nullable()->after('maintenance_at');
            // Update enum to include 'in_progress'
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE asset_maintenances MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending'");
>>>>>>> e634e45e0abb75ec7702a424fcd4cd7b81fb8853
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_maintenances', function (Blueprint $table) {
<<<<<<< HEAD
            if (Schema::hasColumn('asset_maintenances', 'received_at')) {
                $table->dropColumn('received_at');
            }
            if (\Illuminate\Support\Facades\DB::getDriverName() !== 'sqlite') {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE asset_maintenances MODIFY COLUMN status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending'");
            }
=======
            $table->dropColumn('received_at');
            \Illuminate\Support\Facades\DB::statement("ALTER TABLE asset_maintenances MODIFY COLUMN status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending'");
>>>>>>> e634e45e0abb75ec7702a424fcd4cd7b81fb8853
        });
    }
};
