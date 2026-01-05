<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Supplier extends Model
{
    use HasFactory;

    // Autoriser l'assignation de masse (pour l'enregistrement)
    protected $fillable = ['name', 'email', 'phone', 'address'];

    /**
     * Relation : Un fournisseur possède plusieurs produits (One-to-Many)
     */
    public function products()
    {
        return $this->hasMany(Product::class);
    }
}
