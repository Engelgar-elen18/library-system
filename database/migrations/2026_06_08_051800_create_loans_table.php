<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('loans', function (Blueprint $table) {
            $table->id();
            $table->foreignId('книга_id')->constrained('books')->onDelete('cascade');
            $table->foreignId('читатель_id')->constrained('readers')->onDelete('cascade');
            $table->date('дата_выдачи');
            $table->date('плановый_срок_возврата');
            $table->date('фактическая_дата_возврата')->nullable();
            $table->boolean('просрочка')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('loans');
    }
};
