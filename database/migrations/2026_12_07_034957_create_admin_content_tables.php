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
        if (! Schema::hasTable('articles')) {
            Schema::create('articles', function (Blueprint $table): void {
                $table->id();
                $table->string('title');
                $table->string('slug')->unique();
                $table->string('excerpt');
                $table->longText('body');
                $table->string('image_path')->nullable();
                $table->boolean('is_published')->default(false);
                $table->timestamp('published_at')->nullable();
                $table->timestamps();
            });
        }

        if (! Schema::hasTable('company_profiles')) {
            Schema::create('company_profiles', function (Blueprint $table): void {
                $table->id();
                $table->string('name');
                $table->string('tagline');
                $table->text('about');
                $table->text('vision');
                $table->text('mission');
                $table->string('email');
                $table->string('phone');
                $table->text('address');
                $table->string('hours');
                $table->unsignedSmallInteger('founded');
                $table->unsignedInteger('stats_clients')->default(0);
                $table->unsignedTinyInteger('stats_satisfaction')->default(0);
                $table->timestamps();
            });
        }

        if (Schema::hasTable('projects') && ! Schema::hasColumn('projects', 'image_path')) {
            Schema::table('projects', function (Blueprint $table): void {
                $table->string('image_path')->nullable();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Content tables may predate this migration in an existing installation.
    }
};
