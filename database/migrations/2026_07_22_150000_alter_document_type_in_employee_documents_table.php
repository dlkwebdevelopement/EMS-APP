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
        if (Schema::hasTable('employee_documents')) {
            if (DB::getDriverName() === 'sqlite') {
                Schema::table('employee_documents', function ($table) {
                    $table->string('document_type', 100)->change();
                });
            } else {
                DB::statement("ALTER TABLE employee_documents MODIFY COLUMN document_type VARCHAR(100) NOT NULL");
            }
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
