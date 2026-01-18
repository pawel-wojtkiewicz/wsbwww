<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::create('ocena_historia', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('ocena_id'); // Relacja do oceny
            $table->integer('poprzednia_wartosc');
            $table->string('poprzedni_opis')->nullable();
            $table->unsignedBigInteger('zmienil_id'); // ID nauczyciela
            $table->timestamp('data_zmiany');
            $table->timestamps();

            // Klucze obce (opcjonalne, ale zalecane dla spójności danych)
            $table->foreign('ocena_id')->references('id')->on('oceny')->onDelete('cascade');
            $table->foreign('zmienil_id')->references('id')->on('users');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('ocena_historia');
    }
};
