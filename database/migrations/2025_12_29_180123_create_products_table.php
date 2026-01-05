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
    Schema::create('products', function (Blueprint $table) {
        $table->id();
        $table->string('name'); // Nom du produit [cite: 60]
        $table->text('description')->nullable(); // Description [cite: 60]
        $table->float('unit_price'); // Prix unitaire > 0 [cite: 60, 64]

        // Clé étrangère vers la table suppliers [cite: 60, 65, 135]
        $table->foreignId('supplier_id')->constrained()->onDelete('cascade');

        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};
