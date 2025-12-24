<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class TeamMember extends Model
{
    /** @use HasFactory<\Database\Factories\TeamMemberFactory> */
    use HasFactory;

    protected $fillable = [
        'name',
        'position',
        'bio',
        'photo',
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
     * Scope for active team members.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<TeamMember>  $query
     * @return \Illuminate\Database\Eloquent\Builder<TeamMember>
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope for sorted team members.
     *
     * @param  \Illuminate\Database\Eloquent\Builder<TeamMember>  $query
     * @return \Illuminate\Database\Eloquent\Builder<TeamMember>
     */
    public function scopeSorted($query)
    {
        return $query->orderBy('sort_order');
    }
}
