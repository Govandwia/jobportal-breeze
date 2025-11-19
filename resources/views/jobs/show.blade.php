<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Detail Lowongan
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto bg-white p-8 rounded-lg shadow">
            <h3 class="text-2xl font-bold text-gray-800 mb-4">{{ $job->title }}</h3>
            <p class="text-gray-600 mb-2"><strong>Perusahaan:</strong> {{ $job->company }}</p>
            <p class="text-gray-600 mb-2"><strong>Lokasi:</strong> {{ $job->location }}</p>
            <p class="text-gray-600 mb-2"><strong>Gaji:</strong> {{ $job->salary ? 'Rp ' . number_format($job->salary, 0, ',', '.') : '-' }}</p>
            <p class="text-gray-600 mb-6"><strong>Deskripsi:</strong> {{ $job->description }}</p>

            {{-- Form Lamaran --}}
            <form action="{{ route('apply.store', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-3">
                @csrf
                <div>
                    <label class="block text-sm text-gray-600 mb-1">Upload CV (PDF/DOC/DOCX)</label>
                    <input type="file" name="cv" accept=".pdf,.doc,.docx" required class="border border-gray-300 rounded w-full p-2">
                </div>
                <button type="submit"
                        class="bg-blue-600 hover:bg-blue-700 text-white font-semibold px-4 py-2 rounded shadow transition">
                    Lamar Sekarang
                </button>
            </form>

            {{-- Tombol Kembali --}}
            <div class="mt-8">
                <a href="{{ route('jobs.index') }}"
                   class="inline-block bg-gray-100 hover:bg-gray-200 text-gray-700 font-medium px-4 py-2 rounded-md border border-gray-300 shadow-sm transition">
                    ← Kembali ke Daftar Lowongan
                </a>
            </div>
        </div>
    </div>
</x-app-layout>
