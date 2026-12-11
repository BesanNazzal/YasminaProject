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
        Schema::create('policies', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->restrictOnDelete();
            $table->unsignedBigInteger('yasminaPolicyID')->unique();
            $table->string('customerName')->index();
            $table->string('customerNationalityID')->index();
            $table->json('personalDetails');
            $table->json('buildingDetails');
            $table->json('address');
            $table->string('insuranceProvider');
            $table->decimal('propertyCost', 15, 2)->nullable();
            $table->decimal('contentsCost', 15, 2)->nullable();
            $table->date('startDate');
            $table->boolean('has_agreed_to_terms_and_conditions');
             $table->decimal('price', 12, 2);
            $table->unsignedInteger('status')->default(0)->index();
            $table->text('paymentLink')->nullable();
            $table->text('policyUrl')->nullable();
            $table->text('invoiceUrl')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('policies');
    }
};
