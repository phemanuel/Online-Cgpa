<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('curriculum_change_logs', function (Blueprint $table) {
            $table->id();
            $table->string('programme', 255);
            $table->string('session1', 9);
            $table->unsignedBigInteger('course_id')->nullable();
            $table->string('event', 40);
            $table->text('reason')->nullable();
            $table->longText('before_data')->nullable();
            $table->longText('after_data')->nullable();
            $table->unsignedBigInteger('user_id')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->index(['programme', 'session1'], 'curriculum_change_scope_idx');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_change_logs');
    }
};
