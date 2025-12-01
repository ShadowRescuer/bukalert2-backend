<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('bookmarks', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->onDelete('cascade');
            $table->foreignId('emergency_service_id')->constrained()->onDelete('cascade');
            $table->string('custom_name')->nullable(); // user can rename the bookmark
            $table->text('notes')->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'emergency_service_id']); // prevent duplicate bookmarks
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('bookmarks');
    }
};
