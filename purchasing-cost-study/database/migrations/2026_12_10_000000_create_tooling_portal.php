<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('role', 20)->index();
            $table->string('password')->nullable();
            $table->string('activation_hash', 64)->nullable()->unique();
            $table->timestamp('activation_expires_at')->nullable();
            $table->timestamps();
        });
        Schema::create('tooling_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference', 100)->unique();
            $table->foreignId('created_by')->constrained('users');
            $table->string('exchange_rate', 20);
            $table->date('target_date')->nullable();
            $table->json('parts');
            $table->timestamps();
        });
        Schema::create('tooling_offers', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tooling_request_id')->constrained()->cascadeOnDelete();
            $table->foreignId('supplier_id')->constrained('users');
            $table->unique(['tooling_request_id', 'supplier_id']);
            $table->json('lines')->nullable();
            $table->mediumText('logo')->nullable();
            $table->unsignedInteger('revision')->default(0);
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tooling_offers');
        Schema::dropIfExists('tooling_requests');
        Schema::dropIfExists('users');
    }
};
