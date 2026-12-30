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
        Schema::table('users', function (Blueprint $table) {
            $table->string('number_identity')->unique()->nullable()->after('email');
            $table->enum('gender', ['l', 'p'])->nullable()->after('number_identity');
            $table->text('address')->nullable()->after('gender');
            $table->string('phone', 20)->after('address')->nullable();
            $table->boolean('is_active')->default(true)->after('phone');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['number_identity', 'gender', 'address', 'phone', 'is_active']); 
        });
    }
};
