<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discussion_answers', function (Blueprint $table) {
            $table->foreignId('question_id')->after('id')->constrained('discussion_questions')->cascadeOnDelete();
            $table->foreignId('user_id')->after('question_id')->constrained()->cascadeOnDelete();
            $table->text('body')->after('user_id');
            $table->integer('votes')->default(0)->after('body');
        });
    }

    public function down(): void
    {
        Schema::table('discussion_answers', function (Blueprint $table) {
            $table->dropColumn(['question_id', 'user_id', 'body', 'votes']);
        });
    }
};