<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceBenefit find($id, $columns = null)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceBenefit findOrFail($id, $columns = null)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceBenefit where(...$conditions)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceBenefit whereIn($column, $values)
 * @method static \Illuminate\Database\Eloquent\Builder|InsuranceBenefit create($attributes)
 */
class InsuranceBenefit extends Model
{
    use HasFactory;

    // ===================================================================================================================
    // ============================================== Standard Section ===================================================
    // ===================================================================================================================
    protected $table = 'insurance_benefits';
    protected $fillable = [
        'insurance_id',
        'benefit_title',
    ];

    // ===================================================================================================================
    // =========================================== Relationship Section ==================================================
    // ===================================================================================================================

    public function insurance()
    {
        return $this->belongsTo(Insurance::class, 'insurance_id');
    }

    // ===================================================================================================================
    // ============================================= Accessors Section ===================================================
    // ===================================================================================================================



    // ===================================================================================================================
    // =============================================== Scopes Section ====================================================
    // ===================================================================================================================


}
