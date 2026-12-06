<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('activities', function (Blueprint $table) {
            $table->id();
            $table->string('subject');
            $table->enum('type', ['call','meeting','email','note','follow_up','other'])->default('note');
            $table->text('description')->nullable();
            $table->nullableMorphs('related'); // lead, contact, customer, deal, opportunity
            $table->foreignId('user_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('scheduled_at')->nullable();
            $table->dateTime('completed_at')->nullable();
            $table->unsignedSmallInteger('duration_minutes')->nullable();
            $table->string('outcome')->nullable();
            $table->enum('status', ['planned','completed','cancelled'])->default('planned');
            $table->timestamps();
            $table->softDeletes();
            $table->index(['type','status','scheduled_at']);
        });
    }
    public function down(): void { Schema::dropIfExists('activities'); }
};
