<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseOrder extends Model
{
    use HasFactory;

    protected $fillable = [
        'supplier_id', 'po_number', 'order_date',
        'item_name', 'quantity', 'total_amount', 'status'
    ];

    public function supplier()
    {
        return $this->belongsTo(Supplier::class);
    }
}