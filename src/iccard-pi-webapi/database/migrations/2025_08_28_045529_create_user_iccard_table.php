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
        Schema::create('user_iccard', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->onDelete('cascade');
            $table->string('iccard_uid');
            $table->timestamps();
            $table->softDeletes();

            // インデックス
            $table->index('user_id');
            $table->index('iccard_uid');

            // ユニーク制約（1つのIC-Cardは1つのユーザーのみ）
            $table->unique('iccard_uid');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('user_iccard');
    }
};
