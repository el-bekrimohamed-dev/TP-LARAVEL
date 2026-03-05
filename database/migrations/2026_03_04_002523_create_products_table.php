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
    $table->id(); // [cite: 75]
    $table->string('name'); // [cite: 76]
    $table->text('description')->nullable(); // [cite: 77]
    $table->decimal('price', 8, 2); // [cite: 78]
    $table->integer('stock')->default(0); // [cite: 79]
    $table->string('category')->default('general'); // [cite: 80]
    $table->timestamps(); // [cite: 81]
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
