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
        Schema::create('user_exercises', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('exercise_id')->constrained()->onDelete('cascade');
            $table->integer('score')->nullable(); // điểm số
            $table->string('recording_path')->nullable(); // file ghi âm
            $table->timestamp('submitted_at')->nullable(); // thời gian nộp
            $table->timestamps();
        });
    }

    public function down()
    {
        Schema::dropIfExists('user_exercises');
    }

};
