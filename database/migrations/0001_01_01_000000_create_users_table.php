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
    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('firstname'); // Ajouté : Prénom
        $table->string('lastname');  // Ajouté : Nom
        $table->string('email')->unique();
        $table->timestamp('email_verified_at')->nullable();
        $table->string('password');

        // Ajouté : Rôle avec 'employee' par défaut
        $table->enum('role', ['admin', 'manager', 'employee'])->default('employee');

        $table->rememberToken();
        $table->timestamps();
    });

    // Vous pouvez laisser les autres Schema::create (password_reset_tokens, etc.) tels quels
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
