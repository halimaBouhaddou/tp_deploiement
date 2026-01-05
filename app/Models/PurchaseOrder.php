<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'order_number',
        'purchase_request_id',
        'total_amount'
    ];

    // Relation inverse : Le PO appartient à une PR [cite: 180]
    public function purchaseRequest()
    {
        return $this->belongsTo(PurchaseRequest::class);
    }
}
