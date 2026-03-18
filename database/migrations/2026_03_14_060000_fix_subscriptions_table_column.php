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
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->renameColumn('user_id', 'tenant_id');
        });

        Schema::table('subscription_items', function (Blueprint $table) {
            // Subscription items don't usually have the foreign key to the billable entity,
            // they link to the subscription. But I'll check if anything else needs fixing.
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('subscriptions', function (Blueprint $table) {
            $table->renameColumn('tenant_id', 'user_id');
        });
    }
};
