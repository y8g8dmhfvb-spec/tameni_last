<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

/**
 * @method static \Illuminate\Database\Eloquent\Builder|SupportTicket where(...$conditions)
 * @method static SupportTicket|null first($columns = null)
 * @method static SupportTicket create($attributes)
 * @method static SupportTicket firstOrCreate($attributes, ...$values)
 */
class SupportTicket extends Model
{

    use HasFactory;

    // ===================================================================================================================
    // ============================================== Standard Section ===================================================
    // ===================================================================================================================

    /**
     * The attributes that are mass assignable.
     *
     * @var array
     */
    protected $fillable = [
        'error_location',
        'error_description',
        'function_name',
        'error_line',
    ];
}
