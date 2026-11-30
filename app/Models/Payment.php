<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Spatie\Activitylog\Traits\LogsActivity;
use Spatie\Activitylog\LogOptions;

/**
 * @method static \Illuminate\Database\Eloquent\Builder|Payment find($id, $columns = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment findOrFail($id, $columns = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment where(...$conditions)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment whereIn($column, $values)
 * @method static \Illuminate\Database\Eloquent\Builder|Payment create($attributes)
 */
class Payment extends Model
{
    use HasFactory, LogsActivity;

    protected $fillable = [
        'insurance_request_id',
        'user_id',
        'insurance_id',
        'payment_method',
        'card_number_last4',
        'card_holder_name',
        'card_type',
        'policy_reference_number',
        'insurance_type',
        'insurance_company',
        'policy_start_date',
        'policy_end_date',
        'base_price',
        'tax_amount',
        'discount_30',
        'discount_10',
        'total_amount',
        'status',
        'notes',
    ];

    protected $casts = [
        'policy_start_date' => 'date',
        'policy_end_date' => 'date',
        'base_price' => 'decimal:2',
        'tax_amount' => 'decimal:2',
        'discount_30' => 'decimal:2',
        'discount_10' => 'decimal:2',
        'total_amount' => 'decimal:2',
    ];
    
    /**
     * Activity Log Configuration
     */
    public function getActivitylogOptions(): LogOptions
    {
        return LogOptions::defaults()
            ->logOnly([
                'card_holder_name',
                'payment_method',
                'policy_reference_number',
                'insurance_type',
                'total_amount',
                'status',
            ])
            ->logOnlyDirty() // Log only changed attributes
            ->dontSubmitEmptyLogs() // Don't log if nothing changed
            ->setDescriptionForEvent(fn(string $eventName) => match($eventName) {
                'created' => 'تم إنشاء دفعة جديدة',
                'updated' => 'تم تحديث الدفعة',
                'deleted' => 'تم حذف الدفعة',
                default => "Payment {$eventName}",
            });
    }

    /**
     * Get the user that owns the payment.
     */
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Get the insurance associated with the payment.
     */
    public function insurance()
    {
        return $this->belongsTo(Insurance::class);
    }

    public function insuranceRequest()
    {
        return $this->belongsTo(InsuranceRequest::class, 'insurance_request_id');
    }
}
