<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{

    public function up(): void
    {
        Schema::create('articles', function (Blueprint $table) {
            $table->bigIncrements('id');

            $table->string('title')->index();

            $table->string('url')->unique();

            $table->text('load_text')->nullable();

            $table->string('language', 10)->nullable()->index();

            $table->enum('type', ['news', 'analysis', 'opinion', 'wiki'])->default('news')->index();

            $table->timestamp('published_at')->nullable()->index();

            $table->string('author')->nullable()->index();

            $table->timestamp('accepted_at')->nullable()->index();

            $table->unsignedBigInteger('accepted_by')->nullable();

            $table->timestamps();

            $table->foreign('accepted_by')->references('id')->on('users')->onDelete('set null');
        });
    }

    public function down(): void
    {
        Schema::table('articles', function (Blueprint $table) {
            $table->dropForeign(['accepted_by']);
        });

        Schema::dropIfExists('articles');
    }
};
