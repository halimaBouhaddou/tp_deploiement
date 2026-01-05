<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    /**
     * Les attributs qui peuvent être remplis en masse.
     * (C'est la sécurité "Mass Assignment" vue dans votre cours)
     */
    protected $fillable = [
        'name',
        'description',
        'unit_price',
        'supplier_id',
    ];

    /**
     * Relation : Un produit appartient à un seul fournisseur (Many-to-One)
     * C'est l'inverse de la relation dans le modèle Supplier.
     */
    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }

    /**
     * Optionnel : Relation vers les demandes d'achat (Purchase Requests)
     * Un produit peut être présent dans plusieurs demandes d'achat.
     */
    public function purchaseRequests()
    {
        return $this->hasMany(PurchaseRequest::class);
    }
}
