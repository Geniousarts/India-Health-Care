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
        Schema::create('hospitals', function (Blueprint $table) {
            $table->id();
            $table->string('name')->nullable();
            $table->string('slug');
            $table->string('phone')->nullable();
            $table->string('email')->nullable();
            $table->string('address')->nullable();
            $table->string('location_ids')->nullable();
            $table->string('doctor_ids')->nullable();
            $table->year('year_established')->nullable();
            $table->integer('number_of_beds')->nullable();
            $table->text('facilities_ids')->nullable();
            $table->string('specialty_ids')->nullable();
            $table->string('short_description')->nullable();
            $table->string('small_image')->nullable();
            $table->string('image')->nullable();
            $table->string('logo')->nullable();
            $table->text('text')->nullable();
            $table->decimal('rating')->default(0);
            $table->boolean('featured')->default(0);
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
        Schema::dropIfExists('hospitals');
    }
};
