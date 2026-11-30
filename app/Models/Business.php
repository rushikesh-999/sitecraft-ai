<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Business extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'name',
        'city',
        'category',
        'description',
        'phone',
        'email',
        'address',
        'instagram_url',
        'facebook_url',
        'linkedin_url',
        'website_url',
        'google_business_url',
        'owner_notes',
        'research_status',
        'research_summary',
    ];

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'research_summary' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function files(): HasMany
    {
        return $this->hasMany(BusinessFile::class)->latest();
    }

    public function websites(): HasMany
    {
        return $this->hasMany(Website::class)->latest();
    }

    public function latestWebsite(): HasOne
    {
        return $this->hasOne(Website::class)->latestOfMany();
    }
}