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
    Schema::create('reports', function (Blueprint $table) {
        $table->id();
        $table->string('patient_name');
        $table->string('report_type'); // blood, mri, ct, etc.
        $table->string('file_path')->nullable(); // Path to the uploaded PDF/Image
        
        // THIS IS THE FLEXIBLE FORMAT YOU ASKED FOR
        $table->json('details')->nullable(); 
        
        $table->string('status')->default('pending'); // pending, analyzed
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('reports');
    }
};
