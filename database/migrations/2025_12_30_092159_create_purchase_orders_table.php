<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('purchase_orders', function (Blueprint $table) {
            $table->id();
            $table->string('order_number')->unique(); // Format attendu: PO-YYYY-XXXX [cite: 81]
            $table->foreignId('purchase_request_id')->unique()->constrained()->onDelete('cascade'); // One-to-One PR [cite: 81, 180]
            $table->decimal('total_amount', 10, 2); // Calcul: prix produit * quantité [cite: 81, 85]
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('purchase_orders');
    }
};
