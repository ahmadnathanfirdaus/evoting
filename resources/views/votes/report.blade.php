<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Laporan Voting - {{ $election->name }}
        </h2>
    </x-slot>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Laporan Detail Voting</h1>
                <h2 class="text-xl text-gray-600">{{ $election->name }}</h2>
            </div>
            <div class="flex space-x-2">
                <button onclick="window.print()" class="px-4 py-2 bg-green-600 text-white rounded hover:bg-green-700">
                    🖨️ Print
                </button>
                <a href="{{ route('elections.votes.results', $election) }}"
                   class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                    📊 Lihat Hasil
                </a>
            </div>
        </div>

        <!-- Election Info -->
        <div class="mb-8 p-4 bg-gray-50 rounded-lg">
            <div class="grid md:grid-cols-2 gap-4">
                <div>
                    <h3 class="font-semibold text-gray-700">Informasi Pemilihan</h3>
                    <p class="text-sm text-gray-600">Judul: {{ $election->name }}</p>
                    <p class="text-sm text-gray-600">Deskripsi: {{ $election->description }}</p>
                    <p class="text-sm text-gray-600">Maksimal Kandidat: {{ $election->max_candidates_per_vote }}</p>
                </div>
                <div>
                    <h3 class="font-semibold text-gray-700">Periode Voting</h3>
                    <p class="text-sm text-gray-600">Mulai: {{ $election->start_date->format('d M Y H:i') }}</p>
                    <p class="text-sm text-gray-600">Berakhir: {{ $election->end_date->format('d M Y H:i') }}</p>
                    <p class="text-sm text-gray-600">Status: {{ ucfirst($election->status) }}</p>
                </div>
            </div>
        </div>

        <!-- Vote Details -->
        <h3 class="text-lg font-semibold mb-4">Detail Suara ({{ $votes->count() }} total)</h3>

        @if($votes->count() > 0)
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto border-collapse border border-gray-300">
                <thead class="bg-gray-100">
                    <tr>
                        <th class="border border-gray-300 px-4 py-2 text-left">No</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Token</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Waktu Vote</th>
                        <th class="border border-gray-300 px-4 py-2 text-left">Kandidat Dipilih</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($votes as $index => $vote)
                    <tr class="{{ $index % 2 === 0 ? 'bg-white' : 'bg-gray-50' }}">
                        <td class="border border-gray-300 px-4 py-2">{{ $index + 1 }}</td>
                        <td class="border border-gray-300 px-4 py-2 font-mono">{{ $vote->token->token_code }}</td>
                        <td class="border border-gray-300 px-4 py-2">{{ $vote->voted_at->format('d M Y H:i:s') }}</td>
                        <td class="border border-gray-300 px-4 py-2">
                            @foreach($vote->candidates as $candidate)
                            <div class="flex items-center space-x-2 mb-1">
                                <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                    No. {{ $candidate->order_number }}
                                </span>
                                <span class="text-sm">{{ $candidate->name }}</span>
                            </div>
                            @endforeach
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
        @else
        <div class="text-center py-8">
            <p class="text-gray-500">Belum ada suara yang masuk</p>
        </div>
        @endif

        <!-- Candidate Summary -->
        @if($election->candidates->count() > 0)
        <div class="mt-8">
            <h3 class="text-lg font-semibold mb-4">Ringkasan Per Kandidat</h3>
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-4">
                @foreach($election->candidates as $candidate)
                <div class="border border-gray-200 rounded-lg p-4">
                    <div class="flex items-center space-x-3">
                        @if($candidate->photo)
                        <img src="{{ Storage::url($candidate->photo) }}"
                             alt="{{ $candidate->name }}"
                             class="w-12 h-12 object-cover rounded">
                        @else
                        <div class="w-12 h-12 bg-gray-200 rounded flex items-center justify-center">
                            <span class="text-gray-500 text-xs">No Photo</span>
                        </div>
                        @endif
                        <div class="flex-1">
                            <h4 class="font-semibold text-gray-800">{{ $candidate->name }}</h4>
                            <p class="text-sm text-gray-600">No. {{ $candidate->order_number }}</p>
                        </div>
                        <div class="text-right">
                            <p class="text-lg font-bold text-blue-600">{{ $candidate->votes()->count() }}</p>
                            <p class="text-xs text-gray-500">suara</p>
                        </div>
                    </div>
                </div>
                @endforeach
            </div>
        </div>
        @endif

        <!-- Actions -->
        <div class="mt-8 flex space-x-4 print:hidden">
            <a href="{{ route('elections.index') }}"
               class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                🔙 Kembali ke Daftar Pemilihan
            </a>
        </div>
    </div>
</div>

<style>
@media print {
    body { font-size: 12px; }
    .print\:hidden { display: none !important; }
    .container { max-width: none; margin: 0; padding: 0; }
}
</style>
</x-app-layout>
