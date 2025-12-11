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
        Schema::create('kampovis', function (Blueprint $table) {
            $table->id();
            $table->string('naziv');
            $table->string('mesto');
            $table->date('datum_pocetka');
             $table->date('datum_zavrsetka');
            $table->integer('broj_slobodnih_mesta');
            $table->string('kontakt');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('kampovis');
    }
};
