<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('books', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->text('description');//->nullable();
            // simpan nama penulis langsung tanpa FK
            $table->string('author_id');//->nullable();
            $table->integer('price');//->default(0);
            $table->integer('stock');//->default(0);
            $table->string('cover_photo');//->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('books');
    }
};
