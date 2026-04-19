<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    
    public function up(): void
    {
        Schema::create('tasks', function (Blueprint $table) {
            $table->id();
            $table->integer('category_id');
            $table->string('name')->unique();
            $table->string('code')->unique();
            $table->text('priority')->nullable();
            $table->text('short_description')->nullable();
            $table->longText('long_description')->nullable();
            $table->text('image')->nullable();
            $table->tinyInteger('featured_status')->default(0);
            $table->tinyInteger('status')->default(1);
            $table->date('due_date')->nullable(); 
            $table->timestamps();
        });
    }

   
    public function down(): void
    {
        Schema::dropIfExists('tasks');
    }
};
