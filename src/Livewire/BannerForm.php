<?php

namespace Unusualdope\BannerManager\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Livewire\WithFileUploads;
use Unusualdope\BannerManager\Models\Banner;
use Unusualdope\BannerManager\Models\BannerGroup;
use Unusualdope\BannerManager\Models\BannerTranslation;
use Unusualdope\BannerManager\Services\BannerService;

#[Layout('components.layouts.app')]
class BannerForm extends Component
{
    use WithFileUploads;

    public BannerGroup $bannerGroup;

    public ?Banner $banner = null;

    public int $sort_order = 0;

    public bool $is_active = true;

    public bool $is_translatable = true;

    public ?string $start_date = null;

    public ?string $end_date = null;

    public array $translations = [];

    public array $images = [];

    public string $activeLocale = 'it';

    protected function rules(): array
    {
        $locales = config('banner-manager.supported_locales', ['it', 'en']);
        $defaultLocale = config('banner-manager.default_locale', 'it');

        $rules = [
            'sort_order' => 'integer',
            'is_active' => 'boolean',
            'is_translatable' => 'boolean',
            'start_date' => 'nullable|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
        ];

        if ($this->is_translatable) {
            foreach ($locales as $locale) {
                $rules["translations.{$locale}.title"] = 'nullable|string|max:255';
                $rules["translations.{$locale}.description"] = 'nullable|string';
                $rules["translations.{$locale}.image"] = 'nullable|string';
                $rules["translations.{$locale}.link_url"] = 'nullable|string|max:500';
                $rules["translations.{$locale}.button_text"] = 'nullable|string|max:100';
                $rules["translations.{$locale}.alt_text"] = 'nullable|string|max:255';
                $rules["images.{$locale}"] = 'nullable|image|max:2048';
            }
        } else {
            $rules["translations.{$defaultLocale}.title"] = 'nullable|string|max:255';
            $rules["translations.{$defaultLocale}.description"] = 'nullable|string';
            $rules["translations.{$defaultLocale}.image"] = 'nullable|string';
            $rules["translations.{$defaultLocale}.link_url"] = 'nullable|string|max:500';
            $rules["translations.{$defaultLocale}.button_text"] = 'nullable|string|max:100';
            $rules["translations.{$defaultLocale}.alt_text"] = 'nullable|string|max:255';
            $rules["images.{$defaultLocale}"] = 'nullable|image|max:2048';
        }

        return $rules;
    }

    public function mount(BannerGroup $bannerGroup, ?Banner $banner = null): void
    {
        $this->bannerGroup = $bannerGroup;
        $locales = config('banner-manager.supported_locales', ['it', 'en']);

        if ($banner && $banner->exists) {
            $this->banner = $banner;
            $this->sort_order = $banner->sort_order;
            $this->is_active = $banner->is_active;
            $this->is_translatable = $banner->is_translatable ?? true;
            $this->start_date = $banner->start_date?->format('Y-m-d\TH:i');
            $this->end_date = $banner->end_date?->format('Y-m-d\TH:i');

            foreach ($banner->translations as $translation) {
                $this->translations[$translation->locale] = [
                    'title' => $translation->title ?? '',
                    'description' => $translation->description ?? '',
                    'image' => $translation->image ?? '',
                    'link_url' => $translation->link_url ?? '',
                    'button_text' => $translation->button_text ?? '',
                    'alt_text' => $translation->alt_text ?? '',
                ];
            }

            // Ensure all locales have entries
            foreach ($locales as $locale) {
                if (!isset($this->translations[$locale])) {
                    $this->translations[$locale] = [
                        'title' => '',
                        'description' => '',
                        'image' => '',
                        'link_url' => '',
                        'button_text' => '',
                        'alt_text' => '',
                    ];
                }
            }
        } else {
            // Initialize empty translations
            foreach ($locales as $locale) {
                $this->translations[$locale] = [
                    'title' => '',
                    'description' => '',
                    'image' => '',
                    'link_url' => '',
                    'button_text' => '',
                    'alt_text' => '',
                ];
            }
        }
    }

    public function uploadImage(string $locale): void
    {
        $this->validate(["images.{$locale}" => 'nullable|image|max:2048']);

        if (isset($this->images[$locale])) {
            $path = $this->images[$locale]->store('banners', 'public');
            $this->translations[$locale]['image'] = $path;
            unset($this->images[$locale]);
        }
    }

    public function removeImage(string $locale): void
    {
        $this->translations[$locale]['image'] = '';
    }

    public function save(): void
    {
        $this->validate();

        $defaultLocale = config('banner-manager.default_locale', 'it');

        $bannerData = [
            'banner_group_id' => $this->bannerGroup->id,
            'sort_order' => $this->sort_order,
            'is_active' => $this->is_active,
            'is_translatable' => $this->is_translatable,
            'start_date' => $this->start_date ? \Carbon\Carbon::parse($this->start_date) : null,
            'end_date' => $this->end_date ? \Carbon\Carbon::parse($this->end_date) : null,
        ];

        if ($this->banner && $this->banner->exists) {
            $this->banner->update($bannerData);
            $banner = $this->banner;
            $message = 'Banner updated successfully.';
        } else {
            $banner = Banner::create($bannerData);
            $message = 'Banner created successfully.';
        }

        // Save translations
        if ($this->is_translatable) {
            foreach ($this->translations as $locale => $data) {
                BannerTranslation::updateOrCreate(
                    ['banner_id' => $banner->id, 'locale' => $locale],
                    [
                        'title' => $data['title'] ?? null,
                        'description' => $data['description'] ?? null,
                        'image' => $data['image'] ?? null,
                        'link_url' => $data['link_url'] ?? null,
                        'button_text' => $data['button_text'] ?? null,
                        'alt_text' => $data['alt_text'] ?? null,
                    ]
                );
            }
        } else {
            $defaultData = $this->translations[$defaultLocale] ?? [];
            BannerTranslation::updateOrCreate(
                ['banner_id' => $banner->id, 'locale' => $defaultLocale],
                [
                    'title' => $defaultData['title'] ?? null,
                    'description' => $defaultData['description'] ?? null,
                    'image' => $defaultData['image'] ?? null,
                    'link_url' => $defaultData['link_url'] ?? null,
                    'button_text' => $defaultData['button_text'] ?? null,
                    'alt_text' => $defaultData['alt_text'] ?? null,
                ]
            );

            // Delete other locale translations
            BannerTranslation::where('banner_id', $banner->id)
                ->where('locale', '!=', $defaultLocale)
                ->delete();
        }

        // Clear cache
        app(BannerService::class)->clearCache($this->bannerGroup->slug);
        if ($this->banner) {
            app(BannerService::class)->clearBannerCache($this->banner->id);
        }

        session()->flash('message', $message);
        $this->redirect(route('banner-manager.groups.edit', $this->bannerGroup), navigate: true);
    }

    public function render()
    {
        $locales = config('banner-manager.supported_locales', ['it', 'en']);
        $defaultLocale = config('banner-manager.default_locale', 'it');

        return view('banner-manager::livewire.banner-form', [
            'locales' => $locales,
            'defaultLocale' => $defaultLocale,
        ]);
    }
}
