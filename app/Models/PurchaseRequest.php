<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseRequest extends Model
{
    use HasFactory;

    protected $fillable = [
        'reference',
        'requester_id',
        'product_id',
        'quantity',
        'justification',
        'attachment',
        'status'
    ];

    // Relation : La demande est faite par un utilisateur [cite: 146]
    public function requester()
    {
        return $this->belongsTo(User::class, 'requester_id');
    }

    // Relation : La demande concerne un produit [cite: 152]
    public function product()
    {
        return $this->belongsTo(Product::class);
    }

    // Relation One-to-One : Une PR peut avoir un Bon de Commande (PO) [cite: 81]
    public function purchaseOrder()
    {
        return $this->hasOne(PurchaseOrder::class);
    }
}
