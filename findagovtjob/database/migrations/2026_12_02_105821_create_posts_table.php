<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('posts', function (Blueprint $table) {
            $table->id();
            $table->string('type'); // job|result|admit_card|answer_key|news|syllabus
            $table->foreignId('exam_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('department_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('qualification_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('state_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('author_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('lead')->nullable();
            $table->string('authority')->nullable();
            $table->string('status')->default('draft'); // draft|published|archived
            $table->unsignedInteger('vacancies')->nullable();
            $table->date('last_date')->nullable();
            $table->date('declared_at')->nullable();
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_verified')->default(false);
            $table->timestamp('verified_at')->nullable();
            $table->string('verified_by')->nullable();
            $table->string('source_url')->nullable();
            $table->string('badge_label')->nullable();
            $table->date('objection_start')->nullable();
            $table->date('objection_end')->nullable();
            $table->json('facts')->nullable();
            $table->json('important_dates')->nullable();
            $table->json('tables')->nullable();
            $table->json('steps')->nullable();
            $table->json('bullets')->nullable();
            $table->json('official_links')->nullable();
            $table->json('faqs')->nullable();
            $table->longText('body_html')->nullable();
            $table->string('meta_title')->nullable();
            $table->text('meta_description')->nullable();
            $table->unsignedInteger('views')->default(0);
            $table->timestamps();
            $table->softDeletes();

            $table->index(['type', 'status']);
            $table->index('last_date');
            $table->index('published_at');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('posts');
    }
};
