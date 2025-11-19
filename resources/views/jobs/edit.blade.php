<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            {{ __('Edit Lowongan') }}
        </h2>
    </x-slot>

    <div class="py-8">
        <div class="max-w-4xl mx-auto sm:px-6 lg:px-8">
            <div class="bg-white shadow-lg rounded-2xl p-8 border border-gray-200">

                {{-- Judul section --}}
                <h3 class="text-lg font-semibold text-gray-700 mb-6">Perbarui Data Lowongan Pekerjaan</h3>

                {{-- Notifikasi error --}}
                @if ($errors->any())
                    <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-4">
                        <strong>Terjadi kesalahan!</strong>
                        <ul class="mt-2 list-disc list-inside text-sm">
                            @foreach ($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                {{-- Form edit --}}
                <form action="{{ route('jobs.update', $job->id) }}" method="POST" enctype="multipart/form-data" class="space-y-5">
                    @csrf
                    @method('PUT')

                    <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                        <div>
                            <label for="title" class="block text-sm font-medium text-gray-700 mb-1">Judul Lowongan</label>
                            <input type="text" name="title" id="title" value="{{ old('title', $job->title) }}"
                                class="form-control w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label for="company" class="block text-sm font-medium text-gray-700 mb-1">Nama Perusahaan</label>
                            <input type="text" name="company" id="company" value="{{ old('company', $job->company) }}"
                                class="form-control w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label for="location" class="block text-sm font-medium text-gray-700 mb-1">Lokasi</label>
                            <input type="text" name="location" id="location" value="{{ old('location', $job->location) }}"
                                class="form-control w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label for="salary" class="block text-sm font-medium text-gray-700 mb-1">Gaji</label>
                            <input type="number" name="salary" id="salary" value="{{ old('salary', $job->salary) }}"
                                class="form-control w-full border-gray-300 rounded-md shadow-sm">
                        </div>

                        <div>
                            <label for="job_type" class="block text-sm font-medium text-gray-700 mb-1">Jenis Pekerjaan</label>
                            <select name="job_type" id="job_type" class="form-select w-full border-gray-300 rounded-md shadow-sm">
                                <option value="">Pilih Jenis Pekerjaan</option>
                                <option value="Full-time" {{ old('job_type', $job->job_type) == 'Full-time' ? 'selected' : '' }}>Full-time</option>
                                <option value="Part-time" {{ old('job_type', $job->job_type) == 'Part-time' ? 'selected' : '' }}>Part-time</option>
                            </select>
                        </div>

                        <div>
                            <label for="logo" class="block text-sm font-medium text-gray-700 mb-1">Logo Perusahaan</label>
                            <input type="file" name="logo" id="logo" class="form-control w-full border-gray-300 rounded-md shadow-sm">
                            @if ($job->logo)
                                <div class="mt-2">
                                    <img src="{{ asset('storage/' . $job->logo) }}" alt="Logo" class="w-24 h-24 object-cover rounded-md border">
                                    <p class="text-xs text-gray-500 mt-1">Logo saat ini</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-1">Deskripsi Pekerjaan</label>
                        <textarea name="description" id="description" rows="5" class="form-control w-full border-gray-300 rounded-md shadow-sm">{{ old('description', $job->description) }}</textarea>
                    </div>

                    <div class="flex justify-end pt-4 space-x-3">
                        <a href="{{ route('jobs.index') }}" class="bg-gray-200 hover:bg-gray-300 text-gray-800 font-medium py-2 px-4 rounded-md">Kembali</a>
                        <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white font-medium py-2 px-4 rounded-md shadow">
                            Update Lowongan
                        </button>
                    </div>
                </form>

            </div>
        </div>
    </div>
</x-app-layout>
