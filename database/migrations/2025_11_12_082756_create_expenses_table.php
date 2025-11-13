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
        Schema::create('expenses', function (Blueprint $table) {
            $table->id();
            $table->string(column: 'title');
            $table->string(column: 'date_shopping')->nullable();
            $table->string(column: 'change')->nullable();
            $table->string(column: 'amount, total:12, places:2')->nullable();
            $table->string(column: 'note');
            $table->string(column: 'receipt_image')->nullable();
            $table->string(column: 'parsed_data')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('expenses');
    }
};
