<?php

namespace Unusualdope\BannerManager\Services;

use Illuminate\Support\Facades\Cache;
use Unusualdope\BannerManager\Models\BannerGroup;
use Unusualdope\BannerManager\Models\Banner;

class BannerService
{
    /**
     * Get the default locale from config.
     */
    protected function getDefaultLocale(): string
    {
        return config('banner-manager.default_locale', config('banner-manager.supported_locales.0', 'it'));
    }

    /**
     * Get banners by group slug.
     */
    public function getBanners(string $groupSlug, string $locale = null): array
    {
        $locale = $locale ?? app()->getLocale();
        $defaultLocale = $this->getDefaultLocale();

        $cacheKey = "banner-group-{$groupSlug}-{$locale}";

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($groupSlug, $locale, $defaultLocale) {
            $group = BannerGroup::active()
                ->bySlug($groupSlug)
                ->with(['banners' => function ($query) {
                    $query->active()->withinDateRange()->ordered();
                }, 'banners.translations'])
                ->first();

            if (!$group) {
                return [];
            }

            return $group->banners->map(function ($banner) use ($locale, $defaultLocale) {
                // For non-translatable banners, always use default locale
                $effectiveLocale = $banner->is_translatable ? $locale : $defaultLocale;
                $translation = $banner->translations->where('locale', $effectiveLocale)->first();

                // Fallback to default locale if translation not found
                if (!$translation && $banner->is_translatable) {
                    $translation = $banner->translations->where('locale', $defaultLocale)->first();
                }

                return [
                    'id' => $banner->id,
                    'title' => $translation->title ?? null,
                    'description' => $translation->description ?? null,
                    'image' => $translation->image ?? null,
                    'link_url' => $translation->link_url ?? null,
                    'button_text' => $translation->button_text ?? null,
                    'alt_text' => $translation->alt_text ?? null,
                    'additional_data' => $translation->additional_data ?? null,
                    'is_translatable' => $banner->is_translatable,
                ];
            })->toArray();
        });
    }

    /**
     * Get a single banner by ID.
     */
    public function getBanner(int $bannerId, string $locale = null): ?array
    {
        $locale = $locale ?? app()->getLocale();
        $defaultLocale = $this->getDefaultLocale();

        $cacheKey = "banner-{$bannerId}-{$locale}";

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($bannerId, $locale, $defaultLocale) {
            $banner = Banner::active()
                ->withinDateRange()
                ->with('translations')
                ->find($bannerId);

            if (!$banner) {
                return null;
            }

            // For non-translatable banners, always use default locale
            $effectiveLocale = $banner->is_translatable ? $locale : $defaultLocale;
            $translation = $banner->translations->where('locale', $effectiveLocale)->first();

            // Fallback to default locale if translation not found
            if (!$translation && $banner->is_translatable) {
                $translation = $banner->translations->where('locale', $defaultLocale)->first();
            }

            return [
                'id' => $banner->id,
                'title' => $translation->title ?? null,
                'description' => $translation->description ?? null,
                'image' => $translation->image ?? null,
                'link_url' => $translation->link_url ?? null,
                'button_text' => $translation->button_text ?? null,
                'alt_text' => $translation->alt_text ?? null,
                'additional_data' => $translation->additional_data ?? null,
                'is_translatable' => $banner->is_translatable,
            ];
        });
    }

    /**
     * Get all active banner groups.
     */
    public function getBannerGroups(): array
    {
        return Cache::remember('banner-groups-all', now()->addHours(6), function () {
            return BannerGroup::active()
                ->orderBy('name')
                ->get()
                ->toArray();
        });
    }

    /**
     * Clear banner cache.
     */
    public function clearCache(?string $groupSlug = null): void
    {
        if ($groupSlug) {
            $locales = config('banner-manager.supported_locales', [app()->getLocale()]);
            foreach ($locales as $locale) {
                Cache::forget("banner-group-{$groupSlug}-{$locale}");
            }
        } else {
            // Clear all banner caches
            $groups = BannerGroup::pluck('slug')->toArray();
            $locales = config('banner-manager.supported_locales', [app()->getLocale()]);

            foreach ($groups as $group) {
                foreach ($locales as $locale) {
                    Cache::forget("banner-group-{$group}-{$locale}");
                }
            }

            // Clear individual banner caches
            $bannerIds = Banner::pluck('id')->toArray();
            foreach ($bannerIds as $bannerId) {
                foreach ($locales as $locale) {
                    Cache::forget("banner-{$bannerId}-{$locale}");
                }
            }

            Cache::forget('banner-groups-all');
        }
    }

    /**
     * Clear cache for a specific banner.
     */
    public function clearBannerCache(int $bannerId): void
    {
        $locales = config('banner-manager.supported_locales', [app()->getLocale()]);
        foreach ($locales as $locale) {
            Cache::forget("banner-{$bannerId}-{$locale}");
        }
    }

    /**
     * Render banner for Blade directive.
     * This is called by @cmsbanner('group-name', ['class' => 'my-class'])
     */
    public static function renderBanner(string $groupSlug, array $params = []): string
    {
        $service = app(self::class);
        $banners = $service->getBanners($groupSlug);

        if (empty($banners)) {
            return '';
        }

        $view = $params['view'] ?? config('banner-manager.default_view', 'banner-manager::banner');
        $class = $params['class'] ?? '';

        return view($view, [
            'banners' => $banners,
            'groupSlug' => $groupSlug,
            'class' => $class,
        ])->render();
    }
}
