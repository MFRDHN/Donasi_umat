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
        Schema::create('campaigns', function (Blueprint $table) {
            $table->id('campaign_id');
            $table->string('title', 150);
            $table->text('description');

            $table->string('thumbnail')->nullable();
            
            $table->foreignId('category_id')
                  ->constrained('categories', 'category_id')
                  ->onDelete('restrict');

            $table->decimal('target_amount', 15, 2);
            $table->decimal('collected_amount', 15, 2)->default(0);
            $table->date('start_date');
            $table->date('end_date');
            $table->string('status', 20)->default('active'); 

            $table->foreignId('created_by')
                  ->constrained('users', 'user_id')
                  ->onDelete('cascade');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('campaigns');
    }
};
