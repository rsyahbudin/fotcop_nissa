<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    /** @use HasFactory<\Database\Factories\TestimonialFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'content',
        'photo',
        'rating',
        'sort_order',
        'is_active',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    /**
     * Scope for active testimonials.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Testimonial>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Testimonial>
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for sorted testimonials.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Testimonial>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Testimonial>
     */
    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order');
    }
}
