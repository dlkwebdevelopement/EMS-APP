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
<<<<<<< HEAD
            if (DB::getDriverName() === 'sqlite') {
                Schema::table('employee_documents', function ($table) {
                    $table->string('document_type', 100)->change();
                });
            } else {
                DB::statement("ALTER TABLE employee_documents MODIFY COLUMN document_type VARCHAR(100) NOT NULL");
            }
=======
            DB::statement("ALTER TABLE employee_documents MODIFY COLUMN document_type VARCHAR(100) NOT NULL");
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
