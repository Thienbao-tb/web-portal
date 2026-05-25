<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerOrder extends Model
{
    use HasFactory;

    protected $table = 'customer_orders';

    /**
     * Sync status constants
     */
    const STATUS_PENDING = 'pending';
    const STATUS_PROCESSING = 'processing';
    const STATUS_COMPLETED = 'completed';
    const STATUS_RETRY = 'retry';
    const STATUS_FAILED = 'failed';

    protected $fillable = [
        'warehouse_id',
        'customer_id',
        'sales_user_id',
        'note',
        'sync_status',
        'sync_attempts',
        'max_sync_attempts',
        'erp_order_id',
        'erp_reference_no',
        'erp_response',
        'erp_error',
        'scheduled_sync_at',
        'last_sync_attempt_at',
        'synced_at',
    ];

    protected $casts = [
        'erp_response' => 'array',
        'scheduled_sync_at' => 'datetime',
        'last_sync_attempt_at' => 'datetime',
        'synced_at' => 'datetime',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Relationship: Order có nhiều items
     */
    public function items()
    {
        return $this->hasMany(CustomerOrderItem::class, 'customer_order_id');
    }



    /**
     * Relationship: Order thuộc về Customer
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class, 'customer_id');
    }

    /**
     * Relationship: Order thuộc về Warehouse
     */
    public function warehouse()
    {
        return $this->belongsTo(Warehouse::class, 'warehouse_id');
    }

    /**
     * Relationship: Order thuộc về Sales User
     */
    public function salesUser()
    {
        return $this->belongsTo(User::class, 'sales_user_id');
    }

    /**
     * Relationship: Liên kết với ERP Order (sau khi sync thành công)
     */
    public function erpOrder()
    {
        return $this->hasOne(ErpOrder::class, 'customer_order_id');
    }

    /**
     * Relationship: Logs đồng bộ
     */
    public function syncLogs()
    {
        return $this->hasMany(SyncLogErp::class, 'customer_order_id');
    }

    /**
     * Scope: Lấy các đơn cần đồng bộ
     */
    public function scopePendingSync($query)
    {
        return $query->whereIn('sync_status', [self::STATUS_PENDING, self::STATUS_RETRY])
            ->where('scheduled_sync_at', '<=', now())
            ->whereColumn('sync_attempts', '<', 'max_sync_attempts');
    }

    /**
     * Scope: Lấy các đơn đã đồng bộ thành công
     */
    public function scopeSynced($query)
    {
        return $query->where('sync_status', self::STATUS_COMPLETED);
    }

    /**
     * Scope: Lấy các đơn bị lỗi
     */
    public function scopeFailed($query)
    {
        return $query->where('sync_status', self::STATUS_FAILED);
    }

    /**
     * Scope: Lấy đơn của một customer
     */
    public function scopeOfCustomer($query, $customerId)
    {
        return $query->where('customer_id', $customerId);
    }

    /**
     * Check xem đơn có thể retry không
     */
    public function canRetry(): bool
    {
        return $this->sync_attempts < $this->max_sync_attempts
            && in_array($this->sync_status, [self::STATUS_RETRY, self::STATUS_FAILED]);
    }

    /**
     * Check xem đơn đã sync thành công chưa
     */
    public function isSynced(): bool
    {
        return $this->sync_status === self::STATUS_COMPLETED && !empty($this->erp_order_id);
    }

    /**
     * Tính tổng tiền đơn hàng
     */
    public function getTotalAmountAttribute()
    {
        return $this->items->sum(function ($item) {
            return $item->quantity * $item->unit_price;
        });
    }
}
