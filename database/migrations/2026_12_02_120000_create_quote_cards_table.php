<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('quote_cards', function (Blueprint $table) {
            $table->id();
            $table->string('quote_line');
            $table->string('source_name');
            $table->date('shown_on')->nullable();
            $table->boolean('verified')->default(false);
            $table->string('tradition');
            $table->boolean('share')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quote_cards');
    }
};
