<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('discussion_votes', function (Blueprint $table) {
            $table->foreignId('user_id')->after('id')->constrained()->cascadeOnDelete();
            $table->string('votable_type')->after('user_id');
            $table->unsignedBigInteger('votable_id')->after('votable_type');
            $table->tinyInteger('value')->after('votable_id');
            $table->unique(['user_id', 'votable_type', 'votable_id']);
        });
    }

    public function down(): void
    {
        Schema::table('discussion_votes', function (Blueprint $table) {
            $table->dropUnique(['user_id', 'votable_type', 'votable_id']);
            $table->dropColumn(['user_id', 'votable_type', 'votable_id', 'value']);
        });
    }
};