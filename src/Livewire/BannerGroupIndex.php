<?php

namespace Unusualdope\BannerManager\Livewire;

use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;
use Unusualdope\BannerManager\Models\BannerGroup;

#[Layout('components.layouts.app')]
class BannerGroupIndex extends Component
{
    use WithPagination;

    #[Url]
    public string $view = 'grid';

    public string $search = '';

    public $groupToDeleteId;
    public bool $showDeleteModal = false;

    protected $paginationTheme = 'tailwind';

    public function confirmDelete($id): void
    {
        $this->groupToDeleteId = $id;
        $this->showDeleteModal = true;
    }

    public function deleteGroup(): void
    {
        $group = BannerGroup::find($this->groupToDeleteId);

        if ($group) {
            $group->delete();
            session()->flash('message', 'Banner group deleted successfully.');
        }
        
        $this->showDeleteModal = false;
        $this->groupToDeleteId = null;
    }

    public function render()
    {
        $groups = BannerGroup::when($this->search, function ($query) {
            $query->where('name', 'like', '%' . $this->search . '%')
                ->orWhere('slug', 'like', '%' . $this->search . '%');
        })
            ->with('banners')
            ->orderBy('name')
            ->paginate(10);

        return view('banner-manager::livewire.banner-group-index', [
            'groups' => $groups,
        ]);
    }
}
