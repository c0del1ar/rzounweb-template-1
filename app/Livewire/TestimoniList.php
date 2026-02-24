<?php

namespace App\Livewire;

use Livewire\{ Component, WithPagination };
use App\Models\{ Tags, Testimoni};

class TestimoniList extends Component
{
    use WithPagination;

    public $selectedTag;

    public function setTags($tagName = null)
    {
        $this->selectedTag = $tagName;
    }

    public function render()
    {
        $tags = Tags::has('testimonis')->get();
        $query = Testimoni::orderBy('created_at', 'desc');

        // If a tag is selected, filter by tag as well
        if ($this->selectedTag && $this->selectedTag !== 'all') {
            $query->whereHas('tags', function($query) {
                $query->where('tag_id', $this->selectedTag);
            });
        }

        $testilist = $query->with('tags')->paginate(10);
  
        return view('livewire.testimoni-list', [
            'testimonis' => $testilist,
            'tags' => $tags,
        ]);
    }
}
