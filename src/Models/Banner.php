<?php

namespace Unusualdope\BannerManager\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Banner extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     */
    protected $table = 'banners';

    /**
     * The attributes that are mass assignable.
     */
    protected $fillable = [
        'banner_group_id',
        'sort_order',
        'is_active',
        'is_translatable',
        'start_date',
        'end_date',
    ];

    /**
     * The attributes that should be cast.
     */
    protected $casts = [
        'is_active' => 'boolean',
        'is_translatable' => 'boolean',
        'start_date' => 'datetime',
        'end_date' => 'datetime',
    ];

    /**
     * Get the banner group that owns the banner.
     */
    public function bannerGroup(): BelongsTo
    {
        return $this->belongsTo(BannerGroup::class, 'banner_group_id');
    }

    /**
     * Get the translations for the banner.
     */
    public function translations(): HasMany
    {
        return $this->hasMany(BannerTranslation::class, 'banner_id');
    }

    /**
     * Get the translation for a specific locale.
     * If banner is not translatable, always return the default locale translation.
     */
    public function translation(string $locale = null)
    {
        // If not translatable, always use the default locale
        if (!$this->is_translatable) {
            $defaultLocale = config('banner-manager.default_locale', config('banner-manager.supported_locales.0', 'it'));
            return $this->translations()->where('locale', $defaultLocale)->first();
        }

        $locale = $locale ?? app()->getLocale();
        $translation = $this->translations()->where('locale', $locale)->first();

        // Fallback to default locale if translation doesn't exist
        if (!$translation) {
            $defaultLocale = config('banner-manager.default_locale', config('banner-manager.supported_locales.0', 'it'));
            $translation = $this->translations()->where('locale', $defaultLocale)->first();
        }

        return $translation;
    }

    /**
     * Scope to only include active banners.
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Scope to filter banners within date range.
     */
    public function scopeWithinDateRange($query)
    {
        $now = now();
        return $query->where(function ($q) use ($now) {
            $q->whereNull('start_date')
                ->orWhere('start_date', '<=', $now);
        })->where(function ($q) use ($now) {
            $q->whereNull('end_date')
                ->orWhere('end_date', '>=', $now);
        });
    }

    /**
     * Scope to filter by banner group.
     */
    public function scopeInGroup($query, string $groupSlug)
    {
        return $query->whereHas('bannerGroup', function ($q) use ($groupSlug) {
            $q->where('slug', $groupSlug)->active();
        });
    }

    /**
     * Scope to order by sort order.
     */
    public function scopeOrdered($query)
    {
        return $query->orderBy('sort_order');
    }

    /**
     * Get the translated title attribute.
     */
    public function getTitleAttribute(?string $locale = null): ?string
    {
        return $this->translation($locale)?->title;
    }

    /**
     * Get the translated description attribute.
     */
    public function getDescriptionAttribute(?string $locale = null): ?string
    {
        return $this->translation($locale)?->description;
    }

    /**
     * Get the translated image attribute.
     */
    public function getImageAttribute(?string $locale = null): ?string
    {
        return $this->translation($locale)?->image;
    }

    /**
     * Get the translated link URL attribute.
     */
    public function getLinkUrlAttribute(?string $locale = null): ?string
    {
        return $this->translation($locale)?->link_url;
    }

    /**
     * Get the translated button text attribute.
     */
    public function getButtonTextAttribute(?string $locale = null): ?string
    {
        return $this->translation($locale)?->button_text;
    }

    /**
     * Get the translated alt text attribute.
     */
    public function getAltTextAttribute(?string $locale = null): ?string
    {
        return $this->translation($locale)?->alt_text;
    }
}
