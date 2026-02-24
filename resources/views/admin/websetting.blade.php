@extends('admin.master')

@section('title', 'Web Setting')
@section('description', 'Web Setting Page')

@section('content')
    <main class="p-6 lg:p-8 bg-gray-50 dark:bg-slate-900 min-h-screen">
        <div class="max-w-6xl mx-auto space-y-8">
            <div class="bg-white dark:bg-slate-800 shadow-md rounded-lg p-6">
                <div class="mb-6 border-b pb-4">
                    <h2 class="text-xl font-semibold text-gray-800 dark:text-white">Web Settings</h2>
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">Update your website configuration and contact
                        details.</p>
                </div>

                @if (session('success'))
                    <div class="bg-green-100 dark:bg-green-700 p-4 rounded-lg text-green-800 dark:text-green-300">
                        {{ session('success') }}
                    </div>
                @elseif (session('error'))
                    <div class="bg-red-100 dark:bg-red-700 p-4 rounded-lg text-red-800 dark:text-red-300">
                        {{ session('error') }}
                    </div>
                @endif

                <form method="POST" action="{{ route('admin.websetting.update') }}" enctype="multipart/form-data" class="space-y-6">
                    @csrf

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                        {{-- Site Title --}}
                        <div>
                            <label for="site_title"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site Title</label>
                            <input type="text" name="site_title" id="site_title"
                                value="{{ $websettings['site_title']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Site Description --}}
                        <div>
                            <label for="site_description"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site
                                Description</label>
                            <textarea name="site_description" id="site_description" rows="3"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">{{ $websettings['site_description']->value ?? '' }}</textarea>
                        </div>

                        {{-- Site Logo --}}
                        <div class="md:col-span-2">
                            <label for="site_logo"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site Logo</label>
                            <input type="file" name="site_logo" id="site_logo"
                                class="block w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700">
                            @if (!empty($websettings['site_logo']->value))
                                <div class="mt-3">
                                    <img src="{{ $websettings['site_logo']->value }}" alt="Site Logo"
                                        class="h-16 rounded-md shadow-sm">
                                </div>
                            @endif
                        </div>

                        {{-- Site Landing Image --}}
                        <div class="md:col-span-2">
                            <label for="site_landing_img"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site Landing
                                Image</label>
                            <input type="file" name="site_landing_img" id="site_landing_img"
                                class="block w-full text-sm border-gray-300 dark:border-slate-600 dark:bg-slate-700 dark:text-white file:mr-4 file:py-2 file:px-4 file:rounded file:border-0 file:text-sm file:font-semibold file:bg-indigo-600 file:text-white hover:file:bg-indigo-700">
                            @if (!empty($websettings['site_landing_img']->value))
                                <div class="mt-3">
                                    <img src="{{ $websettings['site_landing_img']->value }}" alt="Site Landing Image"
                                        class="h-16 rounded-md shadow-sm">
                                </div>
                            @endif
                        </div>

                        {{-- Site Keywords --}}
                        <div class="md:col-span-2">
                            <label for="site_keywords"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site
                                Keywords</label>
                            <input type="text" name="site_keywords" id="site_keywords"
                                value="{{ $websettings['site_keywords']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Site Author --}}
                        <div>
                            <label for="site_author"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Site Author</label>
                            <input type="text" name="site_author" id="site_author"
                                value="{{ $websettings['site_author']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Contact Name --}}
                        <div>
                            <label for="contact_name"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Contact Name</label>
                            <input type="text" name="contact_name" id="contact_name"
                                value="{{ $websettings['contact_name']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Contact Email --}}
                        <div>
                            <label for="contact_email"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Contact
                                Email</label>
                            <input type="email" name="contact_email" id="contact_email"
                                value="{{ $websettings['contact_email']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Support Email --}}
                        <div>
                            <label for="support_email"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Support
                                Email</label>
                            <input type="email" name="support_email" id="support_email"
                                value="{{ $websettings['support_email']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Address --}}
                        <div class="md:col-span-2">
                            <label for="address"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Address</label>
                            <input type="text" name="address" id="address"
                                value="{{ $websettings['address']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Phone --}}
                        <div>
                            <label for="phone"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Phone</label>
                            <input type="text" name="phone" id="phone"
                                value="{{ $websettings['phone']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Telegram --}}
                        <div>
                            <label for="telegram"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telegram</label>
                            <input type="text" name="telegram" id="telegram"
                                value="{{ $websettings['telegram']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Telegram Channel --}}
                        <div>
                            <label for="telegram_channel"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telegram
                                Channel</label>
                            <input type="text" name="telegram_channel" id="telegram_channel"
                                value="{{ $websettings['telegram_channel']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>

                        {{-- Telegram Group --}}
                        <div>
                            <label for="telegram_group"
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Telegram
                                Group</label>
                            <input type="text" name="telegram_group" id="telegram_group"
                                value="{{ $websettings['telegram_group']->value ?? '' }}"
                                class="dark:bg-dark-900 shadow-theme-xs focus:border-brand-300 focus:ring-brand-500/10 dark:focus:border-brand-800 h-11 w-full rounded-lg border border-gray-300 bg-transparent px-4 py-2.5 text-sm text-gray-800 placeholder:text-gray-400 focus:ring-3 focus:outline-hidden dark:border-gray-700 dark:bg-gray-900 dark:text-white/90 dark:placeholder:text-white/30">
                        </div>
                    </div>

                    <div class="pt-4">
                        <button type="submit"
                            class="inline-flex items-center gap-2 px-4 py-2 bg-indigo-600 text-white text-sm font-medium rounded-md hover:bg-indigo-700 focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2"
                                viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7" />
                            </svg>
                            Save Settings
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </main>

@endsection
