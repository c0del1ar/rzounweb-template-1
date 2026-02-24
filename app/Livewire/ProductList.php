<?php

namespace App\Livewire;

use Livewire\{ Component, WithPagination };
use App\Models\{Product, Tags};
use Illuminate\Support\Facades\Request;

class ProductList extends Component
{
    use WithPagination;

    public $selectedTag;

    public function setTags($tagName = null)
    {
        $this->selectedTag = $tagName ? trim($tagName) : null;
        //$this->emmit('tagsSet');
    }

    public function mount()
    {
        if (request()->has('tags')) {
            $this->selectedTag = request()->query('tags');
        }
    }

    public function render()
    {
        $tags = Tags::has('products')->get();
        $query = Product::orderBy('created_at', 'desc');

        // If a tag is selected, filter by tag as well
        if ($this->selectedTag && $this->selectedTag !== 'all') {
            $query->whereHas('tags', function($query) {
                $query->where('name', $this->selectedTag);
            });
        }

        $productlist = $query->with('tags')->paginate(10);
  
        return view('livewire.product-list', [
            'products' => $productlist,
            'tags' => $tags,
        ]);
    }
}

