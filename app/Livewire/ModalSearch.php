<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Product;
use App\Models\Blog;
use App\Models\Testimoni;

class ModalSearch extends Component
{
    public $query = '';
    public $result = [];
    public $products = [];
    public $blogs = [];
    public $testimonis = [];

    public $modalOpen = false;

    public function openModal()
    {
        $this->modalOpen = true;
    }

    public function closeModal()
    {
        $this->modalOpen = false;
    }

    public function updatedQuery()
    {
        $this->searchQuery();
    }

    public function searchQuery()
    {
        if (trim($this->query) === '') {
            $this->products = collect(); // kosongkan produk
            $this->blogs = collect();    // kosongkan blog
            $this->testimonis = collect();
            $this->result = [];          // kosongkan hasil gabungan
            return;
        }

        $this->products = Product::where('name', 'like', '%' . $this->query . '%')
            ->orWhere('description', 'like', '%' . $this->query . '%')
            ->orWhere('short_description', 'like', '%' . $this->query . '%')
            ->take(10)
            ->get();

        $this->blogs = Blog::where('title', 'like', '%' . $this->query . '%')
            ->orWhere('content', 'like', '%' . $this->query . '%')
            ->take(10)
            ->get();

        $this->testimonis = Testimoni::where('title', 'like', '%' . $this->query . '%')
            ->orWhere('content', 'like', '%' . $this->query . '%')
            ->take(10)
            ->get();

        $productResults = collect($this->products)->map(function ($product) {
            return [
                'id' => $product->id,
                'title' => $product->name,
                'slug' => $product->slug,
                'type' => 'product',
            ];
        });

        $blogResults = collect($this->blogs)->map(function ($blog) {
            return [
                'id' => $blog->id,
                'title' => $blog->title,
                'slug' => $blog->slug,
                'type' => 'blog',
            ];
        });

        $testimoniResults = collect($this->testimonis)->map(function ($testi) {
            return [
                'id' => $testi->id,
                'title' => $testi->title,
                'slug' => $testi->slug,
                'type' => 'testimoni',
            ];
        });

        $this->result = $productResults
            ->concat($blogResults)
            ->concat($testimoniResults)
            ->values()
            ->toArray();
    }


    public function render()
    {
        return view('livewire.modal-search', [
            'result' => $this->result,
        ]);
    }
}
