<div class="md:my-0 my-16"></div>
<div>
    <div class="fixed z-20 w-full border-t dark:border-t-0 bottom-0 md:hidden block backdrop-blur bg-white/90 dark:bg-gray-900/90 px-3 py-2 transition-transform transform animate-footer-product">
        <div class=""> 
            <div class="text-slate-600 dark:text-slate-200 grid h-full max-w-lg grid-cols-5 mx-auto">
                <a href="{{ route('index') }}" class="inline-flex flex-col items-center justify-center px-5">
                    <div class="sr-only">Home</div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M19.072 21h-14.144a1.928 1.928 0 0 1 -1.928 -1.928v-6.857c0 -.512 .203 -1 .566 -1.365l7.07 -7.063a1.928 1.928 0 0 1 2.727 0l7.071 7.063c.363 .362 .566 .853 .566 1.365v6.857a1.928 1.928 0 0 1 -1.928 1.928z"></path>
                        <path d="M7 13v4h10v-4l-5 -5"></path>
                        <path d="M14.8 5.2l-11.8 11.8"></path>
                        <path d="M7 17v4"></path>
                        <path d="M17 17v4"></path>
                    </svg><span class="text-[10px]">Home</span>
                </a>
                <a href="{{ route('products.index') }}" class="inline-flex flex-col items-center justify-center px-5">
                    <div class="sr-only">Products</div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 8v-2a2 2 0 0 1 2 -2h2"></path>
                        <path d="M4 16v2a2 2 0 0 0 2 2h2"></path>
                        <path d="M16 4h2a2 2 0 0 1 2 2v2"></path>
                        <path d="M16 20h2a2 2 0 0 0 2 -2v-2"></path>
                        <path d="M12 12.5l4 -2.5"></path>
                        <path d="M8 10l4 2.5v4.5l4 -2.5v-4.5l-4 -2.5z"></path>
                        <path d="M8 10v4.5l4 2.5"></path>
                    </svg><span class="text-[10px]">Projects</span>
                </a>
                <a href="{{ route('blogs.index') }}" class="inline-flex flex-col items-center justify-center px-5">
                    <div class="sr-only">Blog</div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M12 12c2 -2.96 0 -7 -1 -8c0 3.038 -1.773 4.741 -3 6c-1.226 1.26 -2 3.24 -2 5a6 6 0 1 0 12 0c0 -1.532 -1.056 -3.94 -2 -5c-1.786 3 -2.791 3 -4 2z"></path>
                     </svg><span class="text-[10px]">Blog</span>
                </a>
                <button data-switch-theme="" class="inline-flex flex-col items-center justify-center px-5">
                    <div class="sr-only">darklight</div>
                    <svg data-active-theme="dark" xmlns="http://www.w3.org/2000/svg" class="" width="21" height="21" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M12 3c.132 0 .263 0 .393 0a7.5 7.5 0 0 0 7.92 12.446a9 9 0 1 1 -8.313 -12.454z"></path>
                    </svg>
                    <svg data-active-theme="light" xmlns="http://www.w3.org/2000/svg" class="hidden" width="21" height="21" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M14.828 14.828a4 4 0 1 0 -5.656 -5.656a4 4 0 0 0 5.656 5.656z"></path>
                        <path d="M6.343 17.657l-1.414 1.414"></path>
                        <path d="M6.343 6.343l-1.414 -1.414"></path>
                        <path d="M17.657 6.343l1.414 -1.414"></path>
                        <path d="M17.657 17.657l1.414 1.414"></path>
                        <path d="M4 12h-2"></path>
                        <path d="M12 4v-2"></path>
                        <path d="M20 12h2"></path>
                        <path d="M12 20v2"></path>
                    </svg><span class="text-[10px]">Theme</span>
                </button>
                <a href="javascript:void(0)" x-data="" x-on:click="$store.navbarSlide.toggle()" class="inline-flex flex-col items-center justify-center px-5">
                    <div class="sr-only">Menu</div>
                    <svg xmlns="http://www.w3.org/2000/svg" width="21" height="21" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" fill="none" stroke-linecap="round" stroke-linejoin="round">
                        <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                        <path d="M4 4h6v6h-6z"></path>
                        <path d="M14 4h6v6h-6z"></path>
                        <path d="M4 14h6v6h-6z"></path>
                        <path d="M17 17m-3 0a3 3 0 1 0 6 0a3 3 0 1 0 -6 0"></path>
                    </svg><span class="text-[10px]">Menu</span>
                </a>
            </div>
        </div>
    </div>
</div>
