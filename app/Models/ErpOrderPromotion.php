<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErpOrderPromotion extends Model
{
    use HasFactory;

    protected $table = 'erp_order_promotions';

    /**
     * Chỉ có created_at, không có updated_at
     */
    const UPDATED_AT = null;

    protected $fillable = [
        'erp_order_id',
        // Thông tin sản phẩm được áp dụng KM (mỗi SP = 1 record)
        'sale_item_id',
        'applied_product_id',
        'applied_product_code',
        'applied_product_name',
        'applied_quantity',
        'applied_unit_price',
        'applied_line_total',
        // Thông tin CTKM
        'promotion_id',
        'promotion_code',
        'promotion_name',
        'promotion_type',
        'promotion_type_label',
        'promotion_mode',
        'is_stackable',
        // Thông tin giảm giá theo từng SP
        'discount_percent',
        'discount_amount',
        'discount_total',
        'discount_text',
        'total_percent',
        // Summary (dùng cho type=total hoặc tổng hợp)
        'summary_text',
        'total_gift_value',
        'total_gift_items',
        'base_total', // Tổng tiền đơn hàng trước KM (cho invoice_promotions)
    ];

    protected $casts = [
        'sale_item_id' => 'integer',
        'applied_product_id' => 'integer',
        'applied_quantity' => 'integer',
        'applied_unit_price' => 'decimal:4',
        'applied_line_total' => 'decimal:4',
        'is_stackable' => 'boolean',
        'discount_percent' => 'decimal:4',
        'discount_amount' => 'decimal:4',
        'discount_total' => 'decimal:4',
        'total_percent' => 'decimal:2',
        'total_gift_value' => 'decimal:4',
        'total_gift_items' => 'integer',
        'base_total' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    /**
     * Relationship: Promotion thuộc về ERP Order
     */
    public function erpOrder()
    {
        return $this->belongsTo(ErpOrder::class, 'erp_order_id');
    }

    /**
     * Relationship: Promotion có nhiều gifts
     */
    public function gifts()
    {
        return $this->hasMany(ErpPromotionGift::class, 'erp_order_promotion_id');
    }

    /**
     * Check xem promotion có gifts không
     */
    public function hasGifts(): bool
    {
        return $this->gifts()->exists();
    }

    /**
     * Scope: Promotion có thể stack
     */
    public function scopeStackable($query)
    {
        return $query->where('is_stackable', true);
    }

    /**
     * Scope: Lọc theo loại promotion
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('promotion_type', $type);
    }
}
