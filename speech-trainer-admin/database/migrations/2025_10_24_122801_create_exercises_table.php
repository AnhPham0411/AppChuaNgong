<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('lesson_id')->constrained()->onDelete('cascade');
            $table->enum('type', ['speaking', 'quiz', 'theory_check']);
            $table->text('question')->nullable(); // câu hỏi
            $table->string('audio_sample')->nullable(); // file mẫu cho speaking
            $table->json('options')->nullable(); // đáp án trắc nghiệm
            $table->string('answer')->nullable(); // đáp án đúng
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('exercises');
    }

};
