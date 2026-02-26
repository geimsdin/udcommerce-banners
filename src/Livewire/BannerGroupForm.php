<?php

namespace Unusualdope\BannerManager\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Component;
use Unusualdope\BannerManager\Models\Banner;
use Unusualdope\BannerManager\Models\BannerGroup;
use Unusualdope\BannerManager\Services\BannerService;

#[Layout('components.layouts.app')]
class BannerGroupForm extends Component
{
    public ?BannerGroup $bannerGroup = null;

    public string $name = '';

    public string $slug = '';

    public ?string $description = null;

    public bool $is_active = true;

    protected function rules(): array
    {
        return [
            'name' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:banner_groups,slug,' . ($this->bannerGroup?->id ?? 'null'),
            'description' => 'nullable|string|max:500',
            'is_active' => 'boolean',
        ];
    }

    public function mount(?BannerGroup $bannerGroup = null): void
    {
        if ($bannerGroup && $bannerGroup->exists) {
            $this->bannerGroup = $bannerGroup;
            $this->name = $bannerGroup->name;
            $this->slug = $bannerGroup->slug;
            $this->description = $bannerGroup->description;
            $this->is_active = $bannerGroup->is_active;
        }
    }

    public function updatedName(): void
    {
        if (!$this->bannerGroup) {
            $this->slug = \Illuminate\Support\Str::slug($this->name);
        }
    }

    public function save(): void
    {
        $this->validate();

        if ($this->bannerGroup) {
            $this->bannerGroup->update([
                'name' => $this->name,
                'slug' => $this->slug,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);

            session()->flash('message', 'Banner group updated successfully.');
        } else {
            $this->bannerGroup = BannerGroup::create([
                'name' => $this->name,
                'slug' => $this->slug,
                'description' => $this->description,
                'is_active' => $this->is_active,
            ]);

            session()->flash('message', 'Banner group created successfully.');

            // Redirect to edit page to manage banners
            $this->redirect(route('banner-manager.groups.edit', $this->bannerGroup), navigate: true);
        }
    }

    public $bannerToDeleteId = null;
    public bool $showDeleteModal = false;

    public function confirmDelete(int $id): void
    {
        $this->bannerToDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteBanner(): void
    {
        if ($this->bannerToDeleteId) {
            $banner = Banner::find($this->bannerToDeleteId);

            if ($banner) {
                $banner->delete();
                app(BannerService::class)->clearCache($this->bannerGroup->slug);
                app(BannerService::class)->clearBannerCache($this->bannerToDeleteId);
                session()->flash('message', 'Banner deleted successfully.');
            }
        }

        $this->showDeleteModal = false;
        $this->bannerToDeleteId = null;
    }

    public function reorderBanners($itemId, $newPosition): void
    {
        // $newPosition is 0-indexed from the frontend
        
        $banners = $this->bannerGroup->banners()->orderBy('sort_order')->get();
        
        $bannerToMove = $banners->firstWhere('id', $itemId);
        
        if (!$bannerToMove) {
            return;
        }

        $filteredBanners = $banners->reject(function ($value) use ($itemId) {
            return $value->id == $itemId;
        });

        // Convert key-value collection to list to allow clean splicing
        $sortedBanners = $filteredBanners->values();
        
        $sortedBanners->splice($newPosition, 0, [$bannerToMove]);

        // Update database
        foreach ($sortedBanners as $index => $banner) {
             // +1 because sort_order is usually 1-based
             $banner->update(['sort_order' => $index + 1]);
        }

        app(BannerService::class)->clearCache($this->bannerGroup->slug);
    }

    public function render()
    {
        $banners = $this->bannerGroup
            ? $this->bannerGroup->banners()->with('translations')->orderBy('sort_order')->get()
            : collect();

        return view('banner-manager::livewire.banner-group-form', [
            'banners' => $banners,
        ]);
    }
}
