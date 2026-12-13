<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Facades\Hash;
use Filament\Models\Contracts\FilamentUser;
use Filament\Panel;

class User extends Authenticatable implements FilamentUser
{
    use HasApiTokens, HasFactory, Notifiable, HasRoles, SoftDeletes;

    // ===================================================================================================================
    // ============================================== Standard Section ===================================================
    // ===================================================================================================================
    protected $table = 'users';
    
    protected $fillable = [
        'name',
        'email',
        'phone',
        'country_phone_id',
        'status',
        'password',
        'employee_type_id',
        'image',
        'department_id',
        'gender',
        'marital_status',
        'date_of_birth',
        'country_id',
        'city_id',
        'nationality',
        'date_of_hiring',
        'date_termination',
        'address',
        'salary',
        'work_email',
        'work_phone',
        'work_country_phone_id'
    ];
    
    protected $hidden = [
        'password',
        'remember_token',
    ];
    
    protected $casts = [
        'email_verified_at' => 'datetime',
        'date_of_birth'     => 'date',
        'date_of_hiring'    => 'date',
        'date_termination'  => 'date',
        'salary'            => 'decimal:2',
        'status'            => 'integer',
        'gender'            => 'integer',
        'marital_status'    => 'integer',
    ];

    public function canAccessPanel(Panel $panel): bool
    {
        return (int) $this->status === 1
            && ($this->hasRole('super_admin') || $this->can('access-dashboard'));
    }

    // لو عندك Guards متعددة (اختياري):
    // protected $guard_name = 'web';

    // ===================================================================================================================
    // ============================================== Mutators Section ===================================================
    // ===================================================================================================================
    
    /**
     * تجزئة كلمة المرور تلقائياً عند الحفظ
     * يمنع تخزين كلمات المرور بدون تشفير
     */
    public function setPasswordAttribute($value): void
    {
        if ($value && is_string($value) && Hash::info($value)['algo'] === null) {
            $this->attributes['password'] = Hash::make($value);
        } else {
            $this->attributes['password'] = $value;
        }
    }

    // ===================================================================================================================
    // ============================================= Accessors Section ===================================================
    // ===================================================================================================================
    
    /**
     * احصل على تسمية الحالة (Status Label)
     * يحافظ على القيمة الأصلية في DB ويوفر label منفصل
     */
    public function getStatusLabelAttribute(): ?string
    {
        return match ((int) $this->attributes['status'] ?? 0) {
            1 => 'Active',
            2 => 'Inactive',
            default => null,
        };
    }

    /**
     * احصل على تسمية الجنس (Gender Label)
     */
    public function getGenderLabelAttribute(): ?string
    {
        return match ((int) $this->attributes['gender'] ?? 0) {
            1 => 'Male',
            2 => 'Female',
            default => null,
        };
    }

    /**
     * احصل على تسمية الحالة الاجتماعية (Marital Status Label)
     */
    public function getMaritalStatusLabelAttribute(): ?string
    {
        return match ((int) $this->attributes['marital_status'] ?? 0) {
            1 => 'Single',
            2 => 'Married',
            3 => 'Divorced',
            4 => 'Widow/Widower',
            default => null,
        };
    }

    // ===================================================================================================================
    // =============================================== Scopes Section ====================================================
    // ===================================================================================================================

    // status
    public function scopeStatus($query, $value)
    {
        return $query->where('status', $value); // 1 => Active || 2 => Inactive
    }
}
