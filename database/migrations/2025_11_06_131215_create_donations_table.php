<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
{
    Schema::create('donations', function (Blueprint $table) {
        $table->id('donation_id');
        
        // Relasi
        $table->foreignId('user_id')->nullable()->constrained('users', 'user_id')->onDelete('set null');
        $table->foreignId('campaign_id')->nullable()->constrained('campaigns', 'campaign_id')->onDelete('set null');

        // Data Donasi
        $table->decimal('amount', 15, 2);
        $table->string('donor_name');
        $table->string('email')->nullable();
        $table->string('bank_name');       
        $table->string('sender_account');   
        $table->string('proof_image');     
        $table->string('payment_method')->default('Transfer Manual');
        
        $table->text('notes')->nullable();
        $table->enum('status', ['PENDING', 'CONFIRMED', 'FAILED', 'CANCELLED'])->default('PENDING');

        $table->timestamps();
    });
}

    public function down(): void
    {
        Schema::dropIfExists('donations');
    }
};