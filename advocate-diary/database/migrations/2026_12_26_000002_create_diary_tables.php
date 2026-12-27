<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('clients', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->string('name');
            $table->string('phone')->nullable();
            $table->string('address')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('cases', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('client_id')->nullable()->constrained()->nullOnDelete();
            $table->string('case_number');
            $table->string('title');
            $table->string('court')->nullable();
            $table->string('case_type')->nullable();
            $table->date('filing_date')->nullable();
            $table->string('status')->default('open');
            $table->string('stage')->nullable();
            $table->string('opposite_party')->nullable();
            $table->text('notes')->nullable();
            $table->date('next_date')->nullable();
            $table->timestamps();
        });

        Schema::create('hearings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->date('hearing_date');
            $table->string('court')->nullable();
            $table->string('purpose')->nullable();
            $table->string('result')->nullable();
            $table->date('next_date')->nullable();
            $table->timestamps();
        });

        Schema::create('diary_entries', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->nullable()->constrained('cases')->nullOnDelete();
            $table->date('entry_date');
            $table->string('title');
            $table->text('body')->nullable();
            $table->timestamps();
        });

        Schema::create('fees', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->decimal('amount', 12, 2);
            $table->string('type')->default('fee');
            $table->string('status')->default('unpaid');
            $table->date('fee_date')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
        });

        Schema::create('documents', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->constrained('cases')->cascadeOnDelete();
            $table->string('path');
            $table->string('original_name');
            $table->string('mime')->nullable();
            $table->unsignedBigInteger('size')->nullable();
            $table->timestamps();
        });

        Schema::create('reminders', function (Blueprint $table) {
            $table->id();
            $table->foreignId('team_id')->constrained()->cascadeOnDelete();
            $table->foreignId('case_id')->nullable()->constrained('cases')->nullOnDelete();
            $table->foreignId('hearing_id')->nullable()->constrained()->nullOnDelete();
            $table->string('title');
            $table->dateTime('remind_at');
            $table->boolean('done')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('reminders');
        Schema::dropIfExists('documents');
        Schema::dropIfExists('fees');
        Schema::dropIfExists('diary_entries');
        Schema::dropIfExists('hearings');
        Schema::dropIfExists('cases');
        Schema::dropIfExists('clients');
    }
};
