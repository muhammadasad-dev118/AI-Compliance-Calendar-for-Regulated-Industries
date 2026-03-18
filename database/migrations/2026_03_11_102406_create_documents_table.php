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
        if (!Schema::hasTable('documents')) {
            Schema::create('documents', function (Blueprint $table) {
                $table->id();
                $table->foreignId('tenant_id')->constrained()->onDelete('cascade');
                $table->morphs('documentable'); // truck, driver, user
                $table->foreignId('compliance_item_id')->nullable()->constrained()->onDelete('set null');
                $table->string('name');
                $table->string('file_path');
                $table->date('expiry_date')->nullable();
                $table->string('status')->default('active');
                $table->timestamps();

                $table->index(['tenant_id', 'status']);
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('documents');
    }
};
