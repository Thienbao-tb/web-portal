<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ErpOrder extends Model
{
    use HasFactory;

    protected $table = 'erp_orders';

    /**
     * ERP Order không auto increment, ID từ ERP
     */
    public $incrementing = false;

    protected $fillable = [
        'id',
        'customer_order_id',
        'date',
        'reference_no',
        'customer_id',
        'customer_name',
        'customer_address',
        'customer_phone',
        'customer_email',
        'biller_id',
        'biller_name',
        'warehouse_id',
        'warehouse_name',
        'warehouse_code',
        'note',
        'staff_note',
        'total',
        'product_discount',
        'order_discount',
        'total_discount',
        'product_tax',
        'order_tax',
        'total_tax',
        'shipping',
        'grand_total',
        'paid',
        'sale_status',
        'delivery_status',
        'delivery_status_text',
        'payment_status',
        'total_items',
        'phieu_xuat_api_id',
        'phieu_xuat_api_code',
        'vat_no',
        'invoice_status',
        'created_by',
        'updated_by',
        'synced_at',
        'sales_name',
        'sales_phone',
        'dieu_phoi_name',
        'app_code',
    ];

    protected $casts = [
        'date' => 'datetime',
        'synced_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
        'total' => 'decimal:4',
        'product_discount' => 'decimal:4',
        'order_discount' => 'decimal:4',
        'total_discount' => 'decimal:4',
        'product_tax' => 'decimal:4',
        'order_tax' => 'decimal:4',
        'total_tax' => 'decimal:4',
        'shipping' => 'decimal:4',
        'grand_total' => 'decimal:4',
        'paid' => 'decimal:4',
    ];

    /**
     * Relationship: ERP Order có nhiều items
     */
    public function items()
    {
        return $this->hasMany(ErpOrderItem::class, 'erp_order_id');
    }

    /**
     * Relationship: ERP Order có nhiều promotions
     */
    public function promotions()
    {
        return $this->hasMany(ErpOrderPromotion::class, 'erp_order_id');
    }

    /**
     * Relationship: Liên kết với Customer Order gốc
     */
    public function customerOrder()
    {
        return $this->belongsTo(CustomerOrder::class, 'customer_order_id');
    }

    /**
     * Relationship: Thuộc về Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relationship: Thuộc về Warehouse
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    /**
     * Scope: Lấy đơn của customer
     */
    public function scopeOfCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Scope: Lọc theo sale status
     */
    public function scopeWithSaleStatus($query, $status)
    {
        return $query->where('sale_status', $status);
    }

    /**
     * Scope: Lọc theo delivery status
     */
    public function scopeWithDeliveryStatus($query, $status)
    {
        return $query->where('delivery_status', $status);
    }

    /**
     * Scope: Lọc theo payment status
     */
    public function scopeWithPaymentStatus($query, $status)
    {
        return $query->where('payment_status', $status);
    }

    /**
     * Scope: Đơn trong khoảng thời gian
     */
    public function scopeDateBetween($query, $from, $to)
    {
        return $query->whereBetween('date', [$from, $to]);
    }

    /**
     * Lấy số tiền còn nợ
     */
    public function getBalanceDueAttribute()
    {
        return $this->grand_total - $this->paid;
    }

    /**
     * Check đơn đã thanh toán đủ chưa
     */
    public function isPaidFull(): bool
    {
        return $this->paid >= $this->grand_total;
    }
}
