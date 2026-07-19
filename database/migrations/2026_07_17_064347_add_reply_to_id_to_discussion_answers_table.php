<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discussion_answers', function (Blueprint $table) {
            $table->foreignId('reply_to_id')->nullable()->after('question_id')
                ->constrained('discussion_answers')->nullOnDelete();
        });
    }

    public function down(): void
    {
        Schema::table('discussion_answers', function (Blueprint $table) {
            $table->dropConstrainedForeignId('reply_to_id');
        });
    }
};