<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('plot_id')->constrained()->cascadeOnDelete();
            // the crop is optional; deleting a crop keeps the expense on the plot
            $table->foreignId('crop_id')->nullable()->constrained()->nullOnDelete();
            $table->string('category', 30)->index();
            $table->string('description', 200)->nullable();
            $table->decimal('amount', 12, 2);
            $table->date('spent_on')->index();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
