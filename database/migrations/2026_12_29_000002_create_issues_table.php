<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('issues', function (Blueprint $table) {
            $table->id();
            $table->foreignId('journal_id')->constrained('journals')->restrictOnDelete();
            $table->unsignedInteger('volume');
            $table->unsignedInteger('number');
            $table->unsignedSmallInteger('year');
            $table->string('title');
            $table->string('file_url')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->timestamps();

            $table->unique(['journal_id', 'volume', 'number', 'year']);
            $table->index(['journal_id', 'published_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('issues');
    }
};
