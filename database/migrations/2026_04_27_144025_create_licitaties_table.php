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
        Schema::create('licitatii', function (Blueprint $table) {
            $table->id();
            $table->dateTime('datetime_gasire')->nullable();
            $table->dateTime('datetime_inceput_scriere')->nullable();
            $table->dateTime('datetime_trimitere')->nullable();
            $table->string('client');
            $table->decimal('valoare_maxima', 15, 2)->nullable();
            $table->decimal('valoare_estimata', 15, 2)->nullable();
            $table->decimal('procent', 5, 2)->nullable();
            $table->decimal('valoare_acceptata', 15, 2)->nullable();
            $table->decimal('procent_acceptata', 5, 2)->nullable();
            $table->string('timp_necesar_implementare')->nullable();
            $table->enum('status', ['gasita', 'in_scriere', 'trimisa', 'in_asteptare', 'acceptata', 'refuzata'])->default('gasita');
            $table->text('observatii')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licitatii');
    }
};
