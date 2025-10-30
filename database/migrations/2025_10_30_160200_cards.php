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
        Schema::create('cards', function (Blueprint $table) {
            $table->id();
            $table->string('number', 20);
            $table->string('pin', 4);
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->date('expires')->nullable();
            $table->dateTime('activated_at')->nullable();
            $table->tinyInteger('activated')->default(0);
            $table->float('balance', 8, 2)->default(0);
            $table->timestamps();
        });
        Schema::create('cards_history', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('card_id')->constrained()->onDelete('cascade');
            $table->float('value', 8, 2)->default(0);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cards');
        Schema::dropIfExists('cards_history');
    }
};
