<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\Blog;

class BlogList extends Component
{
    public $hl;
    public $headline;
    public $hdesc;
    public $tags;

    public $selectedTag;

    public function setTags($tagName = null)
    {
        $this->selectedTag = $tagName ? trim($tagName) : null;
    }

    public function mount($hl = 'latest')
    {
        $this->hl = $hl;
        $this->setHeadline($hl);
        $this->selectedTag = request()->query('tags');
    }

    private function setHeadline($hl)
    {
        switch ($hl) {
            case 'popular':
                $this->headline = "Popular Blogs";
                $this->hdesc = "Blogs that are popular and trending";
                break;
            case 'trending':
                $this->headline = "Trending Blogs";
                $this->hdesc = "Blogs that are trending in this month";
                break;
            case 'mostpopular':
                $this->headline = "Most Popular Blogs";
                $this->hdesc = "Top viewed blog this month";
                break;
            default:
                $this->headline = "Latest Blogs";
                $this->hdesc = "Blogs that are latest and trending";
                break;
        }
    }

    private function getBlogs()
    {
        $query = Blog::published();
        // if selectedTag is set, filter by tag
        if ($this->selectedTag) {
            $query->whereHas('tags', function ($query) {
                $query->where('name', $this->selectedTag);
            });
        }

        switch ($this->hl) {
            case 'popular':
                return $query->orderBy('views', 'desc')->with('tags')->paginate(10);

            case 'trending':
                return $query->whereBetween('published_at', [now()->startOfMonth(), now()->endOfMonth()])
                    ->orderBy('views', 'desc')->with('tags')->paginate(10);

            case 'mostpopular':
                return $query->whereBetween('published_at', [now()->startOfMonth(), now()->endOfMonth()])
                    ->orderBy('views', 'desc')->with('tags')->paginate(10);

            default:
                return $query->orderBy('published_at', 'desc')->with('tags')->paginate(10);
        }
    }


    public function render()
    {
        $blogs = $this->getBlogs();
        $firstBlog = $blogs->first();

        return view('livewire.blog-list', [
            'blogs' => $blogs,
            'firstBlog' => $firstBlog,
            'headline' => $this->headline,
        ]);
    }
}
