<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Service extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'category',
        'description',
        'price',
        'rating',
        'image_path', 'is_active', 'provider', 'photo', 'experience', 'response_minutes', 'languages', 'areas',
    ];

    protected function casts(): array
    {
        return [
            'areas' => 'array', 'languages' => 'array',
            'price' => 'decimal:2',
            'rating' => 'decimal:1',
            'is_active' => 'boolean',
        ];
    }

    public function providers(): BelongsToMany
    {
        return $this->belongsToMany(ProviderApplication::class)->withTimestamps();
    }

    public function approvedProviders(): BelongsToMany
    {
        return $this->providers()->where('status', ProviderApplication::STATUS_APPROVED);
    }

    public function covers(?string $district): bool
    {
        return ! $district || ! $this->areas || in_array('All Istanbul', $this->areas, true) || in_array($district, $this->areas, true);
    }

    public function providerName(): string
    {
        return $this->provider ?: 'Homely team';
    }

    /** The sample photos from the prototype are bundled for offline demos. */
    public static function imageUrl(string $url): string
    {
        if (preg_match('~^https://images\.unsplash\.com/(photo-[a-z0-9-]+)\?~', $url, $match)) {
            $path = 'images/'.$match[1].'.jpg';
            if (is_file(public_path($path))) {
                return asset($path);
            }
        }

        return $url;
    }

    public function cover(): string
    {
        if ($this->image_path) {
            return asset('storage/'.$this->image_path);
        }

        $categories = config('homely.categories');

        return self::imageUrl($this->photo ?: ($categories[$this->category]['photo'] ?? $categories['Plumbing']['photo']));
    }

    /** Only services visible to customers. */
    public function scopeActive(Builder $query): Builder
    {
        return $query->where('is_active', true);
    }

    /** Match the term against name or description. */
    public function scopeSearch(Builder $query, ?string $term): Builder
    {
        $term = trim((string) $term);

        if ($term === '') {
            return $query;
        }

        return $query->where(function (Builder $q) use ($term) {
            $q->where('name', 'like', "%{$term}%")
                ->orWhere('description', 'like', "%{$term}%");
        });
    }

    /** Filter by exact category (ignored when empty). */
    public function scopeCategory(Builder $query, ?string $category): Builder
    {
        return filled($category) ? $query->where('category', $category) : $query;
    }
}
