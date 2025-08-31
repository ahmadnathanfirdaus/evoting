@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Edit Kandidat</h1>
            <a href="{{ route('elections.candidates.index', $election) }}"
               class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                🔙 Kembali
            </a>
        </div>

        <div class="mb-6 p-4 bg-blue-50 rounded-lg">
            <h3 class="font-semibold text-blue-800">Pemilihan: {{ $election->name }}</h3>
            <p class="text-blue-600 text-sm">{{ $election->description }}</p>
        </div>

        @if ($errors->any())
            <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
                <ul class="list-disc list-inside">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <form action="{{ route('elections.candidates.update', [$election, $candidate]) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="grid md:grid-cols-2 gap-6">
                <!-- Left Column -->
                <div class="space-y-6">
                    <div>
                        <label for="name" class="block text-sm font-medium text-gray-700 mb-2">
                            Nama Kandidat *
                        </label>
                        <input type="text"
                               name="name"
                               id="name"
                               value="{{ old('name', $candidate->name) }}"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                               required>
                    </div>

                    <div>
                        <label for="order_number" class="block text-sm font-medium text-gray-700 mb-2">
                            Nomor Urut
                        </label>
                        <input type="number"
                               name="order_number"
                               id="order_number"
                               value="{{ old('order_number', $candidate->order_number) }}"
                               min="1"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>

                    <div>
                        <label for="description" class="block text-sm font-medium text-gray-700 mb-2">
                            Deskripsi / Visi Misi
                        </label>
                        <textarea name="description"
                                  id="description"
                                  rows="5"
                                  class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                                  placeholder="Masukkan visi misi atau deskripsi kandidat">{{ old('description', $candidate->description) }}</textarea>
                    </div>
                </div>

                <!-- Right Column -->
                <div class="space-y-6">
                    <!-- Current Photo -->
                    @if($candidate->photo)
                    <div>
                        <label class="block text-sm font-medium text-gray-700 mb-2">Foto Saat Ini</label>
                        <img src="{{ Storage::url($candidate->photo) }}"
                             alt="{{ $candidate->name }}"
                             class="w-full h-64 object-cover rounded-lg border">
                    </div>
                    @endif

                    <div>
                        <label for="photo" class="block text-sm font-medium text-gray-700 mb-2">
                            {{ $candidate->photo ? 'Ganti Foto' : 'Upload Foto' }}
                        </label>
                        <input type="file"
                               name="photo"
                               id="photo"
                               accept="image/*"
                               class="w-full px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500">
                        <p class="text-sm text-gray-500 mt-1">Format: JPG, PNG, JPEG. Maksimal 2MB</p>
                        @if($candidate->photo)
                        <p class="text-sm text-amber-600 mt-1">⚠️ Upload foto baru akan mengganti foto yang ada</p>
                        @endif
                    </div>

                    <!-- Photo Preview -->
                    <div id="photoPreview" class="hidden">
                        <label class="block text-sm font-medium text-gray-700 mb-2">Preview Foto Baru</label>
                        <img id="previewImage" class="w-full h-64 object-cover rounded-lg border">
                    </div>
                </div>
            </div>

            <div class="mt-8 flex justify-end space-x-4">
                <a href="{{ route('elections.candidates.index', $election) }}"
                   class="px-6 py-2 border border-gray-300 text-gray-700 rounded-lg hover:bg-gray-50">
                    Batal
                </a>
                <button type="submit"
                        class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                    💾 Update Kandidat
                </button>
            </div>
        </form>

        <!-- Voting Stats -->
        @if($candidate->votes()->exists())
        <div class="mt-8 p-4 bg-yellow-50 border border-yellow-200 rounded-lg">
            <h3 class="font-semibold text-yellow-800 mb-2">⚠️ Peringatan</h3>
            <p class="text-yellow-700 text-sm">
                Kandidat ini sudah memiliki {{ $candidate->votes()->count() }} suara.
                Perubahan data tidak akan mempengaruhi suara yang sudah masuk.
            </p>
        </div>
        @endif
    </div>
</div>

<script>
document.getElementById('photo').addEventListener('change', function(event) {
    const file = event.target.files[0];
    const preview = document.getElementById('photoPreview');
    const previewImage = document.getElementById('previewImage');

    if (file) {
        const reader = new FileReader();
        reader.onload = function(e) {
            previewImage.src = e.target.result;
            preview.classList.remove('hidden');
        };
        reader.readAsDataURL(file);
    } else {
        preview.classList.add('hidden');
    }
});
</script>
@endsection
