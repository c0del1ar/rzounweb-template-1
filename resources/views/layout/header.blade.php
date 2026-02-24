@push('scripts')
    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.store('navbarSlide', {
                open: false, // awalnya tertutup

                toggle() {
                    this.open = !this.open;
                },
            });
        });
    </script>
@endpush

<header id="navbar"
    class="fixed top-0 z-10 w-full flex-none transition-colors duration-500 lg:z-10 lg:border-b lg:border-slate-900/10 dark:lg:border-slate-500/10 border-none backdrop-blur">
    <div class="mx-auto lg:max-w-screen-2xl">
        <div class="py-3 border-b border-slate-900/10 lg:px-8 lg:border-0 dark:border-slate-300/10 mx-4 lg:mx-0">
            <div class="relative flex items-center">
                <a class="mr-3 flex-none w-[2.0625rem] overflow-hidden md:w-auto" href="{{ url('/') }}">
                    <span class="sr-only">{{ $webSettings->where('key', 'site_title')->first()->value }}
                        Logo</span>
                    <img src="{{ \App\Http\Controllers\CoreController::getImageUrl($webSettings->where('key', 'site_logo')->first()->value) }}"
                        class="h-9" alt="">
                </a>
                <button data-quick-access="click"
                    class="ml-3 text-xs leading-5 font-medium text-primary-600 dark:text-primary-400 bg-primary-400/10 rounded-full py-1 px-3 flex items-center hover:bg-primary-400/20">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24" stroke-width="2"
                        stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
                        <path d="M14 4m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
                        <path d="M4 14m0 1a1 1 0 0 1 1 -1h4a1 1 0 0 1 1 1v4a1 1 0 0 1 -1 1h-4a1 1 0 0 1 -1 -1z"></path>
                        <path d="M14 17h6m-3 -3v6"></path>
                    </svg>
                    <div class="flex xl:flex md:hidden lg:hidden items-center">
                        <span class="mt-[1.2px] ml-2 ">Quick Center</span>
                        <svg width="3" height="6"
                            class="ml-3 mt-[2px] overflow-visible block text-primary-300 dark:text-primary-400"
                            aria-hidden="true">
                            <path d="M0 0L3 3L0 6" fill="none" stroke="currentColor" stroke-width="1.5"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </button>
                <div class="relative hidden md:flex items-center ml-auto">
                    <nav class="text-[13px] leading-6 font-semibold text-slate-600 dark:text-slate-200">
                        <ul class="flex space-x-7">
                            <li><a class="hover:text-primary-500 dark:hover:text-primary-400"
                                    href="{{ url('/') }}">Home</a></li>
                            <li><a class="hover:text-primary-500 dark:hover:text-primary-400"
                                    href="{{ route('products.index') }}">Products</a></li>
                            <li class="relative" x-data="{ dropdown: false }">
                                <a href="javascript:void(0)" x-on:click="dropdown =! dropdown"
                                    class="group inline-flex items-center hover:text-primary-500 dark:hover:text-primary-400">
                                    <span>Blog</span>
                                    <svg x-bind:class="dropdown ? 'animate-bounce -mb-2' : ''"
                                        class="transition-transform text-gray-400 ml-1 -mr-3 h-4 w-4 group-hover:text-primary-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                        aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </a>
                                <div x-show="dropdown" @click.outside="dropdown = false" x-transition=""
                                    class="absolute left-[-500%] z-10 mt-3 w-screen max-w-max transition-all transform"
                                    style="display: none;">
                                    <div
                                        class="w-screen max-w-md flex-auto overflow-hidden rounded-3xl bg-white dark:bg-slate-900 text-sm leading-6 shadow-lg ring-1 ring-slate-900/5 dark:ring-slate-100/5">
                                        <div class="p-4">
                                            <div
                                                class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-slate-50 dark:hover:bg-slate-800">
                                                <div
                                                    class="mt-1 flex h-11 w-11 group-hover:shadow transition flex-none items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-800 dark:group-hover:bg-slate-700 group-hover:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="h-5 w-5 text-slate-600 dark:text-slate-300 group-hover:text-primary-400 dark:group-hover:text-primary-400 stroke-[1.5]"
                                                        aria-hidden="true">
                                                        <path
                                                            d="M4 4m0 1a1 1 0 0 1 1 -1h14a1 1 0 0 1 1 1v14a1 1 0 0 1 -1 1h-14a1 1 0 0 1 -1 -1z">
                                                        </path>
                                                        <path d="M12 7v5l3 3"></path>
                                                        <path d="M4 12h1"></path>
                                                        <path d="M19 12h1"></path>
                                                        <path d="M12 19v1"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <a href="{{ route('blogs.index') }}"
                                                        class="font-semibold text-slate-900 dark:text-slate-100 focus:outline-none">Latest<span
                                                            class="absolute inset-0"></span></a>
                                                    <p class="mt-1 text-slate-600 dark:text-slate-400">The latest
                                                        article published</p>
                                                </div>
                                            </div>
                                            <div
                                                class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-slate-50 dark:hover:bg-slate-800">
                                                <div
                                                    class="mt-1 flex h-11 w-11 group-hover:shadow transition flex-none items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-800 dark:group-hover:bg-slate-700 group-hover:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="h-5 w-5 text-slate-600 dark:text-slate-300 group-hover:text-primary-400 dark:group-hover:text-primary-400 stroke-[1.5]"
                                                        aria-hidden="true">
                                                        <path
                                                            d="M12 12c2 -2.96 0 -7 -1 -8c0 3.038 -1.773 4.741 -3 6c-1.226 1.26 -2 3.24 -2 5a6 6 0 1 0 12 0c0 -1.532 -1.056 -3.94 -2 -5c-1.786 3 -2.791 3 -4 2z">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div><a href="{{ route('blogs.index_b', 'popular') }}"
                                                        class="font-semibold text-slate-900 dark:text-slate-100 focus:outline-none">Popular<span
                                                            class="absolute inset-0"></span></a>
                                                    <p class="mt-1 text-slate-600 dark:text-slate-400">The most popular
                                                        articles all the time</p>
                                                </div>
                                            </div>
                                            <div
                                                class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-slate-50 dark:hover:bg-slate-800">
                                                <div
                                                    class="mt-1 flex h-11 w-11 group-hover:shadow transition flex-none items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-800 dark:group-hover:bg-slate-700 group-hover:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="h-5 w-5 text-slate-600 dark:text-slate-300 group-hover:text-primary-400 dark:group-hover:text-primary-400 stroke-[1.5]"
                                                        aria-hidden="true">
                                                        <path
                                                            d="M19.5 12.572l-7.5 7.428l-7.5 -7.428a5 5 0 1 1 7.5 -6.566a5 5 0 1 1 7.5 6.572">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <a href="{{ route('blogs.index_b', 'trending') }}"
                                                        class="font-semibold text-slate-900 dark:text-slate-100 focus:outline-none">Trending<span
                                                            class="absolute inset-0"></span></a>
                                                    <p class="mt-1 text-slate-600 dark:text-slate-400">The most
                                                        trending article in the last 7 days</p>
                                                </div>
                                            </div>
                                            <div
                                                class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-slate-50 dark:hover:bg-slate-800">
                                                <div
                                                    class="mt-1 flex h-11 w-11 group-hover:shadow transition flex-none items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-800 dark:group-hover:bg-slate-700 group-hover:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg" width="24"
                                                        height="24" viewBox="0 0 24 24" fill="none"
                                                        stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                                        stroke-linejoin="round"
                                                        class="h-5 w-5 text-slate-600 dark:text-slate-300 group-hover:text-primary-600 dark:group-hover:text-primary-400 stroke-[1.5]"
                                                        aria-hidden="true">
                                                        <path d="M3 12a9 9 0 1 0 18 0a9 9 0 0 0 -18 0"></path>
                                                        <path d="M12 7v5l3 3"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <a href="{{ route('blogs.index_b', 'mostpopular') }}"
                                                        class="font-semibold text-slate-900 dark:text-slate-100 focus:outline-none">Popular
                                                        this month<span class="absolute inset-0"></span></a>
                                                    <p class="mt-1 text-slate-600 dark:text-slate-400">Most viewed
                                                        articles this month</p>
                                                </div>
                                            </div>
                                        </div>
                                        <div class="bg-slate-50 dark:bg-slate-800/50 p-8">
                                            <div class="flex justify-between">
                                                <h3
                                                    class="text-sm font-semibold leading-6 text-slate-500 dark:text-slate-400">
                                                    Recent posts</h3><a href="{{ route('blogs.index') }}"
                                                    class="focus:outline-none text-sm font-semibold leading-6 text-primary-400 dark:text-primary-400">See
                                                    all <span aria-hidden="true">→</span></a>
                                            </div>
                                            <ul role="list" class="mt-6 space-y-6">
                                                @foreach (\App\Models\Blog::published()->latest()->limit(3)->get() as $blog)
                                                    <li class="relative"><time
                                                            datetime="{{ $blog->published_at->format('Y-m-d') }}"
                                                            class="block text-xs leading-6 text-slate-600 dark:text-slate-400">{{ $blog->published_at->format('M d, Y') }}</time><a
                                                            href="{{ route('blogs.show', $blog->slug) }}"
                                                            class="focus:outline-none block truncate text-sm font-semibold leading-6 text-slate-900 dark:text-slate-100">{{ $blog->title }}<span
                                                                class="absolute inset-0"></span></a></li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </div>
                                </div>
                            </li>
                            <li class="relative">
                                <div
                                    class="absolute p-[3px] top-[0.3rem] right-[-2px] animate-ping dark:bg-primary-50 bg-primary-600 rounded-full inline-block">
                                </div>
                                <a class="hover:text-primary-500 dark:hover:text-primary-400"
                                    href="{{ route('apihub') }}">API Hub</a>
                            </li>
                            <li class="relative" x-data="{ dropdown: false }">
                                <a x-on:click="dropdown =! dropdown"
                                    class="group inline-flex items-center hover:text-primary-500 dark:hover:text-primary-400"
                                    href="javascript:void(0)">
                                    Pages
                                    <svg x-bind:class="dropdown ? 'animate-bounce -mb-2' : ''"
                                        class="transition-transform text-gray-400 ml-1 -mr-3 h-4 w-4 group-hover:text-primary-400"
                                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor"
                                        aria-hidden="true">
                                        <path fill-rule="evenodd"
                                            d="M5.23 7.21a.75.75 0 011.06.02L10 11.168l3.71-3.938a.75.75 0 111.08 1.04l-4.25 4.5a.75.75 0 01-1.08 0l-4.25-4.5a.75.75 0 01.02-1.06z"
                                            clip-rule="evenodd"></path>
                                    </svg>
                                </a>

                                <div
                                    class="absolute left-0 z-10 mt-3 w-screen max-w-md -translate-x-1/2 transform px-2 sm:px-0">
                                    <div x-show="dropdown" @click.outside="dropdown = false" x-transition=""
                                        style="display: none"
                                        class="w-screen max-w-md flex-auto overflow-hidden rounded-3xl bg-white dark:bg-slate-900 text-sm leading-6 shadow-lg ring-1 ring-slate-900/5 dark:ring-slate-100/5">
                                        <div class="p-4">
                                            <a href="{{ route('pricing') }}"
                                                class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-slate-50 dark:hover:bg-slate-800">
                                                <div
                                                    class="mt-1 flex h-11 w-11 group-hover:shadow transition flex-none items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-800 dark:group-hover:bg-slate-700 group-hover:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-slate-600 dark:text-slate-300 group-hover:text-primary-400 dark:group-hover:text-primary-400 stroke-[1.5]"
                                                        viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor"
                                                        fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path
                                                            d="M10 13l2.5 0c2.5 0 5 -2.5 5 -5c0 -3 -1.9 -5 -5 -5h-5.5c-.5 0 -1 .5 -1 1l-2 14c0 .5 .5 1 1 1h2.8l1.2 -5c.1 -.6 .4 -1 1 -1zm7.5 -5.8c1.7 1 2.5 2.8 2.5 4.8c0 2.5 -2.5 4.5 -5 4.5h-2.6l-.6 3.6a1 1 0 0 1 -1 .8l-2.7 0a.5 .5 0 0 1 -.5 -.6l.2 -1.4">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p
                                                        class="font-semibold text-slate-900 dark:text-slate-100 focus:outline-none">
                                                        Pricing</p>
                                                    <p
                                                        class="mt-1 text-slate-600 dark:text-slate-400 text-sm font-normal">
                                                        Flexible and customized service packages according to your
                                                        needs.</p>
                                                </div>
                                            </a>
                                            {{-- <a href="{{ route('testimonis.index') }}"
                                                class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-slate-50 dark:hover:bg-slate-800">
                                                <div
                                                    class="mt-1 flex h-11 w-11 group-hover:shadow transition flex-none items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-800 dark:group-hover:bg-slate-700 group-hover:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-slate-600 dark:text-slate-300 group-hover:text-primary-400 dark:group-hover:text-primary-400 stroke-[1.5]"
                                                        viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor"
                                                        fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path
                                                            d="M5.36655 10.2421C4.28985 8.4221 3.75151 7.51211 4.11106 6.78804C4.4706 6.06397 5.48992 6.00535 7.52857 5.88812L8.05599 5.85779C8.63531 5.82448 8.92497 5.80782 9.17756 5.67305C9.43014 5.53828 9.61705 5.30066 9.99088 4.82542L10.3312 4.39274C11.6467 2.72034 12.3045 1.88413 13.0606 2.01293C13.8167 2.14173 14.1705 3.15023 14.8779 5.16723M5.80455 13.5087C5.25206 15.5982 4.97582 16.6429 5.50972 17.2192C6.04363 17.7955 7.0341 17.5217 9.01504 16.9741L9.99088 16.5M17.048 7.50967C18.9378 8.29605 19.8826 8.68925 19.9904 9.49292C20.0823 10.1786 19.513 10.7756 18.3493 11.7831"
                                                            stroke="currentColor" stroke-width="1.5"
                                                            stroke-linecap="round"></path>
                                                        <path
                                                            d="M16.2387 19.57C17.7244 19.9565 18.4673 20.1498 18.8677 19.743C19.2681 19.3362 19.061 18.5987 18.6466 17.1238L18.5394 16.7422C18.4216 16.3231 18.3628 16.1135 18.3924 15.9057C18.422 15.6979 18.5367 15.5154 18.7662 15.1503L18.9751 14.818C19.7826 13.5332 20.1864 12.8909 19.9167 12.3798C19.647 11.8687 18.8826 11.8273 17.3536 11.7446L16.958 11.7231C16.5235 11.6996 16.3063 11.6879 16.1168 11.5927C15.9274 11.4976 15.7872 11.3299 15.5068 10.9944L15.2516 10.689C14.265 9.50847 13.7716 8.91821 13.2045 9.00913C12.6375 9.10004 12.3722 9.81193 11.8416 11.2357L11.7043 11.604C11.5535 12.0086 11.4781 12.2109 11.3314 12.3599C11.1848 12.509 10.9834 12.5878 10.5806 12.7456L10.214 12.8892C8.79667 13.4443 8.08803 13.7218 8.00721 14.2891C7.92639 14.8564 8.52692 15.3378 9.72797 16.3004L10.0387 16.5495C10.38 16.8231 10.5507 16.9599 10.6494 17.1471C10.7482 17.3343 10.7639 17.5508 10.7954 17.9837L10.824 18.3779C10.9347 19.9015 10.9901 20.6633 11.5072 20.923C12.0244 21.1827 12.6608 20.7683 13.9337 19.9395"
                                                            stroke="currentColor" stroke-width="1.5"
                                                            stroke-linecap="round"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p
                                                        class="font-semibold text-slate-900 dark:text-slate-100 focus:outline-none">
                                                        Proofs &amp; Vouches</p>
                                                    <p
                                                        class="mt-1 text-slate-600 dark:text-slate-400 text-sm font-normal">
                                                        Our client's satisfaction is our top priority, and we are proud
                                                        to have earned their trust and respect. Here are some of the
                                                        testimonials and proofs from our clients that showcase our
                                                        commitment to excellence.</p>
                                                </div>
                                            </a> --}}
                                            <a href="https://t.me/{{ $webSettings->where('key', 'telegram_channel')->first()->value }}"
                                                class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-slate-50 dark:hover:bg-slate-800">
                                                <div
                                                    class="mt-1 flex h-11 w-11 group-hover:shadow transition flex-none items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-800 dark:group-hover:bg-slate-700 group-hover:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-slate-600 dark:text-slate-300 group-hover:text-primary-400 dark:group-hover:text-primary-400 stroke-[1.5]"
                                                        viewBox="0 0 24 24" stroke-width="3" stroke="currentColor"
                                                        fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path d="M3 21l1.65 -3.8a9 9 0 1 1 3.4 2.9l-5.05 .9"></path>
                                                        <path
                                                            d="M9 10a.5 .5 0 0 0 1 0v-1a.5 .5 0 0 0 -1 0v1a5 5 0 0 0 5 5h1a.5 .5 0 0 0 0 -1h-1a.5 .5 0 0 0 0 1">
                                                        </path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p
                                                        class="font-semibold text-slate-900 dark:text-slate-100 focus:outline-none">
                                                        Telegram Channel</p>
                                                    <p
                                                        class="mt-1 text-slate-600 dark:text-slate-400 text-sm font-normal">
                                                        Join our Telegram channel to stay up-to-date with the latest
                                                        news and updates.</p>
                                                </div>
                                            </a>
                                            <a href="{{ route('profile', \App\Models\User::first()->name) }}"
                                                class="group relative flex gap-x-6 rounded-lg p-4 hover:bg-slate-50 dark:hover:bg-slate-800">
                                                <div
                                                    class="mt-1 flex h-11 w-11 group-hover:shadow transition flex-none items-center justify-center rounded-lg bg-slate-50 dark:bg-slate-800 dark:group-hover:bg-slate-700 group-hover:bg-white">
                                                    <svg xmlns="http://www.w3.org/2000/svg"
                                                        class="h-5 w-5 text-slate-600 dark:text-slate-300 group-hover:text-primary-400 dark:group-hover:text-primary-400 stroke-[1.5]"
                                                        viewBox="0 0 24 24" stroke-width="1.25" stroke="currentColor"
                                                        fill="none" stroke-linecap="round"
                                                        stroke-linejoin="round">
                                                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                        <path
                                                            d="M20 6v12a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2z">
                                                        </path>
                                                        <path d="M10 16h6"></path>
                                                        <path d="M13 11m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                                        <path d="M4 8h3"></path>
                                                        <path d="M4 12h3"></path>
                                                        <path d="M4 16h3"></path>
                                                    </svg>
                                                </div>
                                                <div>
                                                    <p
                                                        class="font-semibold text-slate-900 dark:text-slate-100 focus:outline-none">
                                                        Contact</p>
                                                    <p
                                                        class="mt-1 text-slate-600 dark:text-slate-400 text-sm font-normal">
                                                        Text us if you get a problem. We will respond as soon as
                                                        possible.</p>
                                                </div>
                                            </a>
                                        </div>
                                        <div class="bg-slate-50 dark:bg-slate-800 p-5 sm:p-8">
                                            <a href="{{ route('apihub') }}"
                                                class="-m-3 flow-root rounded-md p-3 transition duration-150 ease-in-out">
                                                <span class="flex items-center">
                                                    <span class="text-base text-gray-900 dark:text-slate-50">API Hub</span>
                                                    <span
                                                        class="ml-3 inline-flex items-center rounded-full bg-primary-100 dark:bg-primary-600/50 px-3 py-0.5 text-xs font-medium leading-5 text-primary-600 dark:text-primary-50">Updated</span>
                                                </span>
                                                <span class="mt-1 block text-xs text-slate-500 dark:text-slate-400">
                                                    Discover the latest APIs offered, featuring advanced integrations and up-to-date documentation for developers. Join now to explore innovative tools and stay ahead in your projects.
                                                </span>
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            </li>
                        </ul>
                    </nav>
                    <!-- profile -->
                    <div class="border-l border-slate-300 ml-6 pl-4 dark:border-slate-600">
                        <div class="flex space-x-5">
                            <div class="flex items-center gap-x-2">
                                <button type="button"
                                    onclick="window.dispatchEvent(new CustomEvent('open-modal-search'));"
                                    class="w-8 h-8 flex items-center justify-center hover:text-slate-600 dark:text-slate-400 dark:hover:text-slate-300">
                                    <span class="sr-only">Search</span>
                                    <svg width="25" height="25" fill="none" stroke="currentColor"
                                        stroke-width="1.2" stroke-linecap="round" stroke-linejoin="round"
                                        aria-hidden="true">
                                        <path d="m19 19-3.5-3.5"></path>
                                        <circle cx="11" cy="11" r="6"></circle>
                                    </svg>
                                </button>
                                <div class="relative">
                                    <button data-switch-theme=""
                                        class="grid h-8 w-8 place-content-center rounded-full focus:outline-none hover:text-slate-600 dark:text-slate-400 dark:hover:text-slate-300"
                                        type="button">
                                        <span class="sr-only">Switch Dark or Light Mode</span>
                                        <svg data-active-theme="dark" xmlns="http://www.w3.org/2000/svg"
                                            class="hidden animate-popup-in" width="20" height="20"
                                            viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path
                                                d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z">
                                            </path>
                                        </svg>
                                        <svg data-active-theme="light" xmlns="http://www.w3.org/2000/svg"
                                            class="animate-popup-in" width="20" height="20"
                                            viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                            fill="none" stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M14.828 14.828a4 4 0 1 0 -5.656 -5.656a4 4 0 0 0 5.656 5.656z">
                                            </path>
                                            <path d="M6.343 17.657l-1.414 1.414"></path>
                                            <path d="M6.343 6.343l-1.414 -1.414"></path>
                                            <path d="M17.657 6.343l1.414 -1.414"></path>
                                            <path d="M17.657 17.657l1.414 1.414"></path>
                                            <path d="M4 12h-2"></path>
                                            <path d="M12 4v-2"></path>
                                            <path d="M20 12h2"></path>
                                            <path d="M12 20v2"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                            <a class="inline-flex items-center justify-center text-sm font-medium bg-slate-900 dark:btn-gradient text-slate-50 h-9 rounded-full px-4"
                                href="#">Login</a>
                        </div>
                    </div>
                </div>
                <button type="button" onclick="window.dispatchEvent(new CustomEvent('open-modal-search'));"
                    class="ml-auto text-slate-500 w-8 h-8 -my-1 flex items-center justify-center hover:text-slate-600 md:hidden dark:text-slate-400 dark:hover:text-slate-300">
                    <span class="sr-only">Search</span>
                    <svg width="24" height="24" fill="none" stroke="currentColor" stroke-width="2"
                        stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="m19 19-3.5-3.5"></path>
                        <circle cx="11" cy="11" r="6"></circle>
                    </svg>
                </button>
            </div>
        </div>
    </div>
