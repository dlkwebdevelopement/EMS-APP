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
            if (!Schema::hasColumn('asset_maintenances', 'received_at')) {
                $table->timestamp('received_at')->nullable()->after('maintenance_at');
            }
            if (\Illuminate\Support\Facades\DB::getDriverName() === 'sqlite') {
                $table->string('status', 50)->default('pending')->change();
            } else {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE asset_maintenances MODIFY COLUMN status ENUM('pending', 'in_progress', 'completed', 'cancelled') DEFAULT 'pending'");
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('asset_maintenances', function (Blueprint $table) {
            if (Schema::hasColumn('asset_maintenances', 'received_at')) {
                $table->dropColumn('received_at');
            }
            if (\Illuminate\Support\Facades\DB::getDriverName() !== 'sqlite') {
                \Illuminate\Support\Facades\DB::statement("ALTER TABLE asset_maintenances MODIFY COLUMN status ENUM('pending', 'completed', 'cancelled') DEFAULT 'pending'");
            }
        });
    }
};
