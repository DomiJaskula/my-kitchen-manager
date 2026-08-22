<?php

namespace App\Livewire;

use App\Models\FridgeItem;
use Illuminate\Support\Carbon;
use Livewire\Component;
use Livewire\WithPagination;

class FridgeInventory extends Component
{
    use WithPagination;

    public $search = '';
    public $category = '';
    public $perPage = 12;

    protected $paginationTheme = 'tailwind';

    public function updating($property): void
    {
        if (in_array($property, ['search', 'category'])) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->category = '';
        $this->resetPage();
    }

    public function deleteItem(int $itemId): void
    {
        $item = FridgeItem::findOrFail($itemId);

        if ($item->quantity > 1) {
            $item->decrement('quantity');
        } else {
            $item->delete();
        }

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
            'fridgeItems' => $query->orderBy('expiration_date')->paginate($this->perPage),
            'categoryCounts' => FridgeItem::query()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
            'expiringItems' => FridgeItem::query()
                ->whereDate('expiration_date', '<=', Carbon::today()->addDays(7))
                ->orderBy('expiration_date')
                ->limit(4)
                ->get(),
        ]);
    }
}
