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
        Schema::create('posts', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->uuid('author_id');
            $table->text('content');
            $table->enum('type', ['question', 'recommendation', 'showcase', 'deal', 'tutorial']);
            $table->enum('category', ['auto', 'moto', 'truck', 'general']);
            $table->json('images')->nullable();
            $table->json('tags')->nullable();
            $table->integer('likes_count')->default(0);
            $table->integer('comments_count')->default(0);
            $table->integer('shares_count')->default(0);
            $table->string('location', 255)->nullable();
            
            // Info produit si c'est un deal/showcase
            $table->string('product_name', 255)->nullable();
            $table->string('product_brand', 100)->nullable();
            $table->string('product_model', 100)->nullable();
            $table->integer('product_year')->nullable();
            $table->decimal('product_price', 10, 2)->nullable();
            $table->enum('product_condition', ['neuf', 'occasion', 'reconditionné'])->nullable();
            
            $table->boolean('is_active')->default(true);
            $table->timestamps();
            
            $table->foreign('author_id')->references('id')->on('users')->onDelete('cascade');
            
            // Index
            $table->index('author_id');
            $table->index('type');
            $table->index('category');
            $table->index('created_at');
            $table->index('is_active');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
