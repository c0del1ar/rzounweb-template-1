<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\{Product, ProductTag, Tags};

class ProductController extends Controller
{
    public function index()
    {
        return view('products.index');
    }
        

    public function admin_index()
    {
        $products = Product::latest()->paginate(10);
        return view('admin.product.index', compact('products'));
    }
    public function create()
    {
        return view('admin.product.create');
    }
    public function store(Request $request)
    {
        try {
            $validated = $request->validate([
                'name' => 'required|string|max:255',
                'price' => 'required|numeric|min:0',
                'description' => 'required|string',
                'short_description' => 'nullable|string',
                'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
                'video_url' => 'nullable|string',
                'download_url' => 'nullable|string',
                'catalog' => 'required|in:free,paid',
                'tags' => 'nullable|string',
            ]);

            if ($request->hasFile('image')) {
                $path = $request->file('image')->store('img/products', 'public');
                $validated['image'] = $path;
            }

            if ($request->catalog == 'free') {
                $validated['price'] = 0;
            }

            $product = Product::create($validated);

            if (!empty($request->tags)) {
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
                    $product->tags()->sync($tagIds);
                }
            }

            return redirect()->route('admin.products.index')->with('success', 'Product created successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors([$e->getMessage()]);
        }
    }
    public function show($slug)
    {
        $product = Product::where('slug', $slug)->with('tags')->firstOrFail();
        return view('products.show', compact('product'));
    }
    public function edit($id)
    {
        $product = Product::findOrFail($id);
        return view('admin.product.edit', compact('product'));
    }
    public function update(Request $request, $id)
    {
        // Validate and update the product
        $product = Product::findOrFail($id);
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'price' => 'required|numeric|min:0',
            'description' => 'required|string',
            'short_description' => 'nullable|string',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp,svg|max:2048',
            'video_url' => 'nullable|string',
            'download_url' => 'nullable|string',
            'catalog' => 'required|in:free,paid',
            'tags' => 'nullable|string',
            'likes' => 'nullable|integer',
            'sales' => 'nullable|integer',
        ]);
        try {
            if ($request->hasFile('image')) {
                // Hapus gambar lama jika ada
                if ($product->image) {
                    $oldImagePath = storage_path('app/public/' . $product->image);
                    if (file_exists($oldImagePath)) {
                        unlink($oldImagePath);
                    }
                }
                // Simpan gambar baru
                $path = $request->file('image')->store('img/products', 'public');
                $validated['image'] = $path;
            }
            if ($request->catalog == 'free') {
                $validated['price'] = 0;
            }

            $product->update($validated);
            
            if (empty($request->tags) || $request->tags === '') {
                // Hapus semua relasi tag jika input tags kosong
                $product->tags()->detach();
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
                    $product->tags()->sync($tagIds);
                }
            }
            return redirect()->back()->with('success', 'Product updated successfully');
        } catch (\Exception $e) {
            return redirect()->back()->withErrors([$e->getMessage()]);
        }
    }
    public function destroy($id)
    {
        // Delete the product
        Product::findOrFail($id)->delete();
        return redirect()->route('admin.products.index')->with('success', 'Product deleted successfully');
    }

    public function download_count($id)
    {
        $product = Product::findOrFail($id);
        $limitKey = 'product_download_count_' . $product->id . '_' . request()->ip();
        if (cache()->has($limitKey)) {
            return response()->json(['type' => 'limit'], 429);
        }

        $product->increment('download_count');
        
        cache()->put($limitKey, true, now()->addMonths(2));

        return response()->json(['success' => true]);
    }
}
