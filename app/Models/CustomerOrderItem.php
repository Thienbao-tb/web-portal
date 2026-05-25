<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerOrderItem extends Model
{
    use HasFactory;

    protected $table = 'customer_order_items';

    /**
     * Disable timestamps vì bảng chỉ có created_at dạng int
     */
    public $timestamps = false;

    protected $fillable = [
        'customer_order_id',
        'product_id',
        'product_code',
        'product_name',
        'product_unit_code',
        'quantity',
        'unit_price',
        'created_at',
    ];

    protected $casts = [
        'quantity' => 'decimal:4',
        'unit_price' => 'decimal:4',
    ];

    /**
     * Relationship: Item thuộc về Order
     */
    public function order()
    {
        return $this->belongsTo(CustomerOrder::class, 'customer_order_id');
    }


    /**
     * Tính thành tiền của item
     */
    public function getSubtotalAttribute()
    {
        return $this->quantity * $this->unit_price;
    }
}
