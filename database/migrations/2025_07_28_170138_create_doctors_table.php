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
        Schema::create('doctors', function (Blueprint $table) {
            $table->id();
            $table->string('first_name')->nullable();
            $table->string('middle_name')->nullable();
            $table->string('last_name')->nullable();
            $table->string('slug');
            $table->string('email')->nullable();
            $table->string('phone')->nullable();
            $table->enum('gender', ['male', 'female', 'other'])->nullable();
            $table->unsignedBigInteger('hospital_id');
            $table->json('specialty_ids')->nullable();
            $table->json('service_ids')->nullable();
            $table->json('education_ids')->nullable();
            $table->decimal('consultation_price')->nullable();
            $table->string('address')->nullable();
            $table->string('short_description')->nullable();
            $table->text('text')->nullable();
            $table->text('bio')->nullable();
            $table->decimal('rating')->default(0);
            $table->boolean('featured')->default(0);
            $table->string('profile_image')->nullable();
            $table->boolean('status')->default(0);
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('doctors');
    }
};
