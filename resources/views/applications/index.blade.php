<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Daftar Pelamar') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-sm sm:rounded-lg p-6">

                {{-- Header tabel dan tombol ekspor umum --}}
                <div class="flex justify-between items-center mb-6">
                    <h3 class="text-lg font-semibold text-gray-700">
                        Kelola Daftar Pelamar
                    </h3>
                    <a href="{{ route('applications.export') }}"
                       class="bg-green-600 hover:bg-green-700 text-white px-4 py-2 rounded-md shadow text-sm font-medium">
                    Export Semua
                    </a>
                </div>

                {{-- Tabel pelamar --}}
                <div class="overflow-x-auto">
                    <table class="min-w-full divide-y divide-gray-200 border rounded-lg">
                        <thead class="bg-gray-50">
                            <tr>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Nama</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Lowongan</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">CV</th>
                                <th class="px-4 py-3 text-left text-sm font-semibold text-gray-600">Status</th>
                                <th class="px-4 py-3 text-center text-sm font-semibold text-gray-600">Aksi</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-gray-100 bg-white">
                            @forelse ($applications as $app)
                                <tr class="hover:bg-gray-50 transition-all duration-150">
                                    {{-- Nama pelamar --}}
                                    <td class="px-4 py-3 text-sm text-gray-800">
                                        {{ $app->user->name }}
                                    </td>

                                    {{-- Lowongan --}}
                                    <td class="px-4 py-3 text-sm text-gray-800">
                                        {{ $app->job->title }}
                                    </td>

                                    {{-- Kolom CV (Lihat & Download) --}}
                                    <td class="px-4 py-3 text-sm">
                                        <a href="{{ asset('storage/' . $app->cv) }}"
                                           target="_blank"
                                           class="text-blue-600 hover:text-blue-800 underline font-medium">
                                            Lihat CV
                                        </a>
                                        <a href="{{ asset('storage/' . $app->cv) }}"
                                           download
                                           class="ml-3 text-green-600 hover:text-green-800 underline font-medium">
                                            Download
                                        </a>
                                    </td>

                                    {{-- Status pelamar --}}
                                    <td class="px-4 py-3 text-sm">
                                        @if ($app->status === 'Accepted')
                                            <span class="text-green-700 font-semibold bg-green-100 px-2 py-1 rounded-md">
                                                Accepted
                                            </span>
                                        @elseif ($app->status === 'Rejected')
                                            <span class="text-red-700 font-semibold bg-red-100 px-2 py-1 rounded-md">
                                                Rejected
                                            </span>
                                        @else
                                            <span class="text-yellow-700 font-semibold bg-yellow-100 px-2 py-1 rounded-md">
                                                Pending
                                            </span>
                                        @endif
                                    </td>

                                    {{-- Tombol aksi --}}
                                    <td class="px-4 py-3 text-center flex flex-wrap gap-3 justify-center">
                                        {{-- Terima --}}
                                        <form action="{{ route('applications.update', $app->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Accepted">
                                            <button type="submit"
                                                    class="bg-green-600 hover:bg-green-700 text-white px-3 py-1.5 rounded-md text-sm shadow">
                                                Terima
                                            </button>
                                        </form>

                                        {{-- Tolak --}}
                                        <form action="{{ route('applications.update', $app->id) }}" method="POST">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="status" value="Rejected">
                                            <button type="submit"
                                                    class="bg-red-600 hover:bg-red-700 text-white px-3 py-1.5 rounded-md text-sm shadow">
                                                Tolak
                                            </button>
                                        </form>

                                        {{-- Export job ini --}}
                                        <a href="{{ route('applications.exportJob', $app->job->id) }}"
                                           class="bg-blue-600 hover:bg-blue-700 text-white px-3 py-1.5 rounded-md text-sm shadow">
                                            Export Job
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center text-gray-500 py-6 text-sm">
                                        Belum ada pelamar yang terdaftar.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

            </div>
        </div>
    </div>
</x-app-layout>
