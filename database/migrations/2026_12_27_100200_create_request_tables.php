<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('contact_inquiries', function (Blueprint $table) {
            $this->contactColumns($table);
            $table->string('subject', 150);
            $table->text('message');
        });

        Schema::create('demo_requests', function (Blueprint $table) {
            $this->contactColumns($table);
            $table->foreignId('product_id')->constrained()->restrictOnDelete();
            $table->text('message')->nullable();
            $table->string('availability')->nullable();
        });

        Schema::create('quote_requests', function (Blueprint $table) {
            $this->contactColumns($table);
            $table->string('system_type', 150);
            $table->text('description');
            $table->string('budget', 100)->nullable();
            $table->text('additional_info')->nullable();
        });

        Schema::create('request_notes', function (Blueprint $table) {
            $table->id();
            $table->morphs('requestable');
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->text('body');
            $table->timestamps();
        });

        Schema::create('activity_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->nullable()->constrained()->nullOnDelete();
            $table->string('action', 50);
            $table->nullableMorphs('subject');
            $table->json('changes')->nullable();
            $table->timestamp('created_at')->useCurrent()->index();
        });

        Schema::table('users', function (Blueprint $table) {
            $table->boolean('is_active')->default(true);
            $table->timestamp('last_login_at')->nullable();
        });
    }

    public function down(): void
    {
        Schema::table('users', fn (Blueprint $table) => $table->dropColumn(['is_active', 'last_login_at']));

        foreach (['activity_logs', 'request_notes', 'quote_requests', 'demo_requests', 'contact_inquiries'] as $table) {
            Schema::dropIfExists($table);
        }
    }

    /** Columnas comunes a los tres tipos de solicitud. */
    private function contactColumns(Blueprint $table): void
    {
        $table->id();
        $table->string('name', 120);
        $table->string('company', 150);
        $table->string('email');
        $table->string('phone', 30);
        $table->string('status', 20)->default('new');
        $table->timestamps();
        $table->softDeletes();
        $table->index(['status', 'created_at']);
    }
};
