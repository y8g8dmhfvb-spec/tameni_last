<?php

namespace App\Models;

use App\Services\InsuranceLogoResolver;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Builder;

use Illuminate\Database\Eloquent\SoftDeletes;

/**
 * @method static \Illuminate\Database\Eloquent\Builder|Insurance find($id, $columns = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Insurance findOrFail($id, $columns = null)
 * @method static \Illuminate\Database\Eloquent\Builder|Insurance where(...$conditions)
 * @method static \Illuminate\Database\Eloquent\Builder|Insurance whereIn($column, $values)
 * @method static \Illuminate\Database\Eloquent\Builder|Insurance create($attributes)
 */
class Insurance extends Model
{
    use HasFactory , SoftDeletes;

    // ===================================================================================================================
    // ============================================== Standard Section ===================================================
    // ===================================================================================================================
    protected $table = 'insurances';
    protected $fillable = [
        'insurance_type',
        'image',
        'price',
        'status',
    ];

    // ===================================================================================================================
    // =========================================== Relationship Section ==================================================
    // ===================================================================================================================

    public function insuranceBenefits()
    {
        return $this->hasMany(InsuranceBenefit::class, 'insurance_id');
    }

    public function insuranceRequests()
    {
        return $this->hasMany(InsuranceRequest::class, 'insurance_id');
    }

    // ===================================================================================================================
    // ============================================= Accessors Section ===================================================
    // ===================================================================================================================


    // status_label - للعرض فقط
    public function getStatusLabelAttribute()
    {
        if ($this->attributes['status'] == 1) {
            return 'Active';
        } elseif ($this->attributes['status'] == 2) {
            return 'Inactive';
        }
        return 'Unknown';
    }

    // insurance_type_label - للعرض فقط
    public function getInsuranceTypeLabelAttribute()
    {
        if ($this->attributes['insurance_type'] == 1) {
            return 'ضد الغير';
        } elseif ($this->attributes['insurance_type'] == 2) {
            return 'شامل';
        }
        return 'Unknown';
    }

    public function getLogoUrlAttribute(): string
    {
        return app(InsuranceLogoResolver::class)->url($this->image);
    }

    // ===================================================================================================================
    // =============================================== Scopes Section ====================================================
    // ===================================================================================================================

    // status
    public function scopeStatus(Builder $query, int|string $value): Builder
    {
        return $query->where('status', $value); // 1 => Active || 2 => Inactive
    }

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('status', 1)
            ->whereNotNull('price')
            ->where('price', '>', 0);
    }
}
