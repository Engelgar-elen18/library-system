<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('librarians', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('должность')->default('библиотекарь');
            $table->string('телефон')->nullable();
            $table->time('смена_начало')->default('09:00');
            $table->time('смена_конец')->default('18:00');
            $table->enum('день_недели', ['пн','вт','ср','чт','пт','сб','вс'])->default('пн');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('librarians');
    }
};
