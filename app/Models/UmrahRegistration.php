<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class UmrahRegistration extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_code',
        'full_name',
        'phone',
        'national_id',
        'governorate',
        'city',
        'age',
        'gender',
        'has_valid_passport',
        'notes',
        'device_token',
        'device_fingerprint',
        'ip_address',
        'user_agent',
        'status',
        'is_winner',
        'won_at',
    ];

    protected $casts = [
        'has_valid_passport' => 'boolean',
        'is_winner' => 'boolean',
        'won_at' => 'datetime',
        'age' => 'integer',
    ];

    public static function generateUniqueCode(): string
    {
        do {
            $code = 'UMR-' . strtoupper(Str::random(6));
        } while (self::where('registration_code', $code)->exists());

        return $code;
    }

    public static function governorates(): array
    {
        return [
            'القاهرة',
            'الجيزة',
            'الإسكندرية',
            'كفر الشيخ',
            'الدقهلية',
            'الغربية',
            'الشرقية',
            'المنوفية',
            'القليوبية',
            'البحيرة',
            'دمياط',
            'بورسعيد',
            'الإسماعيلية',
            'السويس',
            'الفيوم',
            'بني سويف',
            'المنيا',
            'أسيوط',
            'سوهاج',
            'قنا',
            'الأقصر',
            'أسوان',
            'البحر الأحمر',
            'الوادي الجديد',
            'مطروح',
            'شمال سيناء',
            'جنوب سيناء',
        ];
    }

    public static function statusLabels(): array
    {
        return [
            'qualified' => 'مؤهل للقرعة',
            'pending'   => 'قيد المراجعة',
            'winner'    => 'فائز بالعمرة',
            'excluded'  => 'مستبعد',
        ];
    }

    public function getStatusLabelAttribute(): string
    {
        return self::statusLabels()[$this->status] ?? $this->status;
    }
}
