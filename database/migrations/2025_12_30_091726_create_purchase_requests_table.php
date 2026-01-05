<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_requests', function (Blueprint $table) {
            $table->id();
            $table->string('reference')->unique(); // Format attendu: PR-2025-XXXX
            $table->foreignId('requester_id')->constrained('users')->onDelete('cascade'); // Lien vers l'employé
            $table->foreignId('product_id')->constrained()->onDelete('cascade'); // Lien vers le produit
            $table->integer('quantity'); // Quantité >= 1 [cite: 77]
            $table->text('justification'); // Justification (min 10 car.) [cite: 78]
            $table->string('attachment')->nullable(); // Chemin du fichier PDF [cite: 70, 77]
            $table->enum('status', ['draft', 'submitted', 'validated', 'rejected'])->default('draft'); //
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_requests');
    }
};
