<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('role', 20)->default('buyer')->after('password')->index();
            $table->string('phone', 20)->nullable()->after('role');
            $table->string('division', 50)->nullable()->after('phone');
            $table->string('district', 50)->nullable()->after('division')->index();
            $table->string('address')->nullable()->after('district');
            $table->string('business_name', 150)->nullable()->after('address');
            $table->text('bio')->nullable()->after('business_name');
            $table->string('profile_photo')->nullable()->after('bio');
            $table->boolean('is_active')->default(true)->after('profile_photo');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['role', 'phone', 'division', 'district', 'address', 'business_name', 'bio', 'profile_photo', 'is_active']);
        });
    }
};
