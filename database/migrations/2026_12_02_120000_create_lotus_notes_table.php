<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('lotus_notes', function (Blueprint $table) {
            $table->id();
            $table->string('chapter_name');
            $table->string('translation');
            $table->date('read_on')->nullable();
            $table->string('discuss_line');
            $table->string('group_name');
            $table->boolean('discussed')->default(false);
            $table->text('note')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('lotus_notes');
    }
};
