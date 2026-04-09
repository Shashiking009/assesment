<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('roles', function (Blueprint $table): void {
            $table->id();
            $table->string('name', 20)->unique();
            $table->timestamps();
        });

        Schema::create('users', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('role_id')->constrained('roles');
            $table->string('name');
            $table->string('email')->unique();
            $table->string('mobile_number', 20)->nullable();
            $table->boolean('is_active')->default(true);
            $table->string('password');
            $table->rememberToken();
            $table->timestamps();
            $table->index(['role_id', 'is_active']);
        });

        Schema::create('student_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('roll_number', 50)->unique();
            $table->string('branch', 100);
            $table->string('section', 20);
            $table->string('guardian_name', 120);
            $table->string('guardian_mobile', 20);
            $table->timestamps();
            $table->index(['branch', 'section']);
        });

        Schema::create('faculty_profiles', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->string('id_card_path');
            $table->timestamps();
        });

        Schema::create('exams', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('faculty_id')->constrained('users');
            $table->string('title');
            $table->text('description')->nullable();
            $table->unsignedInteger('duration_minutes');
            $table->timestamp('starts_at');
            $table->timestamp('ends_at');
            $table->boolean('is_result_published')->default(false);
            $table->timestamps();
            $table->index(['faculty_id', 'starts_at']);
            $table->index(['starts_at', 'ends_at']);
        });

        Schema::create('questions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams')->cascadeOnDelete();
            $table->enum('type', ['mcq', 'descriptive'])->default('mcq');
            $table->text('question_text');
            $table->text('correct_answer')->nullable();
            $table->unsignedTinyInteger('marks')->default(1);
            $table->timestamps();
            $table->index('exam_id');
        });

        Schema::create('question_options', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('question_id')->constrained('questions')->cascadeOnDelete();
            $table->string('label', 5);
            $table->text('value');
            $table->timestamps();
            $table->index(['question_id', 'label']);
        });

        Schema::create('attempts', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('exam_id')->constrained('exams');
            $table->foreignId('student_id')->constrained('users');
            $table->timestamp('started_at');
            $table->timestamp('submitted_at')->nullable();
            $table->enum('status', ['in_progress', 'submitted', 'auto_submitted'])->default('in_progress');
            $table->decimal('score_percentage', 5, 2)->nullable();
            $table->timestamps();
            $table->unique(['exam_id', 'student_id']);
            $table->index(['status', 'submitted_at']);
        });

        Schema::create('answers', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attempt_id')->constrained('attempts')->cascadeOnDelete();
            $table->foreignId('question_id')->constrained('questions');
            $table->string('selected_option')->nullable();
            $table->longText('descriptive_answer')->nullable();
            $table->boolean('is_correct')->nullable();
            $table->timestamps();
            $table->unique(['attempt_id', 'question_id']);
        });

        Schema::create('results', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('attempt_id')->constrained('attempts')->cascadeOnDelete();
            $table->unsignedInteger('total_marks');
            $table->unsignedInteger('obtained_marks');
            $table->decimal('percentage', 5, 2);
            $table->timestamp('published_at')->nullable();
            $table->timestamps();
            $table->index(['published_at', 'percentage']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('results');
        Schema::dropIfExists('answers');
        Schema::dropIfExists('attempts');
        Schema::dropIfExists('question_options');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('exams');
        Schema::dropIfExists('faculty_profiles');
        Schema::dropIfExists('student_profiles');
        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
