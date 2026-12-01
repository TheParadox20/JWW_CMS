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
        Schema::create('articles', function (Blueprint $table) {
            $table->id();
            $table->string('type')->default('article');
            $table->string('slug')->unique();
            $table->string('title');
            $table->string('subtitle');
            $table->string('deck')->nullable();
            $table->string('category');
            $table->string('running_head');
            $table->string('byline');
            $table->string('meta_description')->nullable();
            $table->text('excerpt')->nullable();
            $table->string('feature_overline')->nullable();
            $table->string('feature_heading')->nullable();
            $table->text('teaser_left');
            $table->text('teaser_right');
            $table->json('body_pages');
            $table->foreignId('pdf_asset_id')->nullable()->constrained('assets')->restrictOnDelete();
            $table->boolean('is_featured')->default(false);
            $table->timestamp('published_at')->nullable()->index();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('articles');
    }
};
