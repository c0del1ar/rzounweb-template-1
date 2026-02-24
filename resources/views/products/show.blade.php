@extends('master')

@section('title', $product->name)
@section('description', \Illuminate\Support\Str::limit($product->short_description, 50))
@section('icon', asset('img/products/' . $product->image))

@section('content')
    <main x-data="{ imgOpen: false, imgOpenSrc: '' }">
        <div class="pt-20 mx-auto lg:max-w-screen-2xl">
            <div class="py-3 lg:px-8 mx-4 lg:mx-0">
                <div class="mb-6">
                    <h1
                        class="mb-4 font-semibold tracking-tight leading-[1.1] text-slate-900 dark:text-white lg:text-3xl text-2xl transition-all animate-fade-in-left-bounce">
                        {{ $product->name }}
                    </h1>
                    <div class="flex justify-between text-gray-500 dark:text-gray-400 text-sm items-center">
                        <div class="animate-fade-in-left-bounce">
                            <div class="flex items-center justify-center mr-3">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1.5" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M12 12m-9 0a9 9 0 1 0 18 0a9 9 0 1 0 -18 0"></path>
                                    <path d="M12 12h3.5"></path>
                                    <path d="M12 7v5"></path>
                                </svg> {{ $product->created_at->format('D, d M Y') }}
                            </div>
                        </div>
                        <div class="animate-fade-in-right-bounce relative flex">
                            <div x-data="{ modal: false }">
                                <!-- modal share start-->
                                <div x-show="modal" x-on:click.away="modal = false" x-transition=""
                                    class="absolute top-10 right-2 z-[902] flex w-56 flex-col overflow-hidden rounded-2xl border border-gray-300 bg-white/70 pb-2 pt-1 backdrop-blur dark:border-slate-800 dark:bg-slate-900"
                                    style="display: none;">
                                    <div class="py-3 px-4 text-center text-[13px] text-lg font-bold" role="none">Share
                                        this on</div>
                                    <a href="https://www.facebook.com/sharer/sharer.php?u={{ route('products.show', $product->slug) }}"
                                        target="_blank" rel="noreferrer nofollow"
                                        class="flex w-full items-center gap-3 px-4 py-2 text-[13px] hover:bg-slate-100 hover:dark:bg-[#1d263a]"
                                        role="none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path
                                                d="M12 10.174c1.766 -2.784 3.315 -4.174 4.648 -4.174c2 0 3.263 2.213 4 5.217c.704 2.869 .5 6.783 -2 6.783c-1.114 0 -2.648 -1.565 -4.148 -3.652a27.627 27.627 0 0 1 -2.5 -4.174z">
                                            </path>
                                            <path
                                                d="M12 10.174c-1.766 -2.784 -3.315 -4.174 -4.648 -4.174c-2 0 -3.263 2.213 -4 5.217c-.704 2.869 -.5 6.783 2 6.783c1.114 0 2.648 -1.565 4.148 -3.652c1 -1.391 1.833 -2.783 2.5 -4.174z">
                                            </path>
                                        </svg>
                                        <span class="flex items-center gap-2" role="none">
                                            Facebook
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                                class="h-3 w-3" role="none">
                                                <path fill-rule="evenodd"
                                                    d="M4.25 5.5a.75.75 0 00-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 00.75-.75v-4a.75.75 0 011.5 0v4A2.25 2.25 0 0112.75 17h-8.5A2.25 2.25 0 012 14.75v-8.5A2.25 2.25 0 014.25 4h5a.75.75 0 010 1.5h-5z"
                                                    clip-rule="evenodd" role="none"></path>
                                                <path fill-rule="evenodd"
                                                    d="M6.194 12.753a.75.75 0 001.06.053L16.5 4.44v2.81a.75.75 0 001.5 0v-4.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 000 1.5h2.553l-9.056 8.194a.75.75 0 00-.053 1.06z"
                                                    clip-rule="evenodd" role="none"></path>
                                            </svg>
                                        </span>
                                    </a>
                                    <a href="https://twitter.com/intent/tweet?via={{ $webSettings->where('key', 'telegram')->first()->value }}&amp;url={{ route('products.show', $product->slug) }}"
                                        target="_blank" rel="noreferrer nofollow"
                                        class="flex w-full items-center gap-3 px-4 py-2 text-[13px] hover:bg-slate-100 hover:dark:bg-[#1d263a]"
                                        role="none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M4 4l11.733 16h4.267l-11.733 -16z"></path>
                                            <path d="M4 20l6.768 -6.768m2.46 -2.46l6.772 -6.772"></path>
                                        </svg>
                                        <span class="flex items-center gap-2" role="none">
                                            Twitter
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                                class="h-3 w-3" role="none">
                                                <path fill-rule="evenodd"
                                                    d="M4.25 5.5a.75.75 0 00-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 00.75-.75v-4a.75.75 0 011.5 0v4A2.25 2.25 0 0112.75 17h-8.5A2.25 2.25 0 012 14.75v-8.5A2.25 2.25 0 014.25 4h5a.75.75 0 010 1.5h-5z"
                                                    clip-rule="evenodd" role="none"></path>
                                                <path fill-rule="evenodd"
                                                    d="M6.194 12.753a.75.75 0 001.06.053L16.5 4.44v2.81a.75.75 0 001.5 0v-4.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 000 1.5h2.553l-9.056 8.194a.75.75 0 00-.053 1.06z"
                                                    clip-rule="evenodd" role="none"></path>
                                            </svg>
                                        </span>
                                    </a>
                                    <a href="https://www.linkedin.com/sharing/share-offsite/?url={{ route('products.show', $product->slug) }}"
                                        target="_blank" rel="noreferrer nofollow"
                                        class="flex w-full items-center gap-3 px-4 py-2 text-[13px] hover:bg-slate-100 hover:dark:bg-[#1d263a]"
                                        role="none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path
                                                d="M4 4m0 2a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2z">
                                            </path>
                                            <path d="M8 11l0 5"></path>
                                            <path d="M8 8l0 .01"></path>
                                            <path d="M12 16l0 -5"></path>
                                            <path d="M16 16v-3a2 2 0 0 0 -4 0"></path>
                                        </svg>
                                        <span class="flex items-center gap-2" role="none">
                                            Linkedin
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                fill="currentColor" class="h-3 w-3" role="none">
                                                <path fill-rule="evenodd"
                                                    d="M4.25 5.5a.75.75 0 00-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 00.75-.75v-4a.75.75 0 011.5 0v4A2.25 2.25 0 0112.75 17h-8.5A2.25 2.25 0 012 14.75v-8.5A2.25 2.25 0 014.25 4h5a.75.75 0 010 1.5h-5z"
                                                    clip-rule="evenodd" role="none"></path>
                                                <path fill-rule="evenodd"
                                                    d="M6.194 12.753a.75.75 0 001.06.053L16.5 4.44v2.81a.75.75 0 001.5 0v-4.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 000 1.5h2.553l-9.056 8.194a.75.75 0 00-.053 1.06z"
                                                    clip-rule="evenodd" role="none"></path>
                                            </svg>
                                        </span>
                                    </a>
                                    <a href="whatsapp://send?text={{ route('products.show', $product->slug) }}"
                                        target="_blank" rel="noreferrer nofollow"
                                        class="flex w-full items-center gap-3 px-4 py-2 text-[13px] hover:bg-slate-100 hover:dark:bg-[#1d263a]"
                                        role="none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                            stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9"></path>
                                            <path
                                                d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1">
                                            </path>
                                        </svg>
                                        <span class="flex items-center gap-2" role="none">
                                            Whatsapp
                                            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20"
                                                fill="currentColor" class="h-3 w-3" role="none">
                                                <path fill-rule="evenodd"
                                                    d="M4.25 5.5a.75.75 0 00-.75.75v8.5c0 .414.336.75.75.75h8.5a.75.75 0 00.75-.75v-4a.75.75 0 011.5 0v4A2.25 2.25 0 0112.75 17h-8.5A2.25 2.25 0 012 14.75v-8.5A2.25 2.25 0 014.25 4h5a.75.75 0 010 1.5h-5z"
                                                    clip-rule="evenodd" role="none"></path>
                                                <path fill-rule="evenodd"
                                                    d="M6.194 12.753a.75.75 0 001.06.053L16.5 4.44v2.81a.75.75 0 001.5 0v-4.5a.75.75 0 00-.75-.75h-4.5a.75.75 0 000 1.5h2.553l-9.056 8.194a.75.75 0 00-.053 1.06z"
                                                    clip-rule="evenodd" role="none"></path>
                                            </svg>
                                        </span>
                                    </a>
                                    <div class="border-t dark:border-slate-800" role="none"></div>
                                    <button @click="modal =! modal" type="button"
                                        data-clipboard-text="{{ route('products.show', $product->slug) }}"
                                        class="copy-link flex w-full items-center gap-3 px-4 py-2 text-[13px] hover:bg-slate-100 hover:dark:bg-[#1d263a]"
                                        role="none">
                                        <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 24 24" fill="currentColor"
                                            class="h-4 w-4" role="none">
                                            <path fill-rule="evenodd"
                                                d="M18.97 3.659a2.25 2.25 0 00-3.182 0l-10.94 10.94a3.75 3.75 0 105.304 5.303l7.693-7.693a.75.75 0 011.06 1.06l-7.693 7.693a5.25 5.25 0 11-7.424-7.424l10.939-10.94a3.75 3.75 0 115.303 5.304L9.097 18.835l-.008.008-.007.007-.002.002-.003.002A2.25 2.25 0 015.91 15.66l7.81-7.81a.75.75 0 011.061 1.06l-7.81 7.81a.75.75 0 001.054 1.068L18.97 6.84a2.25 2.25 0 000-3.182z"
                                                clip-rule="evenodd" role="none"></path>
                                        </svg>Copy link
                                    </button>
                                    <button @click="modal =! modal" type="button"
                                        data-clipboard-text="{{ route('products.show', $product->slug) }}"
                                        class="copy-link flex w-full items-center gap-3 px-4 py-2 text-[13px] hover:bg-slate-100 hover:dark:bg-[#1d263a]"
                                        role="none">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            stroke-width="1.5" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M9 15l6 -6"></path>
                                            <path d="M11 6l.463 -.536a5 5 0 0 1 7.071 7.072l-.534 .464"></path>
                                            <path
                                                d="M13 18l-.397 .534a5.068 5.068 0 0 1 -7.127 0a4.972 4.972 0 0 1 0 -7.071l.524 -.463">
                                            </path>
                                        </svg>Copy link with Referral
                                    </button>
                                </div>
                                <!-- modal share end -->

                                <button @click="modal =! modal" class="flex items-center justify-center mr-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1.5" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M6 12m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"></path>
                                        <path d="M18 6m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"></path>
                                        <path d="M18 18m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"></path>
                                        <path d="M8.7 10.7l6.6 -3.4"></path>
                                        <path d="M8.7 13.3l6.6 3.4"></path>
                                    </svg><span class="hidden md:block">Share</span>
                                </button>
                            </div>
                            <button id="toggle_wishlist" tggl-wishlist-route="{{ route('index') }}"
                                class="flex items-center justify-center"
                                class="disabled:cursor-wait">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-6 w-6" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572">
                                    </path>
                                </svg>
                            </button>
                        </div>
                    </div>
                </div>
                <div class="grid-cols-12 lg:grid gap-6">
                    <div class="col-span-8">
                        <div x-data="{ showVideo: false }"
                            class="cardo relative w-full h-135 aspect-w-4 aspect-h-[2.6] mx-auto overflow-hidden lg:mb-20 rounded-2xl bg-primary-300 cursor-pointer bg-gradient-to-tl from-primary-400 dark:from-slate-800 dark:to-primary-900 to-primary-700 animate-bounce-in">
                            <div class="absolute inset-0 flex items-center justify-center">
                                <div
                                    class="absolute aspect-video inset-auto w-full h-full text-white transform -translate-x-1/2 -translate-y-1/2 top-1/2 left-1/2">
                                    <img @click.prevent="imgOpen = true; imgOpenSrc = '{{ \App\Http\Controllers\CoreController::getImageUrl($product->image) }}'" src="{{ \App\Http\Controllers\CoreController::getImageUrl($product->image) }}"
                                        alt="Thumbnail Produk" class="object-cover object-center w-full h-full"
                                        x-show="!showVideo" x-transition>
                                    <iframe class="absolute inset-0 w-full h-full" src="{{ $product->video_url }}"
                                        title="Video Produk" frameborder="0"
                                        allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture"
                                        allowfullscreen x-show="showVideo" x-transition>
                                    </iframe>
                                </div>
                            </div>

                            <button
                                class="cardo absolute dark:bg-primary-500 right-2 bottom-2 w-16 h-16 text-primary-700 dark:text-slate-200"
                                @click="showVideo = !showVideo"
                                @if (!$product->video_url) @disabled(true) @endif>
                                @if ($product->video_url)
                                    <!-- Ikon Play saat video tersedia -->
                                    <svg x-show="!showVideo"
                                        class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 m-auto w-11 h-11"
                                        x-transition :class="showVideo ? 'hidden' : 'block'"
                                        viewBox="-4.8 -4.8 33.60 33.60" fill="none"
                                        xmlns="http://www.w3.org/2000/svg">
                                        <path
                                            d="M20.4086 9.35258C22.5305 10.5065 22.5305 13.4935 20.4086 14.6474L7.59662 21.6145C5.53435 22.736 3 21.2763 3 18.9671L3 5.0329C3 2.72368 5.53435 1.26402 7.59661 2.38548L20.4086 9.35258Z"
                                            stroke="currentColor" stroke-width="2"></path>
                                    </svg>
                                    <svg x-show="showVideo"
                                        class="absolute left-1/2 top-1/2 transform -translate-x-1/2 -translate-y-1/2 m-auto w-8 h-8"
                                        :class="showVideo ? 'block' : 'hidden'" x-transition viewBox="0 0 24 24"
                                        fill="none" xmlns="http://www.w3.org/2000/svg">
                                        <rect x="2" y="2" width="20" height="20" rx="5"
                                            stroke="currentColor" stroke-width="2"></rect>
                                        <path
                                            d="M9.00001 11C10.1046 11 11 10.1046 11 9C11 7.89543 10.1046 7 9.00001 7C7.89544 7 7.00001 7.89543 7.00001 9C7.00001 10.1046 7.89544 11 9.00001 11Z"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"></path>
                                    </svg>
                                @else
                                    <svg viewBox="-4.8 -4.8 33.60 33.60" fill="none"
                                        xmlns="http://www.w3.org/2000/svg" class="m-auto">
                                        <path
                                            d="M11.65 6H12.8C13.9201 6 14.4802 6 14.908 6.21799C15.2843 6.40973 15.5903 6.71569 15.782 7.09202C16 7.51984 16 8.0799 16 9.2V10L18.5768 8.45392C19.3699 7.97803 19.7665 7.74009 20.0928 7.77051C20.3773 7.79703 20.6369 7.944 20.806 8.17433C21 8.43848 21 8.90095 21 9.8259V14.1741C21 14.679 21 15.0462 20.9684 15.3184M3 3L6.00005 6.00005M21 21L15.9819 15.9819M6.00005 6.00005C5.01167 6.00082 4.49359 6.01337 4.09202 6.21799C3.71569 6.40973 3.40973 6.71569 3.21799 7.09202C3 7.51984 3 8.07989 3 9.2V14.8C3 15.9201 3 16.4802 3.21799 16.908C3.40973 17.2843 3.71569 17.5903 4.09202 17.782C4.51984 18 5.07989 18 6.2 18H12.8C13.9201 18 14.4802 18 14.908 17.782C15.2843 17.5903 15.5903 17.2843 15.782 16.908C15.9049 16.6668 15.9585 16.3837 15.9819 15.9819M6.00005 6.00005L15.9819 15.9819"
                                            stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                            stroke-linejoin="round">
                                        </path>
                                    </svg>
                                @endif
                            </button>
                        </div>
                        <!-- Deskripsi Produk Lengkap -->
                        <div class="lg:px-0 px-2 py-10">
                            <div class="lg:p-10 rounded-xl overflow-hidden">
                                <article
                                    class="prose max-w-none dark:prose-invert prose-img:rounded-xl prose-pre:m-0 prose-pre:rounded-none">
                                    @markdown($product->description)
                                </article>
                            </div>
                        </div>
                        <div class="pt-10 lg:hidden"></div>
                    </div>

                    <div class="col-span-4">
                        <div class="lg:sticky lg:top-20">
                            <div
                                class="bg-white text-sm dark:bg-gray-900 shadow w-full p-5 rounded-xl mb-3 dark:text-gray-200 text-gray-800 animate-fade-in-left-bounce-2">
                                <div
                                    class="bg-white text-sm dark:bg-gray-900 shadow w-full p-5 rounded-xl mb-5 btn-gradient animate-idleY">
                                    <div class="mb-3 flex items-center gap-x-2">
                                        <h1 data-display-currency="USD"
                                            class="text-2xl font-bold text-white animate-popup-in">
                                            @if ($product->catalog == 'free')
                                                Free
                                            @else
                                                ${{ number_format($product->price, 2, ',', '.') }}
                                            @endif
                                        </h1>
                                        {{-- <div data-toggle-currency=""
                                            class="p-[3px] rounded bg-white text-primary-500 cursor-pointer">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-3.5 w-3.5" viewBox="0 0 24 24"
                                                stroke-width="2.5" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M4 12v-3a3 3 0 0 1 3 -3h13m-3 -3l3 3l-3 3"></path>
                                                <path d="M20 12v3a3 3 0 0 1 -3 3h-13m3 3l-3 -3l3 -3"></path>
                                            </svg>
                                        </div> --}}
                                    </div>
                                    <div class="flex">
                                        @if ($product->catalog == 'paid')
                                            <a target="_blank"
                                                href="https://t.me/{{ $webSettings->where('key', 'telegram')->first()->value }}?text=Hi, I want to buy your product.%0a**{{ route('products.show', $product->slug) }}**"
                                                class="bg-white dark:bg-slate-600 dark:hover:bg-slate-700 text-secondary-500 dark:text-white font-bold rounded-xl py-2 px-3 w-full mr-2 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1.5"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                                    <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                                    <path d="M17 17h-11v-14h-2"></path>
                                                    <path d="M6 5l14 1l-1 7h-13"></path>
                                                </svg>BUY NOW
                                            </a>
                                        @else
                                            <button data-product-id="{{ $product->id }}"
                                                data-link="{{ $product->download_url }}"
                                                class="countd bg-white dark:bg-slate-600 dark:hover:bg-slate-700 text-secondary-500 dark:text-white font-bold rounded-xl py-2 px-3 w-full mr-2 flex items-center justify-center">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1.5"
                                                    viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                        stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                                            d="M12 1.25C12.4142 1.25 12.75 1.58579 12.75 2V12.9726L14.4306 11.0119C14.7001 10.6974 15.1736 10.661 15.4881 10.9306C15.8026 11.2001 15.839 11.6736 15.5694 11.9881L12.5694 15.4881C12.427 15.6543 12.2189 15.75 12 15.75C11.7811 15.75 11.573 15.6543 11.4306 15.4881L8.43056 11.9881C8.16099 11.6736 8.19741 11.2001 8.51191 10.9306C8.8264 10.661 9.29988 10.6974 9.56944 11.0119L11.25 12.9726V2C11.25 1.58579 11.5858 1.25 12 1.25ZM6.99583 8.25196C7.41003 8.24966 7.74768 8.58357 7.74999 8.99778C7.7523 9.41199 7.41838 9.74964 7.00418 9.75194C5.91068 9.75803 5.1356 9.78643 4.54735 9.89448C3.98054 9.99859 3.65246 10.1658 3.40901 10.4092C3.13225 10.686 2.9518 11.0746 2.85315 11.8083C2.75159 12.5637 2.75 13.5648 2.75 15.0002V16.0002C2.75 17.4356 2.75159 18.4367 2.85315 19.1921C2.9518 19.9259 3.13225 20.3144 3.40901 20.5912C3.68577 20.868 4.07435 21.0484 4.80812 21.1471C5.56347 21.2486 6.56458 21.2502 8 21.2502H16C17.4354 21.2502 18.4365 21.2486 19.1919 21.1471C19.9257 21.0484 20.3142 20.868 20.591 20.5912C20.8678 20.3144 21.0482 19.9259 21.1469 19.1921C21.2484 18.4367 21.25 17.4356 21.25 16.0002V15.0002C21.25 13.5648 21.2484 12.5637 21.1469 11.8083C21.0482 11.0746 20.8678 10.686 20.591 10.4092C20.3475 10.1658 20.0195 9.99859 19.4527 9.89448C18.8644 9.78643 18.0893 9.75803 16.9958 9.75194C16.5816 9.74964 16.2477 9.41199 16.25 8.99778C16.2523 8.58357 16.59 8.24966 17.0042 8.25196C18.0857 8.25799 18.9871 8.28387 19.7236 8.41916C20.4816 8.55839 21.1267 8.82364 21.6517 9.34857C22.2536 9.95048 22.5125 10.7084 22.6335 11.6085C22.75 12.4754 22.75 13.5778 22.75 14.9453V16.0551C22.75 17.4227 22.75 18.525 22.6335 19.392C22.5125 20.2921 22.2536 21.0499 21.6517 21.6519C21.0497 22.2538 20.2919 22.5127 19.3918 22.6337C18.5248 22.7503 17.4225 22.7502 16.0549 22.7502H7.94513C6.57754 22.7502 5.47522 22.7503 4.60825 22.6337C3.70814 22.5127 2.95027 22.2538 2.34835 21.6519C1.74643 21.0499 1.48754 20.2921 1.36652 19.392C1.24996 18.525 1.24998 17.4227 1.25 16.0551V14.9453C1.24998 13.5778 1.24996 12.4754 1.36652 11.6085C1.48754 10.7084 1.74643 9.95048 2.34835 9.34857C2.87328 8.82363 3.51835 8.55839 4.27635 8.41916C5.01291 8.28387 5.9143 8.25798 6.99583 8.25196Z"
                                                            fill="#1C274C"></path>
                                                    </g>
                                                </svg> Download
                                            </button>
                                        @endif
                                        <a href="{{ $product->product_reff ?? '#' }}" target="_blank"
                                            class="bg-white dark:bg-slate-600 dark:hover:bg-slate-700 text-secondary-500 dark:text-white rounded-xl py-3 px-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 " viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M17 7l-10 10"></path>
                                                <path d="M8 7l9 0l0 9"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                                <div class="flex items-center mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-2" width="22" height="22"
                                        viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path
                                            d="M4 7a2 2 0 0 1 2 -2h12a2 2 0 0 1 2 2v12a2 2 0 0 1 -2 2h-12a2 2 0 0 1 -2 -2v-12z">
                                        </path>
                                        <path d="M16 3v4"></path>
                                        <path d="M8 3v4"></path>
                                        <path d="M4 11h16"></path>
                                        <path d="M11 15h1"></path>
                                        <path d="M12 15v3"></path>
                                    </svg> Published on {{ $product->created_at->format('d M Y') }}
                                </div>
                                <div class="flex items-center mb-3">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="mr-2" width="22" height="22"
                                        viewBox="0 0 24 24" stroke-width="2" stroke="currentColor" fill="none"
                                        stroke-linecap="round" stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path
                                            d="M18.918 8.174c2.56 4.982 .501 11.656 -5.38 12.626c-7.702 1.687 -12.84 -7.716 -7.054 -13.229c.309 -.305 1.161 -1.095 1.516 -1.349c0 .528 .27 3.475 1 3.167c3 0 4 -4.222 3.587 -7.389c2.7 1.411 4.987 3.376 6.331 6.174z">
                                        </path>
                                    </svg> Updated on {{ $product->updated_at->format('d M Y') }}
                                </div>
                                <div class="flex items-center mb-3">
                                    @if ($product->catalog == 'paid')
                                        <svg viewBox="0 0 18 18" fill="none" xmlns="http://www.w3.org/2000/svg"
                                            class="mr-2" width="22" height="22">
                                            <path
                                                d="M14.2521 12.7481C13.0145 12.7481 12.0077 13.755 12.0077 14.9925C12.0077 16.2301 13.0145 17.2369 14.2521 17.2369C15.4896 17.2369 16.4965 16.2301 16.4965 14.9925C16.4965 13.755 15.4896 12.7481 14.2521 12.7481ZM14.2521 15.8903C13.757 15.8903 13.3543 15.4876 13.3543 14.9925C13.3543 14.4974 13.757 14.0948 14.2521 14.0948C14.7472 14.0948 15.1498 14.4974 15.1498 14.9925C15.1498 15.4876 14.7472 15.8903 14.2521 15.8903Z"
                                                fill="currentColor"></path>
                                            <path
                                                d="M17.8569 4.07381C17.7294 3.91064 17.5339 3.81548 17.3268 3.81548H4.1562L3.5502 1.27999C3.47771 0.977014 3.2068 0.763123 2.89527 0.763123H0.673316C0.301431 0.763087 0 1.06452 0 1.4364C0 1.80829 0.301431 2.10972 0.673316 2.10972H2.36381L4.55209 11.266C4.62459 11.5692 4.8955 11.7828 5.20702 11.7828H15.6884C15.9979 11.7828 16.2677 11.5719 16.3419 11.2716L17.9804 4.65058C18.03 4.44952 17.9844 4.23697 17.8569 4.07381ZM15.1616 10.4362H5.73848L4.47802 5.16211H16.4665L15.1616 10.4362Z"
                                                fill="currentColor"></path>
                                            <path
                                                d="M6.10511 12.7481C4.86753 12.7481 3.86072 13.755 3.86072 14.9925C3.86072 16.2301 4.86756 17.2369 6.10511 17.2369C7.34265 17.2369 8.34949 16.2301 8.34949 14.9925C8.34949 13.755 7.34265 12.7481 6.10511 12.7481ZM6.10511 15.8903C5.61 15.8903 5.20735 15.4876 5.20735 14.9925C5.20735 14.4974 5.61 14.0948 6.10511 14.0948C6.60021 14.0948 7.00286 14.4974 7.00286 14.9925C7.00286 15.4876 6.60021 15.8903 6.10511 15.8903Z"
                                                fill="currentColor"></path>
                                        </svg>Sales {{ $product->sales }}
                                    @else
                                        <svg viewBox="0 0 26 26" fill="none" xmlns="http://www.w3.org/2000/svg"
                                            class="mr-2" width="22" height="22">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                            <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round">
                                            </g>
                                            <g id="SVGRepo_iconCarrier">
                                                <path d="M12 3V16M12 16L16 11.625M12 16L8 11.625" stroke="currentColor"
                                                    stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                                </path>
                                                <path
                                                    d="M15 21H9C6.17157 21 4.75736 21 3.87868 20.1213C3 19.2426 3 17.8284 3 15M21 15C21 17.8284 21 19.2426 20.1213 20.1213C19.8215 20.4211 19.4594 20.6186 19 20.7487"
                                                    stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                    stroke-linejoin="round"></path>
                                            </g>
                                        </svg> Downloads {{ $product->download_count }}
                                    @endif
                                </div>
                                <div>
                                    <div class="flex items-center mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="mr-2" width="22"
                                            height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                            stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                            <path
                                                d="M7.859 6h-2.834a2.025 2.025 0 0 0 -2.025 2.025v2.834c0 .537 .213 1.052 .593 1.432l6.116 6.116a2.025 2.025 0 0 0 2.864 0l2.834 -2.834a2.025 2.025 0 0 0 0 -2.864l-6.117 -6.116a2.025 2.025 0 0 0 -1.431 -.593z">
                                            </path>
                                            <path d="M17.573 18.407l2.834 -2.834a2.025 2.025 0 0 0 0 -2.864l-7.117 -7.116">
                                            </path>
                                            <path d="M6 9h-.01"></path>
                                        </svg> Fill in
                                    </div>
                                    <div class="flex flex-wrap">
                                        @foreach ($product->tags as $tag)
                                            <a href="{{ route('products.index') }}"
                                                class="badge-fillin mb-2 mr-1.5">{{ $tag->name }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                            <div
                                class="bg-white text-sm dark:bg-gray-900 shadow w-full p-5 rounded-xl mb-3 dark:text-gray-200 text-gray-800 animate-fade-in-left-bounce-3">
                                <div class="flex justify-between items-center">
                                    <div class="flex items-center">
                                        <div class="h-14 w-14 rounded-full overflow-hidden">
                                            <img class="object-cover object-center"
                                                src="{{ Storage::url(\App\Models\User::first()->avatar) }}"
                                                alt="{{ \App\Models\User::find(1)->name }}">
                                        </div>
                                        <div class="ml-2">
                                            <div class="font-bold">{{ \App\Models\User::first()->name }}</div>
                                            <div class="text-[12px]">~ Author</div>
                                        </div>
                                    </div>
                                    <div>
                                        <a href="{{ route('profile', \App\Models\User::first()->name)}}" class="dark:text-white">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6" viewBox="0 0 24 24"
                                                stroke-width="2" stroke="currentColor" fill="none"
                                                stroke-linecap="round" stroke-linejoin="round">
                                                <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                <path d="M5 12l14 0"></path>
                                                <path d="M15 16l4 -4"></path>
                                                <path d="M15 8l4 4"></path>
                                            </svg>
                                        </a>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div x-data x-init="$store.navbarMobile.init()">
                <div x-bind:class="$store.navbarMobile.open ? 'duration-300 translate-y-0' : 'duration-500 translate-y-26'"
                    class="fixed w-full bottom-0 lg:hidden block bg-white dark:bg-gray-900 shadow rounded p-3 transition-transform transform animate-footer-product">
                    <div class="flex justify-center -mt-1">
                        <div @click="$store.navbarMobile.toggle()"
                            class="cursor-pointer animate-pulse bg-gray-300 dark:bg-gray-600 py-[0.140rem] px-5 rounded-full">
                        </div>
                    </div>
                    <div class="mt-3 px-3">
                        <div class="flex items-center mb-3 gap-x-2">
                            <h1 class="text-2xl font-bold dark:text-white text-gray-700">
                                @if ($product->catalog == 'free')
                                    Free
                                @else
                                    ${{ number_format($product->price, 2, ',', '.') }}
                                @endif
                            </h1>
                            {{-- <div class="p-[3px] rounded bg-primary-500 text-white">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-3 w-3" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                            <path d="M4 12v-3a3 3 0 0 1 3 -3h13m-3 -3l3 3l-3 3"></path>
                            <path d="M20 12v3a3 3 0 0 1 -3 3h-13m3 3l-3 -3l3 -3"></path>
                        </svg>
                    </div> --}}
                        </div>
                        <div class="flex">
                            <a href="{{ $product->product_reff ?? '#' }}"
                                class="bg-gray-200 dark:bg-slate-600 dark:hover:bg-slate-700 text-gray-700 dark:text-white rounded-xl p-3 mr-2">
                                <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 24 24"
                                    stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                    stroke-linejoin="round">
                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                    <path d="M17 7l-10 10"></path>
                                    <path d="M8 7l9 0l0 9"></path>
                                </svg>
                            </a>
                            @if ($product->catalog == 'paid')
                                <a target="_blank"
                                    href="https://t.me/{{ $webSettings->where('key', 'telegram')->first()->value }}?text=Hi, I want to buy your product.%0a**{{ route('products.show', $product->slug) }}**"
                                    class="bg-gradient-to-br from-primary-400 via-primary-500 to-secondary-600  text-white rounded-xl font-semibold py-2 px-3 w-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1.5" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                        <path d="M6 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                        <path d="M17 19m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                        <path d="M17 17h-11v-14h-2"></path>
                                        <path d="M6 5l14 1l-1 7h-13"></path>
                                    </svg> Buy Now!
                                </a>
                            @else
                                <button data-product-id="{{ $product->id }}"
                                    data-link="{{ $product->download_url }}"
                                    class="countd bg-gradient-to-br from-primary-400 via-primary-500 to-secondary-600  text-white rounded-xl font-semibold py-2 px-3 w-full flex items-center justify-center">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5 mr-1.5" viewBox="0 0 24 24"
                                        stroke-width="2" stroke="currentColor" fill="none" stroke-linecap="round"
                                        stroke-linejoin="round">
                                        <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                        <g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g>
                                        <g id="SVGRepo_iconCarrier">
                                            <path fill-rule="evenodd" clip-rule="evenodd"
                                                d="M12 1.25C12.4142 1.25 12.75 1.58579 12.75 2V12.9726L14.4306 11.0119C14.7001 10.6974 15.1736 10.661 15.4881 10.9306C15.8026 11.2001 15.839 11.6736 15.5694 11.9881L12.5694 15.4881C12.427 15.6543 12.2189 15.75 12 15.75C11.7811 15.75 11.573 15.6543 11.4306 15.4881L8.43056 11.9881C8.16099 11.6736 8.19741 11.2001 8.51191 10.9306C8.8264 10.661 9.29988 10.6974 9.56944 11.0119L11.25 12.9726V2C11.25 1.58579 11.5858 1.25 12 1.25ZM6.99583 8.25196C7.41003 8.24966 7.74768 8.58357 7.74999 8.99778C7.7523 9.41199 7.41838 9.74964 7.00418 9.75194C5.91068 9.75803 5.1356 9.78643 4.54735 9.89448C3.98054 9.99859 3.65246 10.1658 3.40901 10.4092C3.13225 10.686 2.9518 11.0746 2.85315 11.8083C2.75159 12.5637 2.75 13.5648 2.75 15.0002V16.0002C2.75 17.4356 2.75159 18.4367 2.85315 19.1921C2.9518 19.9259 3.13225 20.3144 3.40901 20.5912C3.68577 20.868 4.07435 21.0484 4.80812 21.1471C5.56347 21.2486 6.56458 21.2502 8 21.2502H16C17.4354 21.2502 18.4365 21.2486 19.1919 21.1471C19.9257 21.0484 20.3142 20.868 20.591 20.5912C20.8678 20.3144 21.0482 19.9259 21.1469 19.1921C21.2484 18.4367 21.25 17.4356 21.25 16.0002V15.0002C21.25 13.5648 21.2484 12.5637 21.1469 11.8083C21.0482 11.0746 20.8678 10.686 20.591 10.4092C20.3475 10.1658 20.0195 9.99859 19.4527 9.89448C18.8644 9.78643 18.0893 9.75803 16.9958 9.75194C16.5816 9.74964 16.2477 9.41199 16.25 8.99778C16.2523 8.58357 16.59 8.24966 17.0042 8.25196C18.0857 8.25799 18.9871 8.28387 19.7236 8.41916C20.4816 8.55839 21.1267 8.82364 21.6517 9.34857C22.2536 9.95048 22.5125 10.7084 22.6335 11.6085C22.75 12.4754 22.75 13.5778 22.75 14.9453V16.0551C22.75 17.4227 22.75 18.525 22.6335 19.392C22.5125 20.2921 22.2536 21.0499 21.6517 21.6519C21.0497 22.2538 20.2919 22.5127 19.3918 22.6337C18.5248 22.7503 17.4225 22.7502 16.0549 22.7502H7.94513C6.57754 22.7502 5.47522 22.7503 4.60825 22.6337C3.70814 22.5127 2.95027 22.2538 2.34835 21.6519C1.74643 21.0499 1.48754 20.2921 1.36652 19.392C1.24996 18.525 1.24998 17.4227 1.25 16.0551V14.9453C1.24998 13.5778 1.24996 12.4754 1.36652 11.6085C1.48754 10.7084 1.74643 9.95048 2.34835 9.34857C2.87328 8.82363 3.51835 8.55839 4.27635 8.41916C5.01291 8.28387 5.9143 8.25798 6.99583 8.25196Z"
                                                fill="#1C274C"></path>
                                        </g>
                                    </svg> Download
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div x-show="imgOpen" class="fixed inset-0 z-30 bg-transparent backdrop-blur-2xl bg-opacity-25" @keydown.escape="imgOpen = false">
            <div class="flex items-center justify-center h-full overflow-auto">
                <img :src="imgOpenSrc" class="max-w-full max-h-full m-auto" alt="" @click.outside="imgOpen = false">
                <button type="button" class="absolute top-4 right-4 inline-flex items-center justify-center rounded-full text-sm border-secondary-300 text-primary-500 bg-secondary-300/20 backdrop-blur-2xl font-medium dark:border-slate-500 dark:text-white border h-10 px-4 py-2" @click="imgOpen = false">
                    Close
                </button>
            </div>
        </div>
    </main>
    @push('scripts')
        <script>
            document.addEventListener('alpine:init', () => {
                Alpine.store('navbarMobile', {
                    open: true,
                    lastScrollY: window.scrollY,

                    toggle() {
                        this.open = !this.open;
                    },

                    init() {
                        const checkBreakpoint = () => {
                            if (window.innerWidth < 1024) {
                                this.open = false;
                            } else {
                                this.open = true;
                            }
                        };

                        const handleScroll = () => {
                            const scrollTop = window.scrollY;
                            const scrollHeight = document.documentElement.scrollHeight;
                            const clientHeight = window.innerHeight;
                            const scrolledPercentage = (scrollTop + clientHeight) / scrollHeight;

                            const atBottom = scrolledPercentage >= 0.80;
                            const scrollingUp = scrollTop < this.lastScrollY;

                            // Jika mendekati bawah, sembunyikan
                            if (atBottom) {
                                this.open = false;
                            }

                            // Jika scroll ke atas dan sebelumnya ditutup karena scroll ke bawah
                            if (scrollingUp && !this.open && !atBottom) {
                                this.open = true;
                            }

                            this.lastScrollY = scrollTop;
                        };

                        checkBreakpoint();

                        window.addEventListener('resize', checkBreakpoint);
                        window.addEventListener('scroll', handleScroll);
                    },
                });
            });

            document.addEventListener('DOMContentLoaded', () => {
                const articleImages = document.querySelectorAll('article img');
                articleImages.forEach(img => {
                    img.style.cursor = 'pointer';
                    img.addEventListener('click', () => {
                        // Menggunakan Alpine.data() untuk mengakses data yang didefinisikan di x-data
                        const mainEl = document.querySelector('main');
                        const imgData = Alpine.$data(mainEl);
                        imgData.imgOpen = true;
                        imgData.imgOpenSrc = img.src;
                    });
                });
            });
        </script>
    @endpush
@endsection
