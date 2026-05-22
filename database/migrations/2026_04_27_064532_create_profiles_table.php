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
    Schema::create('profiles', function (Blueprint $table) {
        $table->id();
        $table->string('patient_name')->unique(); 
        $table->integer('age')->nullable();
        $table->string('gender')->nullable();
        $table->string('weight')->nullable(); 
        $table->string('height')->nullable(); 
        $table->string('goal')->nullable(); 
        $table->string('condition')->nullable(); 
        $table->string('restrictions')->nullable(); 
        $table->text('allergies')->nullable();
        $table->string('cuisine')->nullable();
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('profiles');
    }
};
