<?php
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
return new class extends Migration {
    public function up(): void {
        Schema::create('customers', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('type')->default('business'); // business, individual
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->foreignId('company_id')->nullable()->constrained()->nullOnDelete();
            $table->foreignId('owner_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('category')->nullable(); // VIP, Regular, Prospect, etc.
            $table->string('industry')->nullable();
            $table->string('website')->nullable();
            $table->string('address')->nullable();
            $table->string('city')->nullable();
            $table->string('state')->nullable();
            $table->string('country')->nullable();
            $table->string('postal_code')->nullable();
            $table->string('tax_number')->nullable();
            $table->enum('status', ['active','inactive','churned'])->default('active');
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->softDeletes();
            $table->index(['status','owner_id']);
        });

        Schema::table('contacts', function (Blueprint $table) {
            $table->foreign('customer_id')->references('id')->on('customers')->nullOnDelete();
        });
        Schema::table('leads', function (Blueprint $table) {
            $table->foreign('converted_customer_id')->references('id')->on('customers')->nullOnDelete();
        });
    }
    public function down(): void {
        Schema::table('leads', function (Blueprint $table) { $table->dropForeign(['converted_customer_id']); });
        Schema::table('contacts', function (Blueprint $table) { $table->dropForeign(['customer_id']); });
        Schema::dropIfExists('customers');
    }
};
