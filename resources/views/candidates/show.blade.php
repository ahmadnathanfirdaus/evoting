@extends('layouts.app')

@section('content')
<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <h1 class="text-2xl font-bold text-gray-800">Detail Kandidat</h1>
            <div class="flex space-x-2">
                <a href="{{ route('elections.candidates.edit', [$election, $candidate]) }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    ✏️ Edit
                </a>
                <a href="{{ route('elections.candidates.index', $election) }}"
                   class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                    🔙 Kembali
                </a>
            </div>
        </div>

        <div class="mb-6 p-4 bg-blue-50 rounded-lg">
            <h3 class="font-semibold text-blue-800">Pemilihan: {{ $election->name }}</h3>
            <p class="text-blue-600 text-sm">{{ $election->description }}</p>
        </div>

        <div class="grid md:grid-cols-2 gap-8">
            <!-- Candidate Info -->
            <div class="space-y-6">
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Informasi Kandidat</h3>

                    <div class="space-y-4">
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Nama</label>
                            <p class="text-lg font-semibold text-gray-800">{{ $candidate->name }}</p>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Nomor Urut</label>
                            <span class="inline-block bg-blue-100 text-blue-800 text-lg font-bold px-3 py-1 rounded-full">
                                {{ $candidate->order_number }}
                            </span>
                        </div>

                        @if($candidate->description)
                        <div>
                            <label class="block text-sm font-medium text-gray-500 mb-2">Deskripsi / Visi Misi</label>
                            <div class="bg-gray-50 p-4 rounded-lg">
                                <p class="text-gray-700 leading-relaxed">{{ $candidate->description }}</p>
                            </div>
                        </div>
                        @endif

                        <div>
                            <label class="block text-sm font-medium text-gray-500">Tanggal Ditambahkan</label>
                            <p class="text-gray-800">{{ $candidate->created_at->format('d M Y H:i') }}</p>
                        </div>

                        @if($candidate->updated_at != $candidate->created_at)
                        <div>
                            <label class="block text-sm font-medium text-gray-500">Terakhir Diupdate</label>
                            <p class="text-gray-800">{{ $candidate->updated_at->format('d M Y H:i') }}</p>
                        </div>
                        @endif
                    </div>
                </div>

                <!-- Voting Statistics -->
                <div>
                    <h3 class="text-lg font-semibold text-gray-800 mb-4">Statistik Voting</h3>
                    <div class="bg-gray-50 p-4 rounded-lg">
                        @php
                            $voteCount = $candidate->votes()->count();
                            $totalVotes = $election->votes()->count();
                            $percentage = $totalVotes > 0 ? round(($voteCount / $totalVotes) * 100, 1) : 0;
                        @endphp

                        <div class="grid grid-cols-2 gap-4">
                            <div class="text-center">
                                <p class="text-2xl font-bold text-blue-600">{{ $voteCount }}</p>
                                <p class="text-sm text-gray-600">Total Suara</p>
                            </div>
                            <div class="text-center">
                                <p class="text-2xl font-bold text-green-600">{{ $percentage }}%</p>
                                <p class="text-sm text-gray-600">Persentase</p>
                            </div>
                        </div>

                        @if($totalVotes > 0)
                        <div class="mt-4">
                            <div class="w-full bg-gray-200 rounded-full h-3">
                                <div class="bg-blue-600 h-3 rounded-full transition-all duration-300"
                                     style="width: {{ $percentage }}%"></div>
                            </div>
                        </div>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Candidate Photo -->
            <div>
                <h3 class="text-lg font-semibold text-gray-800 mb-4">Foto Kandidat</h3>

                @if($candidate->photo)
                <div class="relative">
                    <img src="{{ Storage::url($candidate->photo) }}"
                         alt="{{ $candidate->name }}"
                         class="w-full max-w-md mx-auto rounded-lg shadow-lg">

                    <!-- Download button -->
                    <a href="{{ Storage::url($candidate->photo) }}"
                       download="{{ $candidate->name }}_photo.jpg"
                       class="absolute top-2 right-2 bg-black bg-opacity-50 text-white p-2 rounded-full hover:bg-opacity-70 transition-all">
                        📥
                    </a>
                </div>
                @else
                <div class="w-full max-w-md mx-auto h-96 bg-gray-200 rounded-lg flex items-center justify-center">
                    <div class="text-center">
                        <div class="text-6xl text-gray-400 mb-4">👤</div>
                        <p class="text-gray-500">Belum ada foto</p>
                        <a href="{{ route('elections.candidates.edit', [$election, $candidate]) }}"
                           class="inline-block mt-2 text-blue-600 hover:text-blue-800 text-sm">
                            Upload foto →
                        </a>
                    </div>
                </div>
                @endif
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="mt-8 pt-6 border-t border-gray-200 flex justify-between items-center">
            <div class="text-sm text-gray-500">
                @if($candidate->votes()->exists())
                    ⚠️ Kandidat ini memiliki {{ $candidate->votes()->count() }} suara dan tidak dapat dihapus
                @else
                    Kandidat ini belum memiliki suara dan dapat dihapus
                @endif
            </div>

            <div class="flex space-x-2">
                @if(!$candidate->votes()->exists())
                <form action="{{ route('elections.candidates.destroy', [$election, $candidate]) }}"
                      method="POST"
                      onsubmit="return confirm('Yakin ingin menghapus kandidat ini?')"
                      class="inline">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                            class="px-4 py-2 bg-red-600 text-white rounded hover:bg-red-700">
                        🗑️ Hapus Kandidat
                    </button>
                </form>
                @endif
            </div>
        </div>
    </div>
</div>
@endsection
