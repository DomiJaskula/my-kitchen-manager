<?php

namespace App\Livewire;

use App\Models\FridgeItem;
use Livewire\Component;
use Livewire\WithPagination;

class FridgeInventory extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $perPage = 12;

    protected $paginationTheme = 'tailwind';

    public function updating(string $property): void
    {
        if (\in_array($property, ['search', 'category'])) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->category = '';
        $this->resetPage();
    }

    public function incrementItem(int $itemId): void
    {
        FridgeItem::findOrFail($itemId)->increment('quantity');
        $this->resetPage();
    }

    public function decrementItem(int $itemId): void
    {
        $item = FridgeItem::findOrFail($itemId);

        if ($item->quantity > 1) {
            $item->decrement('quantity');
        } else {
            $item->delete();
        }

        $this->resetPage();
    }

    public function deleteItem(int $itemId): void
    {
        FridgeItem::findOrFail($itemId)->delete();
        $this->resetPage();
    }

    public function render()
    {
        $query = FridgeItem::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        return view('livewire.fridge-inventory', [
            'fridgeItems' => $query->orderBy('name')->orderBy('id')->paginate($this->perPage),
            'categoryCounts' => FridgeItem::query()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
        ]);
    }
}
