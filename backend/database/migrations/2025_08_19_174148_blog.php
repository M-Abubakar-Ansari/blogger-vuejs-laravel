<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('blogs', function (Blueprint $table) {
            $table->id(); 
            $table->string('author');
            $table->string('title');
            $table->text('blog_text');
            $table->integer('readings')->default(0);
            $table->integer('likes')->default(0);
            $table->string('status')->default('draft');
            $table->text('description')->nullable();
            $table->text('catagory')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('blogs');
    }
};
