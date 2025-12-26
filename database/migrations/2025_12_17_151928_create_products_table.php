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
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');               // Product name
            $table->decimal('price', 12, 2);      // Price with two decimal places
            $table->string('imageUrl');           // URL for the product image
            $table->decimal('rating', 2, 1);      // Rating as a decimal (1 decimal place)
            $table->boolean('isPowered');         // Product power status (boolean)
            $table->string('category');           // Category of the product
            $table->timestamps();                // Created and updated timestamps
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
