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
        if (!Schema::hasTable('compliance_items')) {
            Schema::create('compliance_items', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
                $table->string('name');
                $table->string('type'); // truck, driver, company
                $table->string('frequency'); // monthly, quarterly, annual, once
                $table->text('description')->nullable();
                $table->string('required_document_type')->nullable();
                $table->timestamps();

                $table->index(['tenant_id', 'type']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('compliance_items');
    }
};
