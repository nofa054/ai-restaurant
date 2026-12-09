<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('ai_results', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->string('type'); // menu_desc, sales_insight, review_summary
            $table->text('prompt');
            $table->text('result');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('ai_results');
    }
};
