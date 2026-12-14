<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TopAchieverEmployee extends Model
{
    protected $fillable = [
        'name',
        'department',
        'job_title',
        'branch',
        'photo_path',
        'manual_rank',
        'votes_count',
        'is_active',
    ];

    protected $casts = [
        'manual_rank' => 'integer',
        'votes_count' => 'integer',
        'is_active' => 'boolean',
    ];

    public function votes(): HasMany
    {
        return $this->hasMany(TopAchieverVote::class, 'employee_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeOrderedForRanking(Builder $query): Builder
    {
        return $query
            ->orderByRaw('CASE WHEN manual_rank IS NOT NULL THEN 0 ELSE 1 END')
            ->orderBy('manual_rank')
            ->orderByDesc('votes_count')
            ->orderBy('id');
    }

    public function getPhotoUrlAttribute(): ?string
    {
        if (!$this->photo_path) {
            return null;
        }

        return asset($this->photo_path);
    }

    public function getInitialsAttribute(): string
    {
        $parts = preg_split('/\s+/', trim($this->name)) ?: [];
        $first = isset($parts[0]) ? mb_substr($parts[0], 0, 1) : '';
        $second = isset($parts[1]) ? mb_substr($parts[1], 0, 1) : '';

        return mb_strtoupper($first . $second);
    }

    /**
     * Canonical departments with Arabic/English labels and icons.
     */
    public static function departmentsMeta(): array
    {
        return [
            'Sales' => [
                'ar' => 'المبيعات',
                'en' => 'Sales',
                'icon' => 'fa-solid fa-handshake',
            ],
            'Marketing' => [
                'ar' => 'التسويق',
                'en' => 'Marketing',
                'icon' => 'fa-solid fa-bullhorn',
            ],
            'Accounting & Finance' => [
                'ar' => 'الحسابات والمالية',
                'en' => 'Accounting & Finance',
                'icon' => 'fa-solid fa-calculator',
            ],
            'Operations' => [
                'ar' => 'التشغيل والعمليات',
                'en' => 'Operations',
                'icon' => 'fa-solid fa-gears',
            ],
            'Customer Relations & Reception' => [
                'ar' => 'علاقات العملاء والاستقبال',
                'en' => 'Customer Relations & Reception',
                'icon' => 'fa-solid fa-headset',
            ],
            'Legal Affairs' => [
                'ar' => 'الشؤون القانونية',
                'en' => 'Legal Affairs',
                'icon' => 'fa-solid fa-scale-balanced',
            ],
            'Human Resources' => [
                'ar' => 'الموارد البشرية',
                'en' => 'Human Resources',
                'icon' => 'fa-solid fa-users-gear',
            ],
            'Management' => [
                'ar' => 'الإدارة',
                'en' => 'Management',
                'icon' => 'fa-solid fa-briefcase',
            ],
            'Engineering & Tech' => [
                'ar' => 'الهندسة والتكنولوجيا',
                'en' => 'Engineering & Tech',
                'icon' => 'fa-solid fa-laptop-code',
            ],
            'Support Services' => [
                'ar' => 'الخدمات المساندة',
                'en' => 'Support Services',
                'icon' => 'fa-solid fa-hands-helping',
            ],
        ];
    }
}
