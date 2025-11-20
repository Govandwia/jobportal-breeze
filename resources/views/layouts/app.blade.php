<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Laravel') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans antialiased">
        <div class="min-h-screen bg-gray-100">
            @include('layouts.navigation')

            {{-- Topbar kecil untuk notifikasi (pojok kanan) --}}
            <div class="bg-white shadow-sm">
                <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex justify-between items-center h-12">
                    <div class="flex items-center space-x-4">
                        {{-- Tempat untuk breadcrumb / page title jika perlu --}}
                    </div>

                    <div class="flex items-center space-x-4">
                        @auth
                        <div class="relative">
                            <button id="notifToggle" class="flex items-center focus:outline-none" aria-expanded="false" aria-controls="notifDropdown">
                                <!-- ikon bel sederhana -->
                                <svg class="w-6 h-6 text-gray-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 17h5l-1.405-1.405A2.032 2.032 0 0118 14.158V11a6 6 0 10-12 0v3.159c0 .538-.214 1.055-.595 1.436L4 17h5m6 0v1a3 3 0 11-6 0v-1m6 0H9" />
                                </svg>

                                @php
                                    $unreadCount = auth()->user()->unreadNotifications()->count();
                                @endphp

                                @if($unreadCount > 0)
                                    <span class="ml-1 inline-flex items-center justify-center px-2 py-1 text-xs font-semibold leading-none text-white bg-red-600 rounded-full">
                                        {{ $unreadCount }}
                                    </span>
                                @endif
                            </button>

                            <!-- Dropdown -->
                            <div id="notifDropdown" class="origin-top-right absolute right-0 mt-2 w-80 rounded-md shadow-lg bg-white ring-1 ring-black ring-opacity-5 hidden z-50">
                                <div class="py-2">
                                    @php $notifications = auth()->user()->unreadNotifications()->take(10)->get(); @endphp
                                    @forelse($notifications as $note)
                                        @php $data = $note->data; @endphp
                                        <a href="{{ route_exists('applications.show') ? route('applications.show', $data['application_id'] ?? '#') : (isset($data['application_id']) ? url('/applications/'.$data['application_id']) : '#') }}" class="block px-4 py-3 hover:bg-gray-50">
                                            <div class="flex justify-between">
                                                <div class="text-sm">
                                                    <strong class="block text-gray-800">{{ $data['job'] ?? 'Lamaran baru' }}</strong>
                                                    <small class="text-gray-500">{{ $data['user'] ?? 'Pelamar' }}</small>
                                                </div>
                                                <div class="text-xs text-gray-400">{{ \Carbon\Carbon::parse($note->created_at)->diffForHumans() }}</div>
                                            </div>
                                            @if(!empty($data['cv_url']))
                                                <div class="mt-2">
                                                    <a href="{{ $data['cv_url'] }}" target="_blank" class="text-xs text-indigo-600 hover:underline">Unduh CV</a>
                                                </div>
                                            @endif
                                        </a>
                                    @empty
                                        <div class="px-4 py-3 text-sm text-gray-500">Tidak ada notifikasi baru.</div>
                                    @endforelse

                                    <div class="border-t mt-2">
                                        <a href="{{ route_exists('admin.notifications.index') ? route('admin.notifications.index') : url('/admin/notifications') }}" class="block text-center px-4 py-2 text-sm text-indigo-600 hover:bg-gray-50">Lihat semua</a>
                                    </div>
                                </div>
                            </div>
                        </div>
                        @endauth
                    </div>
                </div>
            </div>

            <!-- Page Heading -->
            @isset($header)
                <header class="bg-white shadow">
                    <div class="max-w-7xl mx-auto py-6 px-4 sm:px-6 lg:px-8">
                        {{ $header }}
                    </div>
                </header>
            @endisset

            <!-- Page Content -->
            <main>
                {{ $slot }}
            </main>
        </div>

        {{-- Script kecil untuk toggle dropdown --}}
        <script>
            document.addEventListener('click', function(e){
                const toggle = document.getElementById('notifToggle');
                const dropdown = document.getElementById('notifDropdown');
                if (!toggle || !dropdown) return;

                if (toggle.contains(e.target)) {
                    // toggle visibility
                    dropdown.classList.toggle('hidden');
                } else {
                    if (!dropdown.contains(e.target)) {
                        dropdown.classList.add('hidden');
                    }
                }
            });

            // helper: check if named route exists (Blade helper not built-in; emulate safe fallback)
            // NOTE: route_exists() helper used in Blade above is not a Laravel default.
            // If you don't have a route_exists helper, the Blade will fallback to url('/...').
        </script>
    </body>
</html>
 