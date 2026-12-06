<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('leads', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name')->nullable();
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->string('company_name')->nullable();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('lead_source_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('assigned_to')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('status', ['new','contacted','qualified','unqualified','converted','lost'])->default('new');
            $table->unsignedTinyInteger('score')->default(0);
            $table->decimal('estimated_value', 12, 2)->nullable();
            $table->date('next_follow_up')->nullable();
            $table->string('position')->nullable();
            $table->string('website')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('country')->nullable();
            $table->text('notes')->nullable();
            $table->timestamp('converted_at')->nullable();
            $table->unsignedBigInteger('converted_customer_id')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status','assigned_to']);
            $table->index('next_follow_up');
            $table->index('email');
        });
    }
    public function down(): void { Schema::dropIfExists('leads'); }
};
