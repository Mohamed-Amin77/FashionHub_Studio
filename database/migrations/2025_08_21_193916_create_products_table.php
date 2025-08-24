<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('category')->nullable();   // Men, Women, Kids, etc.
            $table->string('size')->nullable();       // XS,S,M,L,XL
            $table->string('color')->nullable();
            $table->decimal('price', 8, 2);
            $table->string('image')->nullable();      // path or URL
            $table->text('description')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
