<div id="modal-search" x-data="{ open: false }" x-show="open" @open-modal-search.window="open = true"
    @keydown.escape.window="open = false"
    class="fixed z-20 w-full h-full top-0 left-0 items-start justify-center p-4 sm:p-6 md:p-20 hidden" role="dialog"
    aria-modal="false" :class="{ '': open, 'hidden': !open }">
    <div class="modal-overlay absolute inset-0 dark:bg-slate-950/60 bg-slate-900/30 backdrop-blur-sm transition-opacity"
        :class="{ '': open, 'opacity-0': !open }">
    </div>
    <div class="modal-container max-w-full w-[42rem] mx-auto relative inset-0 overflow-y-visible transform transition-all duration-300"
        :class="{ '': open, 'opacity-0 -translate-y-4': !open }" @click.outside="open = false"
        @keydown.escape.window="open = false">
        <div x-data="{ query: @entangle('query'), result: @entangle('result') }">
            <div
                class="mx-auto animate-popup-in divide-y divide-gray-500 divide-opacity-10 overflow-hidden rounded-md bg-white dark:bg-slate-800 shadow-2x border dark:border-gray-700 border-opacity-70">
                <div class="relative">
                    <svg class="pointer-events-none absolute top-3 left-4 h-4 w-4 text-gray-900 dark:text-slate-300 text-opacity-40"
                        xmlns="http://www.w3.org/2000/svg" viewBox="0 0 20 20" fill="currentColor" aria-hidden="true">
                        <path fill-rule="evenodd"
                            d="M9 3.5a5.5 5.5 0 100 11 5.5 5.5 0 000-11zM2 9a7 7 0 1112.452 4.391l3.328 3.329a.75.75 0 11-1.06 1.06l-3.329-3.328A7 7 0 012 9z"
                            clip-rule="evenodd"></path>
                    </svg>
                    <input type="text" wire:model.defer="query"
                        class="h-10 w-full border-0 bg-transparent pl-11 pr-4 text-gray-900 dark:text-slate-100 placeholder-gray-500 focus:ring-0 text-xs"
                        placeholder="tools hacking" wire:keydown.debounce.500ms="searchQuery">
                </div>
                <div id="result" :class="{ '': result.length > 0, 'hidden': result.length == 0 }">
                    @if (count($result) > 0)
                        <ul
                            class="max-h-80 min-h-0 scroll-py-2 divide-x-0 divide-y divide-gray-500 divide-opacity-10 overflow-x-hidden overflow-y-auto min-h-[20rem]">
                            @foreach ($result as $res)
                                @if ($res['type'] == 'product')
                                    <a href="{{ route('products.show', $res['slug']) }}"
                                        class="group animate-fade-in-left-bounce flex cursor-pointer select-none items-center px-3 py-2 hover:bg-gray-200 hover:bg-opacity-5 dark:hover:bg-gray-900">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4 flex-none text-gray-900 dark:text-gray-400 opacity-40"
                                            viewBox="0 0 24 24" stroke-width="3" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <path stroke="none" d="M0 0h24v24H0z" fill="none"></path>
                                            <path d="M12 3l8 4.5l0 9l-8 4.5l-8 -4.5l0 -9l8 -4.5"></path>
                                            <path d="M12 12l8 -4.5"></path>
                                            <path d="M12 12l0 9"></path>
                                            <path d="M12 12l-8 -4.5"></path>
                                        </svg>
                                        <span
                                            class="ml-3 flex-auto truncate dark:text-gray-200 text-slate-600 text-sm">{{ $res['title'] }}
                                        </span><span
                                            class="jump ml-3 text-xs hidden flex-none text-gray-500 group-hover:block">Jump
                                            to...</span>
                                    </a>
                                @elseif ($res['type'] == 'blog')
                                    <a href="{{ route('blogs.show', $res['slug']) }}"
                                        class="group animate-fade-in-left-bounce flex cursor-pointer select-none items-center px-3 py-2 hover:bg-gray-200 hover:bg-opacity-5 dark:hover:bg-gray-900">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4 flex-none text-gray-900 dark:text-gray-400 opacity-40"
                                            viewBox="0 0 24 24" stroke-width="3s" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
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
                                        <span
                                            class="ml-3 flex-auto truncate dark:text-gray-200 text-slate-600 text-sm">{{ $res['title'] }}
                                        </span><span
                                            class="jump ml-3 text-xs hidden flex-none text-gray-500 group-hover:block">Jump
                                            to...</span>
                                    </a>
                                @else
                                    <a href="{{ route('testimonis.show', $res['slug']) }}"
                                        class="group animate-fade-in-left-bounce flex cursor-pointer select-none items-center px-3 py-2 hover:bg-gray-200 hover:bg-opacity-5 dark:hover:bg-gray-900">
                                        <svg xmlns="http://www.w3.org/2000/svg"
                                            class="h-4 w-4 flex-none text-gray-900 dark:text-gray-400 opacity-40"
                                            viewBox="0 0 24 24" stroke-width="3s" stroke="currentColor" fill="none"
                                            stroke-linecap="round" stroke-linejoin="round">
                                            <g id="SVGRepo_bgCarrier" stroke-width="0"></g><g id="SVGRepo_tracerCarrier" stroke-linecap="round" stroke-linejoin="round"></g><g id="SVGRepo_iconCarrier"> <path opacity="0.5" d="M22 10.5V12C22 16.714 22 19.0711 20.5355 20.5355C19.0711 22 16.714 22 12 22C7.28595 22 4.92893 22 3.46447 20.5355C2 19.0711 2 16.714 2 12C2 7.28595 2 4.92893 3.46447 3.46447C4.92893 2 7.28595 2 12 2H13.5" stroke="#1C274C" stroke-width="1.5" stroke-linecap="round"></path> <path d="M17.3009 2.80624L16.652 3.45506L10.6872 9.41993C10.2832 9.82394 10.0812 10.0259 9.90743 10.2487C9.70249 10.5114 9.52679 10.7957 9.38344 11.0965C9.26191 11.3515 9.17157 11.6225 8.99089 12.1646L8.41242 13.9L8.03811 15.0229C7.9492 15.2897 8.01862 15.5837 8.21744 15.7826C8.41626 15.9814 8.71035 16.0508 8.97709 15.9619L10.1 15.5876L11.8354 15.0091C12.3775 14.8284 12.6485 14.7381 12.9035 14.6166C13.2043 14.4732 13.4886 14.2975 13.7513 14.0926C13.9741 13.9188 14.1761 13.7168 14.5801 13.3128L20.5449 7.34795L21.1938 6.69914C22.2687 5.62415 22.2687 3.88124 21.1938 2.80624C20.1188 1.73125 18.3759 1.73125 17.3009 2.80624Z" stroke="#1C274C" stroke-width="1.5"></path> <path opacity="0.5" d="M16.6522 3.45508C16.6522 3.45508 16.7333 4.83381 17.9499 6.05034C19.1664 7.26687 20.5451 7.34797 20.5451 7.34797M10.1002 15.5876L8.4126 13.9" stroke="#1C274C" stroke-width="1.5"></path> </g>
                                        </svg>
                                        <span
                                            class="ml-3 flex-auto truncate dark:text-gray-200 text-slate-600 text-sm">{{ $res['title'] }}
                                        </span><span
                                            class="jump ml-3 text-xs hidden flex-none text-gray-500 group-hover:block">Jump
                                            to...</span>
                                    </a>
                                @endif
                            @endforeach
                        </ul>
                    @endif
                </div>
                @if (count($result) == 0 && $query != '')
                    <div class="py-14 px-6 text-center sm:px-14 animate-popup-in" id="empty"
                        :class="{ 'hidden': result.length > 0, '': result.length == 0 }"><span
                            class="text-2xl">😿</span>
                        <p class="mt-4 md:text-sm text-xs text-gray-900 dark:text-gray-400">We couldn't find any items
                            with
                            that term. Please try again.</p>
                    </div>
                @endif
                <div
                    class="flex justify-between items-center bg-gray-50 dark:bg-slate-900 dark:text-gray-200 py-1.5 px-4 text-xs text-slate-700">
                    <div class="text-[.55rem] px-2 py-[3px] border dark:border-slate-800 rounded"><span
                            class="mr-1 font-semibold">ESC</span><span>TO CLOSE</span></div>
                    <div class=" animate-fade-in" id="indicator-loading" x-show="query.length > 2">
                        <div class="items-center flex">
                            <span class="relative h-2 w-2 mr-1">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-indigo-400/70 opacity-75"></span>
                            </span>
                            loading...
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
