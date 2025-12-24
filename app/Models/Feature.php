<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Feature extends Model
{
    /** @use HasFactory<\Database\Factories\FeatureFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'icon',
        'color',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope for active features.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Feature>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Feature>
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for sorted features.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Feature>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Feature>
     */
    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order');
    }
}
