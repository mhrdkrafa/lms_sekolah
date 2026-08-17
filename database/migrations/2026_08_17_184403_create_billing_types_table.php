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
        Schema::create('billing_types', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->decimal('amount', 12, 2)->default(0);
            $table->boolean('is_recurring')->default(false); // e.g., SPP is recurring
            $table->integer('due_date_day')->nullable(); // For recurring: day of month (1-31)
            $table->enum('late_fee_type', ['flat', 'percentage'])->nullable();
            $table->decimal('late_fee_amount', 12, 2)->nullable();
            $table->timestamps();
            $table->softDeletes();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('billing_types');
    }
};
