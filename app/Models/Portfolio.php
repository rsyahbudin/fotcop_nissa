<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Portfolio extends Model
{
    /** @use HasFactory<\Database\Factories\PortfolioFactory> */
    use HasFactory;

    protected $fillable = [
        'title',
        'subtitle',
        'description',
        'image',
        'category_id',
        'is_featured',
        'sort_order',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'is_featured' => 'boolean',
        ];
    }

    /**
     * @return BelongsTo<Category, $this>
     */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /**
     * Scope for featured portfolios.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Portfolio>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Portfolio>
     */
    public function scopeFeatured($query)
    {
        return $query->where('is_featured', true);
    }

    /**
     * Scope for sorted portfolios.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<Portfolio>  $query
     * @return \Illuminate\Database\Eloquent\Builder<Portfolio>
     */
    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order');
    }
}
