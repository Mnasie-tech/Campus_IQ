<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discussion_questions', function (Blueprint $table) {
            $table->foreignId('user_id')->after('id')->constrained()->cascadeOnDelete();
            $table->string('title')->after('user_id');
            $table->text('body')->after('title');
            $table->integer('votes')->default(0)->after('body');
            $table->foreignId('best_answer_id')->nullable()->after('votes');
        });
    }

    public function down(): void
    {
        Schema::table('discussion_questions', function (Blueprint $table) {
            $table->dropColumn(['user_id', 'title', 'body', 'votes', 'best_answer_id']);
        });
    }
};