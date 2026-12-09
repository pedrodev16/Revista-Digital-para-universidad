<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('categories', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('slug')->unique(); $table->timestamps(); });
        Schema::create('campuses', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('slug')->unique(); $table->timestamps(); });
        Schema::create('programs', function (Blueprint $table) { $table->id(); $table->string('name')->unique(); $table->string('slug')->unique(); $table->timestamps(); });
        Schema::create('posts', function (Blueprint $table) {
            $table->id(); $table->foreignId('category_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('campus_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('title'); $table->string('slug')->unique();
            $table->text('excerpt')->nullable(); $table->longText('body'); $table->string('image_path')->nullable();
            $table->enum('status', ['draft','published','archived'])->default('draft'); $table->boolean('featured')->default(false);
            $table->timestamp('published_at')->nullable(); $table->timestamps();
            $table->index(['status','published_at']); $table->index(['category_id','campus_id','program_id']);
        });
        Schema::create('events', function (Blueprint $table) {
            $table->id(); $table->foreignId('campus_id')->nullable()->constrained()->nullOnDelete(); $table->foreignId('program_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete(); $table->string('title'); $table->text('description')->nullable();
            $table->string('venue')->nullable(); $table->dateTime('starts_at'); $table->dateTime('ends_at')->nullable(); $table->timestamps();
            $table->index('starts_at');
        });
        Schema::create('contact_messages', function (Blueprint $table) { $table->id(); $table->string('name'); $table->string('email'); $table->string('subject')->nullable(); $table->text('message'); $table->timestamp('read_at')->nullable(); $table->timestamps(); });
    }
    public function down(): void { Schema::dropIfExists('contact_messages'); Schema::dropIfExists('events'); Schema::dropIfExists('posts'); Schema::dropIfExists('programs'); Schema::dropIfExists('campuses'); Schema::dropIfExists('categories'); }
};
