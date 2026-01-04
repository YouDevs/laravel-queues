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
        Schema::create('workflows', function (Blueprint $table) {
            $table->id();
            // estado del proceso
            $table->string('status')->default('processing'); // processing | completed | failed

            // UI friendly
            $table->unsignedTinyInteger('progress')->default(0); // 0..100
            $table->string('current_step')->nullable();

            // opcional: guardar "resultado" simulado
            $table->text('result')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('workflows');
    }
};
