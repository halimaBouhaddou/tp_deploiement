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
    Schema::create('suppliers', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nom (min 3 car. via validation plus tard) [cite: 50, 56]
        $table->string('email')->unique(); // Email valide [cite: 52, 56]
        $table->string('phone'); // Téléphone [cite: 53]
        $table->text('address'); // Adresse [cite: 54]
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('suppliers');
    }
};
