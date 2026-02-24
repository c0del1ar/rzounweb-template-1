@extends('admin.master')

@section('title', 'Create Product')
@section('description', 'Create new product')

@section('content')
    <!-- ===== Main Content Start ===== -->
    <main>
        <div class="p-4 mx-auto max-w-(--breakpoint-2xl) md:p-6">
            <div class="px-4 py-5 sm:p-6">
                <div class="flex items-center justify-between mb-4">
                    <h3 class="text-lg leading-6 font-medium text-gray-900 dark:text-gray-100">
                        Create New Product
                    </h3>
                    @if ($errors->any())
                        <div class="bg-red-100 text-red-800 p-4 rounded-lg mb-4">
                            <ul>
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif
                </div>
                <form action="{{ route('admin.products.store') }}" method="post" enctype="multipart/form-data" class="max-w-7xl mx-auto p-4 grid grid-cols-1 lg:grid-cols-3 gap-6 dark:text-gray-300">
                    @csrf
                    
                    {{-- LEFT COLUMN (main content) --}}
                    <div class="lg:col-span-2 space-y-6">
                        <input type="text" id="name" name="name" placeholder="Add product name"
                            value="{{ old('name') }}"
                            class="w-full text-3xl font-bold border-0 border-b border-gray-300 dark:border-gray-700 focus:ring-0 focus:outline-0 focus:border-gray-500 dark:focus:border-gray-700 @error('name') border-red-500 dark:border-red-500 @enderror">
                        @error('name')
                            <p class="text-red-600 dark:text-red-500">{{ $message }}</p>
                        @enderror

                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <label for="short_description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Short Description</label>
                            <textarea name="short_description" id="short_description" rows="3" maxlength="160" placeholder="Add a short description"
                                class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 dark:focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-500 @error('short_description') border-red-500 dark:border-red-500 @enderror">{{ old('short_description') }}</textarea>
                            @error('short_description')
                                <p class="text-red-600 dark:text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <label for="description" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Description</label>
                            <input type="hidden" name="description" id="content">
                            <div id="tui-editor"></div>
                            @error('description')
                                <p class="text-red-600 dark:text-red-500 text-sm">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    {{-- RIGHT SIDEBAR --}}
                    <div class="space-y-6">
                        {{-- Product Details Box --}}
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <div class="flex justify-between items-center mb-2">
                                <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300">Product Details</h4>
                            </div>
                            <div class="space-y-4">
                                <div>
                                    <label for="catalog" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Catalog</label>
                                    <select name="catalog" id="catalog"
                                        class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 dark:focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-500"
                                        onchange="hidToggle()" onload="hidToggle()">
                                        <option value="free" selected>Free</option>
                                        <option value="paid">Paid</option>
                                    </select>
                                </div>

                                <div>
                                    <label for="product_reff" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product Reference</label>
                                    <input type="text" name="product_reff" id="product_reff" placeholder="Enter product reference"
                                        class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 dark:focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-500" />
                                </div>

                                <div>
                                    <label for="price" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Price</label>
                                    <input type="number" name="price" id="price"
                                        class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 dark:focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-500" />
                                </div>

                                <div>
                                    <label for="download_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Download URL</label>
                                    <input type="text" name="download_url" id="download_url"
                                        class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 dark:focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-500" />
                                </div>
                            </div>
                        </div>

                        {{-- Media Box --}}
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <h4 class="text-sm font-semibold text-gray-700 dark:text-gray-300 mb-4">Media</h4>
                            <div class="space-y-4">
                                <div>
                                    <label for="image" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Product Image</label>
                                    <input type="file" name="image" id="image"
                                        class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 dark:focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-500" />
                                </div>

                                <div>
                                    <label for="video_url" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Video URL</label>
                                    <input type="text" name="video_url" id="video_url"
                                        class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 dark:focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-500" />
                                </div>
                            </div>
                        </div>

                        {{-- Tags Box --}}
                        <div class="bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-md shadow p-4">
                            <label for="tags" class="block text-sm font-medium text-gray-700 dark:text-gray-300">Tags</label>
                            <input type="text" id="tags" name="tags" placeholder="comma separated"
                                class="mt-1 w-full border-gray-300 dark:border-gray-700 rounded-md focus:ring-indigo-500 dark:focus:ring-indigo-500 focus:border-indigo-500 dark:focus:border-indigo-500" />
                        </div>

                        <div class="flex justify-end">
                            <button type="submit"
                                class="bg-green-600 dark:bg-green-700 hover:bg-green-700 dark:hover:bg-green-800 text-white text-sm font-medium px-4 py-2 rounded">
                                Create Product
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </main>
    <!-- ===== Main Content End ===== -->
    @push('scripts')
        <script>
            function hidToggle() {
                const select = document.getElementById('catalog');
                const price = document.getElementById('price');
                const downloadurl = document.getElementById('download_url');

                if (select.value === 'free') {
                    price.value = 0;
                    price.setAttribute('readonly', true);
                    price.removeAttribute('required');
                    if (downloadurl.value === ''){
                        downloadurl.value = 'https://example.com/download';
                    }
                    downloadurl.removeAttribute('readonly');
                    downloadurl.setAttribute('required', true);
                    
                } else {
                    price.value = 100;
                    price.removeAttribute('readonly');
                    price.setAttribute('required', true);
                    downloadurl.value = ''
                    downloadurl.setAttribute('readonly', true);
                    downloadurl.removeAttribute('required');
                }
            }

            window.onload = hidToggle;
        </script>
    @endpush
@endsection
