<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;

class ProductSearch extends Component
{

    public $query = '';
    public $products = [];

    public function updatedQuery()
    {
        $this->searchQuery();
    }

    public function searchQuery()
    {
        $this->products = Product::where('name', 'like', '%' . $this->query . '%')
            ->take(10)
            ->get();
    }

    public function render()
    {
        return view('livewire.product-search');
    }
}
