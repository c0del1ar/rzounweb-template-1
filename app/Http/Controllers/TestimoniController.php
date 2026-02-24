<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Testimoni,Tags};
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;


class TestimoniController extends Controller
{
    public function index()
    {
        return view('products.testimoni-index');
    }

    public function admin_index()
    {
        $testimonis = Testimoni::orderBy('created_at', 'desc')->with('tags')->paginate(10);
        return view('admin.testimoni.index', compact('testimonis'));
    }

    public function show($slug) {
        $testimoni = Testimoni::where('slug', $slug)->with('tags')->firstOrFail();
        return view('products.testimoni-show', compact('testimoni'));
    }

    public function create()
    {
        $tags = Tags::all();
        return view('admin.testimoni.create', compact('tags'));
    }

    public function edit($id)
    {
        $testimoni = Testimoni::findOrFail($id);
        $tags = Tags::all();
        return view('admin.testimoni.edit', compact('testimoni', 'tags'));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'excerpt' => 'nullable|string|max:255',
            'slug' => 'required|string|max:255|unique:testimonis,slug',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'price' => 'required|numeric|min:0',
            'product_reff' => 'nullable|string|max:255',
            'video_url' => 'nullable|string',
            'tags' => 'nullable|string',
        ]);


        if ($request->hasFile('image')) {
            $imagePath = $request->file('image')->store('img/testimonis', 'public');
            $validated['image'] = $imagePath;
        }

        $testimoni = Testimoni::create($validated);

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
            $testimoni->tags()->sync($tagIds);
        }

        return redirect()->route('admin.testimonis.index')->with('success', 'Testimoni created successfully.');
    }

    public function update(Request $request, $id)
    {
        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'slug' => [
                'required',
                'string',
                'max:255',
                Rule::unique('testimonis')->ignore($id),
            ],
            'excerpt' => 'nullable|string|max:255',
            'content' => 'required|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp|max:2048',
            'price' => 'required|numeric|min:0',
            'product_reff' => 'nullable|string|max:255',
            'video_url' => 'nullable|string',
            'tags' => 'nullable|string',
        ]);

        $testimoni = Testimoni::findOrFail($id);

        try {
            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada
                if ($testimoni->image) {
                    $oldImagePath = storage_path('app/public/' . $testimoni->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                // Simpan gambar baru
                $path = $request->file('image')->store('img/testimonis', 'public');
                $validated['image'] = $path;
            }

            $testimoni->update($validated);

            if (empty($request->tags) || $request->tags === '') {
                // Hapus semua relasi tag jika input tags kosong
                $testimoni->tags()->detach();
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
                    $testimoni->tags()->sync($tagIds);
                }
            }
        } catch (\Exception $e) {
            return redirect()->back()->withErrors([$e->getMessage()]);
        }

        return redirect()->back()->with('success', 'Testimoni updated successfully.');
    }

    public function destroy($id)
    {
        try {
            $blog = Testimoni::findOrFail($id)->delete();
            return redirect()->route('admin.testimonis.index')->with('success', 'Testimoni deleted successfully.');
        } catch (\Exception $e) {
            return redirect()->route('admin.testimonis.index')->withErrors([$e->getMessage()]);
        }
    }

}