</header>

<div x-show="$store.navbarSlide.open" class="relative z-50"
    aria-labelledby="slide-over-title" role="dialog" aria-modal="true" style="display: none">
    <div x-show="$store.navbarSlide.open" x-transition.opacity=""
        class="fixed inset-0 bg-white dark:bg-slate-900/25 backdrop-blur-sm bg-opacity-75 transition-opacity"
        style="display: none;"></div>
    <div class="fixed inset-0 overflow-hidden">
        <div class="absolute inset-0 overflow-hidden">
            <div class="pointer-events-none fixed inset-y-0 left-0 flex max-w-full pr-10">
                <div class="pointer-events-auto w-screen max-w-md">
                    <div class="flex h-full flex-col bg-white dark:bg-slate-900 py-3 shadow-xl animate-fade-in-left-bounce"
                        x-show="$store.navbarSlide.open" @click.outside="$store.navbarSlide.open = false"
                        x-transition:leave="transition ease-in duration-300"
                        x-transition:leave-start="transform translate-x-0"
                        x-transition:leave-end="transform translate-x-[-100%]" style="display: none;">
                        <div class="px-4 sm:px-6">
                            <div class="flex items-start justify-between">
                                <img class="h-10"
                                    src="{{ \App\Http\Controllers\CoreController::getImageUrl($webSettings->where('key', 'site_logo')->first()->value) }}"
                                    alt="{{ $webSettings->where('key', 'site_title')->first()->value }} - @yield('title')">
                                <div class="ml-3 flex h-7 items-center">
                                    <button type="button" x-on:click="$store.navbarSlide.open = false"
                                        class="rounded-lg p-1 bg-slate-100 dark:bg-slate-800 text-slate-800 dark:text-slate-400">
                                        <span class="sr-only">Close panel</span>
                                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24"
                                            class="h-4 w-4">
                                            <path stroke="currentColor" stroke-linecap="round" stroke-width="2"
                                                d="m7.75 7.75 8.5 8.5m0-8.5-8.5 8.5"></path>
                                        </svg>
                                    </button>
                                </div>
                            </div>
                        </div>
                        <div class="flex flex-1 flex-col mt-6 px-4 sm:px-6 overflow-y-scroll">
                            <div class="dark:text-white">
                                <ul class="space-y-1">
                                    <li class="-mx-2 text-xs">
                                        <a class="group block w-full text-left focus:outline-none"
                                            href="{{ route('index') }}">
                                            <div
                                                class="inline-flex w-auto items-center justify-start rounded-xl py-2 pr-4 text-left font-medium duration-200 group-hover:bg-muted pl-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3"
                                                    viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path
                                                        d="M19.072 21h-14.144a1.928 1.928 0 0 1 -1.928 -1.928v-6.857c0 -.512 .203 -1 .566 -1.365l7.07 -7.063a1.928 1.928 0 0 1 2.727 0l7.071 7.063c.363 .362 .566 .853 .566 1.365v6.857a1.928 1.928 0 0 1 -1.928 1.928z">
                                                    </path>
                                                    <path d="M7 13v4h10v-4l-5 -5"></path>
                                                    <path d="M14.8 5.2l-11.8 11.8"></path>
                                                    <path d="M7 17v4"></path>
                                                    <path d="M17 17v4"></path>
                                                </svg>
                                                <span>Home</span>
                                            </div>
                                        </a>
                                        <a class="group block w-full text-left focus:outline-none"
                                            href="{{ route('blogs.index') }}">
                                            <div
                                                class="inline-flex w-auto items-center justify-start rounded-xl py-2 pr-4 text-left font-medium duration-200 group-hover:bg-muted pl-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3"
                                                    viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path
                                                        d="M8 21h8a5 5 0 0 0 5 -5v-3a3 3 0 0 0 -3 -3h-1v-2a5 5 0 0 0 -5 -5h-4a5 5 0 0 0 -5 5v8a5 5 0 0 0 5 5z">
                                                    </path>
                                                    <path
                                                        d="M7 7m0 1.5a1.5 1.5 0 0 1 1.5 -1.5h3a1.5 1.5 0 0 1 1.5 1.5v0a1.5 1.5 0 0 1 -1.5 1.5h-3a1.5 1.5 0 0 1 -1.5 -1.5z">
                                                    </path>
                                                    <path
                                                        d="M7 14m0 1.5a1.5 1.5 0 0 1 1.5 -1.5h7a1.5 1.5 0 0 1 1.5 1.5v0a1.5 1.5 0 0 1 -1.5 1.5h-7a1.5 1.5 0 0 1 -1.5 -1.5z">
                                                    </path>
                                                </svg>
                                                <span>Blog</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                                <div data-orientation="horizontal" role="none"
                                    class="shrink-0 h-[1px] rounded-full w-full my-2 bg-gradient-to-r from-slate-300 dark:from-slate-800 to-transparent">
                                </div>
                                <ul class="space-y-1">
                                    <div class="flex justify-between mb-2 text-slate-500">
                                        <div class="text-[11px]">About Us</div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            stroke-width="1" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                            <path d="M21 21l-6 -6"></path>
                                        </svg>
                                    </div>
                                    <li class="-mx-2 text-xs">
                                        <a class="group block w-full text-left focus:outline-none"
                                            href="{{ route('profile', \App\Models\User::first()->name) }}">
                                            <div
                                                class="inline-flex w-auto items-center justify-start rounded-xl py-2 pr-4 text-left font-medium duration-200 group-hover:bg-muted pl-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3"
                                                    viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path
                                                        d="M20 6v12a2 2 0 0 1 -2 2h-10a2 2 0 0 1 -2 -2v-12a2 2 0 0 1 2 -2h10a2 2 0 0 1 2 2z">
                                                    </path>
                                                    <path d="M10 16h6"></path>
                                                    <path d="M13 11m-2 0a2 2 0 1 0 4 0a2 2 0 1 0 -4 0"></path>
                                                    <path d="M4 8h3"></path>
                                                    <path d="M4 12h3"></path>
                                                    <path d="M4 16h3"></path>
                                                </svg>
                                                <span>Contacts</span>
                                            </div>
                                        </a>
                                        <a class="group block w-full text-left focus:outline-none"
                                            href="https://t.me/{{ $webSettings->where('key', 'telegram_channel')->first()->value }}">
                                            <div
                                                class="inline-flex w-auto items-center justify-start rounded-xl py-2 pr-4 text-left font-medium duration-200 group-hover:bg-muted pl-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3"
                                                    viewBox="0 0 48 48" stroke-width="2" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <g id="SVGRepo_bgCarrier" stroke-width="0"></g>
                                                    <g id="SVGRepo_tracerCarrier" stroke-linecap="round"
                                                        stroke-linejoin="round"></g>
                                                    <g id="SVGRepo_iconCarrier">
                                                        <defs>
                                                            <style>
                                                                .cls-1 {
                                                                    fill: none;
                                                                    stroke: currentColor;
                                                                    stroke-linecap: round;
                                                                    stroke-linejoin: round;
                                                                }
                                                            </style>
                                                        </defs>
                                                        <path class="cls-1"
                                                            d="M40.83,8.48c1.14,0,2,1,1.54,2.86l-5.58,26.3c-.39,1.87-1.52,2.32-3.08,1.45L20.4,29.26a.4.4,0,0,1,0-.65L35.77,14.73c.7-.62-.15-.92-1.07-.36L15.41,26.54a.46.46,0,0,1-.4.05L6.82,24C5,23.47,5,22.22,7.23,21.33L40,8.69a2.16,2.16,0,0,1,.83-.21Z">
                                                        </path>
                                                    </g>
                                                </svg>
                                                <span>Telegram Channel</span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>
                                <div data-orientation="horizontal" role="none"
                                    class="shrink-0 h-[1px] rounded-full w-full my-2 bg-gradient-to-r from-slate-300 dark:from-slate-800 to-transparent">
                                </div>
                                <ul class="space-y-1">
                                    <div class="flex justify-between mb-2 text-slate-500">
                                        <div class="text-[11px]">Our Products</div>
                                        <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" viewBox="0 0 24 24"
                                            stroke-width="1" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M10 10m-7 0a7 7 0 1 0 14 0a7 7 0 1 0 -14 0"></path>
                                            <path d="M21 21l-6 -6"></path>
                                        </svg>
                                    </div>
                                    <li class="-mx-2 text-xs">
                                        <a class="group block w-full text-left focus:outline-none"
                                            href="{{ route('products.index') }}">
                                            <div
                                                class="inline-flex w-auto items-center justify-start rounded-xl py-2 pr-4 text-left font-medium duration-200 group-hover:bg-muted pl-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3"
                                                    viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"></path>
                                                    <path d="M12 12l8 -4.5"></path>
                                                    <path d="M12 12l0 9"></path>
                                                    <path d="M12 12l-8 -4.5"></path>
                                                </svg>
                                                <span>Products</span>
                                            </div>
                                        </a>
                                        {{-- <a class="group block w-full text-left focus:outline-none"
                                            href="{{ route('testimonis.index') }}">
                                            <div
                                                class="inline-flex w-auto items-center justify-start rounded-xl py-2 pr-4 text-left font-medium duration-200 group-hover:bg-muted pl-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3"
                                                    viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                        <path
                                                            d="M5.36655 10.2421C4.28985 8.4221 3.75151 7.51211 4.11106 6.78804C4.4706 6.06397 5.48992 6.00535 7.52857 5.88812L8.05599 5.85779C8.63531 5.82448 8.92497 5.80782 9.17756 5.67305C9.43014 5.53828 9.61705 5.30066 9.99088 4.82542L10.3312 4.39274C11.6467 2.72034 12.3045 1.88413 13.0606 2.01293C13.8167 2.14173 14.1705 3.15023 14.8779 5.16723M5.80455 13.5087C5.25206 15.5982 4.97582 16.6429 5.50972 17.2192C6.04363 17.7955 7.0341 17.5217 9.01504 16.9741L9.99088 16.5M17.048 7.50967C18.9378 8.29605 19.8826 8.68925 19.9904 9.49292C20.0823 10.1786 19.513 10.7756 18.3493 11.7831"
                                                            stroke="currentColor" stroke-width="1"
                                                            stroke-linecap="round"></path>
                                                        <path
                                                            d="M16.2387 19.57C17.7244 19.9565 18.4673 20.1498 18.8677 19.743C19.2681 19.3362 19.061 18.5987 18.6466 17.1238L18.5394 16.7422C18.4216 16.3231 18.3628 16.1135 18.3924 15.9057C18.422 15.6979 18.5367 15.5154 18.7662 15.1503L18.9751 14.818C19.7826 13.5332 20.1864 12.8909 19.9167 12.3798C19.647 11.8687 18.8826 11.8273 17.3536 11.7446L16.958 11.7231C16.5235 11.6996 16.3063 11.6879 16.1168 11.5927C15.9274 11.4976 15.7872 11.3299 15.5068 10.9944L15.2516 10.689C14.265 9.50847 13.7716 8.91821 13.2045 9.00913C12.6375 9.10004 12.3722 9.81193 11.8416 11.2357L11.7043 11.604C11.5535 12.0086 11.4781 12.2109 11.3314 12.3599C11.1848 12.509 10.9834 12.5878 10.5806 12.7456L10.214 12.8892C8.79667 13.4443 8.08803 13.7218 8.00721 14.2891C7.92639 14.8564 8.52692 15.3378 9.72797 16.3004L10.0387 16.5495C10.38 16.8231 10.5507 16.9599 10.6494 17.1471C10.7482 17.3343 10.7639 17.5508 10.7954 17.9837L10.824 18.3779C10.9347 19.9015 10.9901 20.6633 11.5072 20.923C12.0244 21.1827 12.6608 20.7683 13.9337 19.9395"
                                                            stroke="currentColor" stroke-width="1"
                                                            stroke-linecap="round"></path>
                                                </svg>
                                                <span>Proofs &amp; Vouches</span>
                                            </div>
                                        </a> --}}
                                        <a class="group block w-full text-left focus:outline-none"
                                            href="{{ route('pricing') }}">
                                            <div
                                                class="inline-flex w-auto items-center justify-start rounded-xl py-2 pr-4 text-left font-medium duration-200 group-hover:bg-muted pl-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3"
                                                    viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path
                                                        d="M10 13l2.5 0c2.5 0 5 -2.5 5 -5c0 -3 -1.9 -5 -5 -5h-5.5c-.5 0 -1 .5 -1 1l-2 14c0 .5 .5 1 1 1h2.8l1.2 -5c.1 -.6 .4 -1 1 -1zm7.5 -5.8c1.7 1 2.5 2.8 2.5 4.8c0 2.5 -2.5 4.5 -5 4.5h-2.6l-.6 3.6a1 1 0 0 1 -1 .8l-2.7 0a.5 .5 0 0 1 -.5 -.6l.2 -1.4">
                                                    </path>
                                                </svg>
                                                <span>Pricing</span>
                                            </div>
                                        </a>
                                        <a class="group block w-full text-left focus:outline-none"
                                            href="{{ route('apihub') }}">
                                            <div
                                                class="inline-flex w-auto items-center justify-start rounded-xl py-2 pr-4 text-left font-medium duration-200 group-hover:bg-muted pl-3">
                                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 mr-3"
                                                    viewBox="0 0 24 24" stroke-width="1" stroke="currentColor"
                                                    fill="none" stroke-linecap="round" stroke-linejoin="round">
                                                    <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                                    <path
                                                        d="M12 12c2 -2.96 0 -7 -1 -8c0 3.038 -1.773 4.741 -3 6c-1.226 1.26 -2 3.24 -2 5a6 6 0 1 0 12 0c0 -1.532 -1.056 -3.94 -2 -5c-1.786 3 -2.791 3 -4 2z">
                                                    </path>
                                                </svg>
                                                <span>API Hub </span>
                                            </div>
                                        </a>
                                    </li>
                                </ul>

                                <div data-orientation="horizontal" role="none"
                                    class="shrink-0 h-[1px] rounded-full w-full my-2 bg-gradient-to-r from-slate-300 dark:from-slate-800 to-transparent">
                                </div>

                            </div>
                        </div>
                        <div class="flex flex-shrink-0 px-4">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
