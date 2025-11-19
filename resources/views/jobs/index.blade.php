<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-2xl text-gray-900 leading-tight tracking-tight">
            {{ __('Daftar Lowongan Pekerjaan') }}
        </h2>
    </x-slot>

    <div class="py-10 bg-gray-50 min-h-screen">
        <div class="max-w-7xl mx-auto px-6 lg:px-8">

            {{-- Pesan sukses --}}
            @if (session('success'))
                <div class="bg-green-50 border-l-4 border-green-500 text-green-800 px-4 py-3 rounded mb-6 shadow-sm">
                    {{ session('success') }}
                </div>
            @endif

            {{-- Header atas --}}
            <div class="flex flex-col sm:flex-row justify-between items-start sm:items-center mb-8 gap-4">
                {{-- Judul + deskripsi hanya untuk admin --}}
                @if (auth()->check() && auth()->user()->role === 'admin')
                    <div>
                        <h3 class="text-lg font-semibold text-gray-800">Kelola Lowongan</h3>
                        <p class="text-sm text-gray-500">Lihat, tambahkan, atau impor daftar lowongan pekerjaan yang tersedia.</p>
                    </div>
                @else
                    {{-- Untuk job seeker / guest kita kosongkan agar tidak menampilkan "Kelola Lowongan" --}}
                    <div></div>
                @endif

                {{-- Tombol tambah hanya untuk admin --}}
                @if (auth()->check() && auth()->user()->role === 'admin')
                    <a href="{{ route('jobs.create') }}"
                       class="inline-block bg-blue-600 hover:bg-blue-700 text-white font-semibold py-2 px-5 rounded-md shadow transition">
                        + Tambah Lowongan
                    </a>
                @endif
            </div>

            {{-- Form import (hanya admin) --}}
            @if (auth()->check() && auth()->user()->role === 'admin')
                <div class="mb-10">
                    <form action="{{ route('jobs.import') }}" method="POST" enctype="multipart/form-data"
                          class="flex flex-wrap items-center gap-3 bg-white p-5 rounded-xl border border-gray-200 shadow-sm">
                        @csrf
                        <input type="file" name="file" accept=".xlsx,.csv,.ods" required
                               class="border border-gray-300 rounded-md px-3 py-2 text-sm focus:ring-2 focus:ring-gray-400 focus:outline-none bg-gray-50">
                        <button type="submit"
                                class="bg-blue-600 hover:bg-blue-700 text-white px-5 py-2 rounded-md shadow text-sm font-medium transition">
                            Import Lowongan
                        </button>
                        <a href="{{ asset('template_import_jobs.xlsx') }}" download
                           class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 px-5 py-2 rounded-md border border-gray-300 text-sm font-medium transition">
                            Download Template Import
                        </a>
                    </form>
                </div>
            @endif

            {{-- Daftar lowongan --}}
            @if($jobs->count() > 0)
                <div class="grid gap-8 sm:grid-cols-2 lg:grid-cols-3">
                    @foreach($jobs as $job)
                        <div class="bg-white border border-gray-200 rounded-2xl shadow-sm hover:shadow-md transition duration-300 flex flex-col overflow-hidden">
                            <div class="p-6 flex-1 flex flex-col">

                                {{-- Logo & Header --}}
                                <div class="flex items-start mb-5">
                                    @if($job->logo)
                                        <img src="{{ asset('storage/'.$job->logo) }}" alt="Logo"
                                             class="w-20 h-20 object-cover rounded-lg border border-gray-200 mr-4 shadow-sm">
                                    @else
                                        <div class="w-20 h-20 bg-gray-100 flex items-center justify-center text-gray-400 rounded-lg border border-gray-200 mr-4">
                                            <span class="text-xs">No Logo</span>
                                        </div>
                                    @endif

                                    <div class="flex-1">
                                        <h4 class="text-lg font-semibold text-gray-900 leading-tight">{{ $job->title }}</h4>
                                        <p class="text-sm text-gray-500 mt-1">{{ $job->company }}</p>

                                        {{-- keterangan kecil bawah judul --}}
                                        <div class="mt-3 text-xs text-gray-500 space-y-1">
                                            <p><span class="font-medium text-gray-700">Lokasi:</span> {{ $job->location }}</p>
                                            <p><span class="font-medium text-gray-700">Jenis:</span> {{ $job->job_type ?? '-' }}</p>
                                            <p><span class="font-medium text-gray-700">Gaji:</span> {{ $job->salary ? 'Rp ' . number_format($job->salary, 0, ',', '.') : '-' }}</p>
                                        </div>
                                    </div>
                                </div>

                                {{-- Deskripsi singkat --}}
                                <div class="flex-1 text-sm text-gray-600 mb-4">
                                    <p class="text-gray-500">{{ \Illuminate\Support\Str::limit($job->description, 120) }}</p>
                                </div>

                                {{-- Tombol aksi: Pilih CV + Lamar (hanya untuk user yang login dan bukan admin) --}}
                                <div class="mt-2">
                                    @auth
                                        @if(auth()->user()->role !== 'admin')
                                            <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                                                @csrf
                                                <div class="flex items-center gap-3">
                                                    <label class="cursor-pointer inline-flex items-center">
                                                        <input type="file" name="cv" accept=".pdf,.doc,.docx" required class="hidden"
                                                               onchange="this.nextElementSibling.querySelector('span').textContent = this.files.length ? this.files[0].name : 'Pilih CV'">
                                                        <div class="px-3 py-2 border border-gray-300 rounded-md text-sm bg-white hover:bg-gray-50 inline-flex items-center">
                                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4 mr-2 text-gray-500" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                              <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"/>
                                                            </svg>
                                                            <span>Pilih CV</span>
                                                        </div>
                                                    </label>

                                                    <button type="submit"
                                                            class="flex-1 bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md shadow text-sm transition">
                                                        Lamar
                                                    </button>
                                                </div>

                                                <p class="text-xs text-gray-400">Format: .pdf, .doc, .docx — Maks: 2MB</p>
                                            </form>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="text-sm text-blue-600 hover:underline">Masuk untuk melamar</a>
                                    @endauth
                                </div>

                                {{-- Bagian bawah kartu: Edit/Hapus untuk admin; Lihat Detail untuk semua --}}
                                <div class="flex items-center justify-between mt-4 pt-4 border-t">
                                    <div class="flex items-center gap-2">
                                        @if (auth()->check() && auth()->user()->role === 'admin')
                                            <a href="{{ route('jobs.edit', $job->id) }}"
                                               class="inline-flex items-center gap-2 text-sm font-medium px-3 py-1 rounded-md shadow-sm hover:shadow transition
                                                      bg-white border border-orange-100 text-orange-600 hover:bg-orange-50">
                                                <!-- pencil icon -->
                                                <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                  <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15.232 5.232l3.536 3.536M9 11l6 6L21 11l-6-6L9 11z"/>
                                                </svg>
                                                Edit
                                            </a>

                                            <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus lowongan ini?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit"
                                                        class="inline-flex items-center gap-2 text-sm font-medium px-3 py-1 rounded-md shadow-sm hover:shadow transition
                                                               bg-white border border-red-100 text-red-600 hover:bg-red-50">
                                                    <!-- trash icon -->
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                                      <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7V4a1 1 0 011-1h4a1 1 0 011 1v3"/>
                                                    </svg>
                                                    Hapus
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                    {{-- Lihat Detail selalu tampil untuk semua user --}}
                                    <div class="ml-auto">
                                        <a href="{{ route('jobs.show', $job->id) }}"
                                           class="inline-block bg-white border border-gray-200 px-4 py-2 rounded-md text-sm text-gray-700 hover:bg-gray-50 shadow-sm transition">
                                            Lihat Detail
                                        </a>
                                    </div>
                                </div>

                            </div>
                        </div>
                    @endforeach
                </div>
            @else
                <div class="bg-white p-12 rounded-2xl shadow text-center text-gray-500 border border-gray-200">
                    Belum ada lowongan yang tersedia.
                </div>
            @endif

        </div>
    </div>
</x-app-layout>
