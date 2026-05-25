<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErpOrderItem extends Model
{
    use HasFactory;

    protected $table = 'erp_order_items';

    /**
     * ID từ ERP, không auto increment
     */
    public $incrementing = false;

    /**
     * Không có timestamps
     */
    public $timestamps = false;

    protected $fillable = [
        'id',
        'erp_order_id',
        'product_id',
        'product_code',
        'product_name',
        'product_type',
        'net_unit_price',
        'unit_price',
        'real_unit_price',
        'quantity',
        'tax_rate_id',
        'tax',
        'item_tax',
        'discount',
        'item_discount',
        'subtotal',
        'product_unit_id',
        'product_unit_code',
        'unit_quantity',
        'gift_id',
        'promotion_id',
        'promotion_product',
        'batch_promotion_id',
        'batch_promotion_code',
        'batch_promotion_name',
        'batch_promotion_tier',
        'batch_promotion_percent',
        'batch_promotion_amount',
        'is_batch_gift',
        'warehouse_id',
        'product_image',
    ];

    protected $casts = [
        'net_unit_price' => 'decimal:4',
        'unit_price' => 'decimal:4',
        'real_unit_price' => 'decimal:4',
        'quantity' => 'decimal:2',
        'item_tax' => 'decimal:4',
        'item_discount' => 'decimal:4',
        'subtotal' => 'decimal:4',
        'unit_quantity' => 'decimal:4',
        'batch_promotion_percent' => 'decimal:4',
        'batch_promotion_amount' => 'decimal:4',
        'promotion_product' => 'boolean',
        'is_batch_gift' => 'boolean',
    ];

    /**
     * Relationship: Item thuộc về ERP Order
     */
    public function erpOrder()
    {
        return $this->belongsTo(ErpOrder::class, 'erp_order_id');
    }

    /**
     * Check xem item có phải quà tặng không
     */
    public function isGift(): bool
    {
        return $this->gift_id > 0 || $this->is_batch_gift;
    }

    /**
     * Check xem item có promotion không
     */
    public function hasPromotion(): bool
    {
        return $this->promotion_id > 0 || $this->batch_promotion_id > 0;
    }

    /**
     * Lấy URL hình ảnh đầy đủ
     */
    public function getProductImageUrlAttribute()
    {
        if (empty($this->product_image)) {
            return null;
        }
        
        // Customize theo cấu hình ERP của bạn
        return config('erp.image_base_url', '') . '/' . $this->product_image;
    }
}
