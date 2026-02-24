@extends('admin.master')

@section('title', 'Edit Blog')
@section('description', 'Edit your blog post')
@section('icon', asset('favicon.ico'))

@section('content')
    <!-- ===== Main Content Start ===== -->
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900">
                        Edit Blog Post
                    </h3>
                    @if (session('success'))
                        <div class="bg-green-100 text-green-800 p-4 rounded-lg mb-4">
                            {{ session('success') }}
                        </div>
                    @endif
                    @if ($errors->any())
                        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                    {{-- <div class="flex items-center md:hidden">
                        <a href="{{ route('admin.blogs.index') }}" class="text-blue-500 hover:text-blue-700 mr-4">
                            All Posts
                        </a>
                        <button type="button"
                            class="inline-flex justify-center py-2 px-4 border border-transparent shadow-sm text-lg font-medium rounded-md text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500">
                            Publish
                        </button>
                    </div> --}}
                </div>
                <form method="POST" enctype="multipart/form-data" action="{{ route('admin.blogs.update', $blog->id) }}"
                    class="max-w-7xl mx-auto p-4 grid grid-cols-1 lg:grid-cols-3 gap-6">
                    @csrf
                    @method('PUT')

                    {{-- LEFT COLUMN (main content) --}}
                    <div class="lg:col-span-2 space-y-6">
                        <input type="text" id="title" name="title" placeholder="Add title"
                            value="{{ old('title', $blog->title) }}"
                            oninput="document.getElementById('slug').value = slugify(this.value)"
                            class="w-full text-3xl font-bold border-0 border-b border-gray-300 focus:ring-0 focus:outline-0 focus:border-gray-500 @error('title') border-red-500 @enderror">
                        @error('title')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror

                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <label for="excerpt" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Meta Description</label>
                            <textarea id="excerpt" name="excerpt" rows="3" maxlength="160" placeholder="Add a short descriptive"
                                class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 focus:border-indigo-500 @error('excerpt') border-red-500 @enderror">{{ old('excerpt', $blog->excerpt) }}</textarea>
                            @error('excerpt')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <input type="hidden" id="content" name="content" value="{{ old('content', $blog->content) }}">
                        <div id="tui-editor">
                            {!! $blog->content !!}
                        </div>
                        @error('content')
                            <p class="text-red-600">{{ $message }}</p>
                        @enderror
                    </div>

                    {{-- RIGHT SIDEBAR --}}
                    <div class="space-y-6">

                        {{-- Publish Box --}}
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Publish</h4>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Published At</label>
                                    <input type="datetime-local" id="published_at" name="published_at"
                                        value="{{ old('published_at', $blog->published_at) }}"
                                        class="w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 focus:border-indigo-500 @error('published_at') border-red-500 @enderror">
                                    @error('published_at')
                                        <p class="text-red-600 text-sm">{{ $message }}</p>
                                    @enderror
                                </div>

                                <div class="flex justify-end">
                                    <select name="published" id="status"
                                        class="bg-white dark:bg-gray-800 border border-gray-300 dark:border-gray-700 rounded-md shadow-sm focus:outline-none focus:ring-indigo-500 focus:border-indigo-500">
                                        <option value="1" {{ $blog->published ? 'selected' : '' }}>Publish</option>
                                        <option value="0" {{ !$blog->published ? 'selected' : '' }}>Draft</option>
                                    </select>
                                    <button type="submit"
                                        class="ml-2 bg-green-600 hover:bg-green-700 text-white text-sm font-medium px-4 py-2 rounded">
                                        Save
                                    </button>
                                </div>
                            </div>
                        </div>

                        {{-- Slug Box --}}
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <label for="slug" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Slug</label>
                            <input type="text" id="slug" name="slug" value="{{ old('slug', $blog->slug) }}"
                                class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 focus:border-indigo-500 bg-gray-50 dark:bg-gray-800 text-sm @error('slug') border-red-500 @enderror">
                            @error('slug')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        {{-- Tags Box --}}
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <label for="tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tags</label>
                            <input type="text" id="tags" name="tags" placeholder="e.g. laravel,php,blog"
                                value="{{ old('tags', $blog->tags->pluck('name')->implode(',')) }}"
                                class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 focus:border-indigo-500 text-sm @error('tags') border-red-500 @enderror">
                            @error('tags')
                                <p class="text-red-600 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <label for="image"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300">Image</label>
                            <div class="mt-2">
                                <input type="file" name="image" id="image"
                                    class="block w-full px-4 py-2 text-gray-900 dark:text-gray-300 border border-gray-300 dark:border-gray-700 rounded-lg shadow-sm focus:outline-none focus:ring-2 focus:ring-indigo-500 dark:bg-gray-800" />
                            </div>
                            <div class="mt-4">
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300">Current
                                    Image</label>
                                <div class="mt-2">
                                    <img id="current-image" src="{{ Storage::url($blog->image) }}" alt="Product Image"
                                        class="w-36 h-auto rounded-lg shadow-sm" />
                                </div>
                            </div>
                        </div>

                        <a href="{{ route('admin.blogs.index') }}"
                            class="block text-center text-sm text-blue-600 hover:underline">
                            ← Back to All Posts
                        </a>
                    </div>

                    <script>
                        function slugify(str) {
                            return str.toString().toLowerCase()
                                .trim()
                                .replace(/\s+/g, '-')
                                .replace(/[^\w-]+/g, '')
                                .replace(/--+/g, '-')
                                .replace(/^-+/, '')
                                .replace(/-+$/, '')
                                .substring(0, 50);
                        }
                    </script>
                </form>
            </div>
        </div>
    </main>
@endsection
