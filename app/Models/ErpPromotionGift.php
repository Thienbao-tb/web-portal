<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErpPromotionGift extends Model
{
    use HasFactory;

    protected $table = 'erp_promotion_gifts';

    /**
     * Chỉ có created_at, không có updated_at
     */
    const UPDATED_AT = null;

    protected $fillable = [
        'erp_order_promotion_id',
        'applied_sale_item_id',
        'sale_item_id',
        'product_id',
        'product_code',
        'product_name',
        'quantity',
        'is_gift',
    ];

    protected $casts = [
        'applied_sale_item_id' => 'integer',
        'sale_item_id' => 'integer',
        'quantity' => 'decimal:4',
        'is_gift' => 'boolean',
        'created_at' => 'datetime',
    ];

    /**
     * Relationship: Gift thuộc về Order Promotion
     */
    public function orderPromotion()
    {
        return $this->belongsTo(ErpOrderPromotion::class, 'erp_order_promotion_id');
    }

    /**
     * Lấy ERP Order thông qua promotion
     */
    public function getErpOrderAttribute()
    {
        return $this->orderPromotion?->erpOrder;
    }
}
