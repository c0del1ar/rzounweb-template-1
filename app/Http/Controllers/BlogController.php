<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Blog, Tags};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class BlogController extends Controller
{
    public function index()
    {
        $hl = "latest";
        $headline = "Latest Blogs";
        $hdesc = "Blogs that are latest and trending";

        return view('blogs.index', compact('hl', 'headline', 'hdesc'));
    }

    public function index_b($timepost = null)
    {
        if ($timepost == "popular") {
            $hl = "popular";
            $headline = "Popular Blogs";
            $hdesc = "Blogs that are popular and trending";
        } elseif ($timepost == "trending") {
            $hl = "trending";
            $headline = "Trending Blogs";
            $hdesc = "Blogs that are trending in this month";
        } elseif ($timepost == "mostpopular") {
            $hl = "mostpopular";
            $headline = "Most Popular Blogs";
            $hdesc = "Top viewed blog this month";
        } else {
            $hl = "latest";
            $headline = "Latest Blogs";
            $hdesc = "Blogs that are latest and trending";
        }
        $hl = $timepost ?? "latest";

        return view('blogs.index', compact('hl', 'headline', 'hdesc'));
    }

    public function show($slug)
    {
        $blog = Blog::where('slug', $slug)->firstOrFail();

        $cookieName = 'viewed_blog_' . $blog->id;

        if (!request()->cookie($cookieName)) {
            $blog->increment('views');
            cookie()->queue(cookie()->forever($cookieName, true));
        }

        return view('blogs.show', compact('blog'));
    }


    public function admin_index()
    {
        $blogs = Blog::latest()->with('tags')->paginate(10);
        return view('admin.blog.index', compact('blogs'));
    }

    public function create()
    {
        $tags = Tags::all();
        return view('admin.blog.create', compact('tags'));
    }
    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:blogs,slug',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'published' => 'required|boolean',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|string',
        ]);

        $validated['published_at'] = $validated['published_at']
            ? $validated['published_at']
            : ($validated['published'] ? now() : null);

        $validated['author'] = auth()->guard('admin')->user()?->name;
        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('img/blogs', 'public');
            $validated['image'] = $imagePath;
        }

        $blog = Blog::create($validated);

        if ($request->tags) {
            $tags = explode(',', $request->tags);  // Separate tags by commas
            $tagIds = [];

            foreach ($tags as $tagName) {
                $tagName = trim($tagName);  // Remove any extra spaces
                if ($tagName) {  // Make sure tag is not empty
                    $slug = Str::slug($tagName);  // Slugify the tag name
                    // Create the tag or get the existing one
                    $tag = Tags::firstOrCreate(
                        ['name' => $tagName, 'slug' => $slug]
                    );
                    $tagIds[] = $tag->id;  // Store the tag ID
                }
            }
            // Sync the tags to the post, attaching new tags and detaching any removed ones
            $blog->tags()->sync($tagIds);
        }

        return redirect()->route('admin.blogs.index')->with('success', 'Blog created successfully.');
    }

    public function edit($id)
    {
        $blog = Blog::findOrFail($id);
        $tags = Tags::all();
        return view('admin.blog.edit', compact('blog', 'tags'));
    }
    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('blogs')->ignore($id),
            ],
            'excerpt' => 'nullable|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'published' => 'required|boolean',
            'published_at' => 'nullable|date',
            'tags' => 'nullable|string',
        ]);

        $validated['published_at'] = $validated['published_at']
            ? $validated['published_at']
            : ($validated['published'] ? now() : null);

        $blog = Blog::findOrFail($id);

        try {
            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada
                if ($blog->image) {
                    $oldImagePath = storage_path('app/public/' . $blog->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                // Simpan gambar baru
                $path = $request->file('image')->store('img/blogs', 'public');
                $validated['image'] = $path;
            }

            $blog->update($validated);

            if (empty($request->tags) || $request->tags === '') {
                // Hapus semua relasi tag jika input tags kosong
                $blog->tags()->detach();
            } else {
                $tags = explode(',', $request->tags);

                // Ambil atau buat tag berdasarkan nama
                $tagIds = [];
                foreach ($tags as $tagName) {
                    if (empty($tagName)) {
                        continue;
                    }

                    $tag = Tags::firstOrCreate([
                        'name' => $tagName,
                        'slug' => $tagName
                    ]);
                    $tagIds[] = $tag->id;
                }

                // Simpan hubungan antara produk dan tag di tabel pivot
                if (!empty($tagIds)) {
                    $blog->tags()->sync($tagIds);
                }
            }
        } catch (\Exception $e) {
            return redirect()->back()->withErrors([$e->getMessage()]);
        }

        return redirect()->back()->with('success', 'Blog updated successfully.');
    }
    public function destroy($id)
    {
        try {
            $blog = Blog::findOrFail($id)->delete();
            return redirect()->route('admin.blogs.index')->with('success', 'Blog deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.blogs.index')->withErrors([$e->getMessage()]);
        }
    }

    public function react_store(Request $request, Blog $blog)
    {
        $request->validate([
            'react' => 'required|in:clap,wow,hmm'
        ]);

        $limitKey = 'blog_react_' . $blog->id . '_' . request()->ip();
        if (cache()->has($limitKey)) {
            return response()->json(['type' => 'limit'], 429);
        }

        $column = 'reactions';
        $blog->{$column} = array_merge($blog->{$column} ?? [], [
            $request->react => ($blog->{$column}[$request->react] ?? 0) + 1
        ]);
        $blog->save();

        // Simple rate limit: 1 react per IP per minute
        cache()->put($limitKey, true, now()->addMinutes(1));

        return response()->json(['success' => true]);
    }
}
