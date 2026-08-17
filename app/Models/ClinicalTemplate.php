<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;

class ClinicalTemplate extends Model
{
    public const TYPE_TREATMENT = 'treatment';
    public const TYPE_HOME_EXERCISE = 'home_exercise';

    protected $fillable = [
        'type',
        'title',
        'body_part',
        'description',
        'is_active',
        'sort_order',
    ];

    protected $casts = [
        'is_active' => 'boolean',
        'sort_order' => 'integer',
    ];

    public static function types(): array
    {
        return [
            self::TYPE_TREATMENT => 'Treatment',
            self::TYPE_HOME_EXERCISE => 'Home Exercise',
        ];
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    public function scopeForType(Builder $query, string $type): Builder
    {
        return $query->where('type', $type);
    }

    public function scopeForBodyPart(Builder $query, ?string $bodyPart): Builder
    {
        $bodyPart = trim((string) $bodyPart);

        if ($bodyPart === '') {
            return $query;
        }

        return $query->where(function (Builder $subQuery) use ($bodyPart) {
            $subQuery->whereNull('body_part')
                ->orWhere('body_part', '')
                ->orWhere('body_part', 'like', '%' . $bodyPart . '%');
        });
    }

    public function scopeOrdered(Builder $query): Builder
    {
        return $query->orderBy('sort_order')->orderBy('title');
    }

    public function getTypeLabelAttribute(): string
    {
        return self::types()[$this->type] ?? $this->type;
    }
}
