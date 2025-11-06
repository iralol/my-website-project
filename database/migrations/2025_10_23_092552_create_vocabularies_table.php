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
    Schema::create('vocabularies', function (Blueprint $table) {
        $table->id();
        $table->string('chinese_word');
        $table->string('pinyin')->nullable();
        $table->string('english_meaning');
        $table->enum('level', ['HSK1', 'HSK2'])->default('HSK1');
        $table->string('audio_url')->nullable(); // 🔊 add this line
        $table->timestamps();
    });
}


    public function down(): void
    {
        Schema::dropIfExists('vocabularies');
    }
};