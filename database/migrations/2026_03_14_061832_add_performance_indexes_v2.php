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
        Schema::table('documents', function (Blueprint $table) {
            // Composite index for tenant document lookups
            $table->index(['tenant_id', 'status', 'expiry_date'], 'doc_tenant_status_expiry_idx');
        });

        Schema::table('alerts', function (Blueprint $table) {
            // Index for active alerts by tenant
            $table->index(['tenant_id', 'status'], 'alert_tenant_status_idx');
        });

        Schema::table('trucks', function (Blueprint $table) {
            // Index for unit number lookups
            $table->index(['tenant_id', 'unit_number'], 'truck_tenant_unit_idx');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('documents', function (Blueprint $table) {
            $table->dropIndex('doc_tenant_status_expiry_idx');
        });

        Schema::table('alerts', function (Blueprint $table) {
            $table->dropIndex('alert_tenant_status_idx');
        });

        Schema::table('trucks', function (Blueprint $table) {
            $table->dropIndex('truck_tenant_unit_idx');
        });
    }
};
