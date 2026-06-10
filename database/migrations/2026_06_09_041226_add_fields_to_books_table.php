<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->string('издательство')->nullable()->after('год');
            $table->enum('состояние', ['в_зале', 'на_руках', 'списана'])->default('в_зале')->after('издательство');
        });
    }

    public function down(): void
    {
        Schema::table('books', function (Blueprint $table) {
            $table->dropColumn(['издательство', 'состояние']);
        });
    }
};
