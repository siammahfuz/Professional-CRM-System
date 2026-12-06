<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('opportunities', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->foreignId('customer_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('lead_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('product_id')->nullable()->constrained()->nullOnDelete();
            $table->decimal('expected_revenue', 12, 2)->default(0);
            $table->unsignedTinyInteger('probability')->default(0);
            $table->date('expected_close_date')->nullable();
            $table->enum('stage', ['prospecting','qualification','proposal','negotiation','closed_won','closed_lost'])->default('prospecting');
            $table->enum('status', ['open','won','lost'])->default('open');
            $table->text('description')->nullable();
            $table->text('next_step')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status','owner_id']);
        });
    }
    public function down(): void { Schema::dropIfExists('opportunities'); }
};
