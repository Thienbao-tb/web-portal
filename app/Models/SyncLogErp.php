<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SyncLogErp extends Model
{
    use HasFactory;

    protected $table = 'sync_logs_erp';

    /**
     * Chỉ có created_at, không có updated_at
     */
    const UPDATED_AT = null;

    /**
     * Sync type constants
     */
    const TYPE_PUSH_TO_ERP = 'push_to_erp';
    const TYPE_PULL_FROM_ERP = 'pull_from_erp';

    /**
     * Status constants
     */
    const STATUS_SUCCESS = 'success';
    const STATUS_FAILED = 'failed';
    const STATUS_PENDING = 'pending';

    protected $fillable = [
        'customer_order_id',
        'sync_type',
        'status',
        'request_data',
        'response_data',
        'error_message',
        'execution_time',
    ];

    protected $casts = [
        'request_data' => 'array',
        'response_data' => 'array',
        'execution_time' => 'float',
        'created_at' => 'datetime',
    ];

    /**
     * Relationship: Log thuộc về Customer Order
     */
    public function customerOrder()
    {
        return $this->belongsTo(CustomerOrder::class, 'customer_order_id');
    }

    /**
     * Scope: Lọc theo sync type
     */
    public function scopeOfType($query, $type)
    {
        return $query->where('sync_type', $type);
    }

    /**
     * Scope: Lọc log thành công
     */
    public function scopeSuccessful($query)
    {
        return $query->where('status', self::STATUS_SUCCESS);
    }

    /**
     * Scope: Lọc log thất bại
     */
    public function scopeFailed($query)
    {
        return $query->where('status', self::STATUS_FAILED);
    }

    /**
     * Scope: Lọc log push lên ERP
     */
    public function scopePushToErp($query)
    {
        return $query->where('sync_type', self::TYPE_PUSH_TO_ERP);
    }

    /**
     * Scope: Lọc log pull từ ERP
     */
    public function scopePullFromErp($query)
    {
        return $query->where('sync_type', self::TYPE_PULL_FROM_ERP);
    }

    /**
     * Scope: Log trong khoảng thời gian
     */
    public function scopeCreatedBetween($query, $from, $to)
    {
        return $query->whereBetween('created_at', [$from, $to]);
    }

    /**
     * Check log có thành công không
     */
    public function isSuccessful(): bool
    {
        return $this->status === self::STATUS_SUCCESS;
    }

    /**
     * Tạo log mới
     */
    public static function createLog(
        int $customerOrderId,
        string $syncType,
        string $status,
        array $requestData = [],
        array $responseData = [],
        ?string $errorMessage = null,
        ?float $executionTime = null
    ): self {
        return self::create([
            'customer_order_id' => $customerOrderId,
            'sync_type' => $syncType,
            'status' => $status,
            'request_data' => $requestData,
            'response_data' => $responseData,
            'error_message' => $errorMessage,
            'execution_time' => $executionTime,
        ]);
    }
}
