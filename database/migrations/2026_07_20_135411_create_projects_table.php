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
        Schema::create('projects', function (Blueprint $table) {

            $table->id();

            $table->foreignId('category_id')->constrained()->cascadeOnDelete();

            $table->string('title');

            $table->string('slug')->unique();

            $table->string('technology');

            $table->string('project_type');

            $table->text('short_description');

            $table->longText('description');

            $table->decimal('price', 10, 2);

            $table->decimal('discount_price', 10, 2)->nullable();

            $table->string('thumbnail');

            $table->json('gallery_images');

            $table->string('project_file');

            $table->string('documentation')->nullable();

            $table->json('features');

            $table->text('requirements')->nullable();

            $table->string('demo_url')->nullable();

            $table->string('github_url')->nullable();

            $table->string('video_url')->nullable();

            $table->json('tags')->nullable();

            $table->enum('status', [
                'draft',
                'published'
            ])->default('draft');

            $table->boolean('featured')->default(false);

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('projects');
    }
};
