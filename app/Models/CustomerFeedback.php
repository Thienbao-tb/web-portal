<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CustomerFeedback extends Model
{
    use HasFactory;
    protected $table = 'customer_feedbacks';
    protected $fillable = [
        'customer_id',
        'subject',
        'content',
        'is_anonymous',
        'status',
        'app_version',
        'device_info',
    ];

    protected $casts = [
        'is_anonymous' => 'boolean',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Quan hệ với Customer  // bị sai
     */
    public function customer()
    {
        return $this->belongsTo(Customer::class);
    }

    /**
     * Scope lọc theo trạng thái
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope lọc góp ý không ẩn danh
     */
    public function scopeNotAnonymous($query)
    {
        return $query->where('is_anonymous', false);
    }
}
