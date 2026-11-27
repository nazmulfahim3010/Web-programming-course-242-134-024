<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('listings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('category_id')->constrained()->restrictOnDelete();
            $table->string('title', 150);
            $table->text('description');
            $table->decimal('quantity', 10, 2);
            $table->string('unit', 20);
            $table->decimal('expected_price', 10, 2);
            $table->decimal('min_order_quantity', 10, 2)->nullable();
            $table->string('division', 50);
            $table->string('district', 50)->index();
            $table->string('pickup_address')->nullable();
            $table->date('available_from');
            $table->string('status', 20)->default('active')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('listings');
    }
};
