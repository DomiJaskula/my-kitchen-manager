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
    public $statusFilter = 'all';
    public $perPage = 12;

    protected $paginationTheme = 'tailwind';

    public function updating($property): void
    {
        if (\in_array($property, ['search', 'category', 'statusFilter'])) {
            $this->resetPage();
        }
    }

    public function clearFilters(): void
    {
        $this->search = '';
        $this->category = '';
        $this->statusFilter = 'all';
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
        $today = Carbon::today();
        $expiringBy = $today->copy()->addDays(5);
        $query = FridgeItem::query();

        if ($this->search) {
            $query->where('name', 'like', '%' . $this->search . '%');
        }

        if ($this->category) {
            $query->where('category', $this->category);
        }

        $allItemCount = (clone $query)->count();
        $expiringSoonQuery = (clone $query)
            ->whereDate('expiration_date', '>=', $today->toDateString())
            ->whereDate('expiration_date', '<=', $expiringBy->toDateString());
        $expiringSoonCount = (clone $expiringSoonQuery)->count();

        if ($this->statusFilter === 'expiring') {
            $query->whereDate('expiration_date', '>=', $today->toDateString())
                ->whereDate('expiration_date', '<=', $expiringBy->toDateString());
        }

        return view('livewire.fridge-inventory', [
            'fridgeItems' => $query->orderBy('expiration_date')->orderBy('id')->paginate($this->perPage),
            'categoryCounts' => FridgeItem::query()
                ->selectRaw('category, count(*) as total')
                ->groupBy('category')
                ->pluck('total', 'category'),
            'allItemCount' => $allItemCount,
            'expiringSoonCount' => $expiringSoonCount,
        ]);
    }
}
