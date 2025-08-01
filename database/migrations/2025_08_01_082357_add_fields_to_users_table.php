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
            $table->enum('role', ['CLIENT', 'VENDEUR', 'TRANSPORTEUR', 'MECANICIEN', 'GARAGE', 'GROSSISTE', 'PARTICULIER'])->default('CLIENT');
            $table->string('phone')->nullable();
            $table->text('address')->nullable();
            $table->string('city')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('country')->default('France');
            $table->boolean('is_verified')->default(false);
            $table->boolean('is_active')->default(true);
            $table->string('profile_image')->nullable();
            $table->string('company_name')->nullable();
            $table->string('siret', 14)->nullable()->unique();
            $table->string('tva_number', 20)->nullable()->unique();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn([
                'role',
                'phone',
                'address',
                'city',
                'postal_code',
                'country',
                'is_verified',
                'is_active',
                'profile_image',
                'company_name',
                'siret',
                'tva_number'
            ]);
        });
    }
};
