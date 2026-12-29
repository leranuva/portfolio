<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('project_demos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('project_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('type', 20);
            $table->text('description')->nullable();
            $table->string('cover')->nullable();
            $table->json('screenshots')->nullable();
            $table->string('url', 2048)->nullable();
            $table->string('video_url', 2048)->nullable();
            $table->text('instructions')->nullable();
            $table->text('features')->nullable();
            $table->boolean('featured')->default(false);
            $table->boolean('isolated_verified')->default(false);
            $table->unsignedInteger('order')->default(0);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['published_at', 'featured', 'order']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('project_demos');
    }
};
