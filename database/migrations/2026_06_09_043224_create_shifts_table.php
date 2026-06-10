<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('shifts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('librarian_id')->constrained('librarians')->onDelete('cascade');
            $table->date('дата');
            $table->time('начало');
            $table->time('конец');
            $table->integer('обслужено_читателей')->default(0);
            $table->integer('выдано_книг')->default(0);
            $table->integer('принято_книг')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('shifts');
    }
};
