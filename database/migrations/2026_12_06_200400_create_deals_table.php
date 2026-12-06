<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('deals', function (Blueprint $table) {
            $table->id();
            $table->string('title');
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('contact_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('pipeline_stage_id')->constrained()->cascadeOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->decimal('value', 12, 2)->default(0);
            $table->string('currency', 10)->default('USD');
            $table->unsignedTinyInteger('probability')->default(0);
            $table->date('expected_close_date')->nullable();
            $table->date('actual_close_date')->nullable();
            $table->enum('status', ['open','won','lost'])->default('open');
            $table->text('lost_reason')->nullable();
            $table->text('notes')->nullable();
            $table->unsignedInteger('position')->default(0); // kanban ordering
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status','owner_id']);
            $table->index('pipeline_stage_id');
        });
    }
    public function down(): void { Schema::dropIfExists('deals'); }
};
