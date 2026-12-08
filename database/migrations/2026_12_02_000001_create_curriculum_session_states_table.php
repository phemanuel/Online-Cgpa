<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('curriculum_session_states', function (Blueprint $table) {
            $table->id();
            $table->string('programme', 255);
            $table->string('session1', 9);
            $table->string('status', 20)->default('draft');
            $table->timestamps();
            $table->unique(['programme', 'session1'], 'curriculum_session_programme_unique');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('curriculum_session_states');
    }
};
