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
        Schema::create('treninzi', function (Blueprint $table) {
            $table->id();

            // Veza sa kampovima
            $table->unsignedBigInteger('kamp_id');
            $table->foreign('kamp_id')
                  ->references('id')
                  ->on('kampovis')
                  ->onDelete('cascade'); // ako se kamp obriše, brišu se i treninzi

            // Veza sa trenerom (user koji ima ulogu 'trener')
            $table->unsignedBigInteger('trener_id');
            $table->foreign('trener_id')
                  ->references('id')
                  ->on('users')
                  ->onDelete('cascade');

            // Podaci o treningu
            $table->string('naziv');
            $table->text('opis')->nullable();
            $table->date('datum');
            $table->time('vreme');

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('treninzi');
    }
};
