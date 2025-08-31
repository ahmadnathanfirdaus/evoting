<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            Hasil Pemilihan - {{ $election->name }}
        </h2>
    </x-slot>

<div class="container mx-auto px-4 py-8">
    <div class="bg-white rounded-lg shadow-md p-6">
        <div class="flex justify-between items-center mb-6">
            <div>
                <h1 class="text-2xl font-bold text-gray-800">Hasil Pemilihan</h1>
                <h2 class="text-xl text-gray-600">{{ $election->name }}</h2>
            </div>
            <div class="text-right">
                <p class="text-sm text-gray-500">Status: <span class="font-semibold">{{ ucfirst($election->status) }}</span></p>
                <p class="text-sm text-gray-500">Total Suara: <span class="font-semibold">{{ $totalVotes }}</span></p>
                <p class="text-sm text-gray-500">Token Digunakan: <span class="font-semibold">{{ $usedTokens }}/{{ $totalTokens }}</span></p>
            </div>
        </div>

        <!-- Statistics -->
        <div class="grid md:grid-cols-3 gap-4 mb-8">
            <div class="bg-blue-100 p-4 rounded-lg">
                <h3 class="font-semibold text-blue-800">Total Token</h3>
                <p class="text-2xl font-bold text-blue-600">{{ $totalTokens }}</p>
            </div>
            <div class="bg-green-100 p-4 rounded-lg">
                <h3 class="font-semibold text-green-800">Token Digunakan</h3>
                <p class="text-2xl font-bold text-green-600">{{ $usedTokens }}</p>
            </div>
            <div class="bg-yellow-100 p-4 rounded-lg">
                <h3 class="font-semibold text-yellow-800">Partisipasi</h3>
                <p class="text-2xl font-bold text-yellow-600">{{ $totalTokens > 0 ? round(($usedTokens / $totalTokens) * 100, 1) : 0 }}%</p>
            </div>
        </div>

        <!-- Results -->
        <h3 class="text-lg font-semibold mb-4">Hasil Per Kandidat</h3>
        <div class="space-y-4">
            @foreach($results as $index => $result)
            <div class="border border-gray-200 rounded-lg p-4">
                <div class="flex items-center justify-between">
                    <div class="flex items-center space-x-4">
                        <!-- Ranking -->
                        <div class="w-12 h-12 rounded-full flex items-center justify-center font-bold text-white
                            {{ $index === 0 ? 'bg-yellow-500' : ($index === 1 ? 'bg-gray-400' : ($index === 2 ? 'bg-orange-400' : 'bg-blue-500')) }}">
                            {{ $index + 1 }}
                        </div>

                        <!-- Photo -->
                        @if($result['candidate']->photo)
                        <img src="{{ Storage::url($result['candidate']->photo) }}"
                             alt="{{ $result['candidate']->name }}"
                             class="w-16 h-16 object-cover rounded-lg">
                        @else
                        <div class="w-16 h-16 bg-gray-200 rounded-lg flex items-center justify-center">
                            <span class="text-gray-500 text-xs">No Photo</span>
                        </div>
                        @endif

                        <!-- Info -->
                        <div>
                            <h4 class="font-semibold text-gray-800">{{ $result['candidate']->name }}</h4>
                            <p class="text-sm text-gray-600">No. {{ $result['candidate']->order_number }}</p>
                            @if($result['candidate']->description)
                            <p class="text-xs text-gray-500 mt-1">{{ Str::limit($result['candidate']->description, 100) }}</p>
                            @endif
                        </div>
                    </div>

                    <!-- Vote Count -->
                    <div class="text-right">
                        <p class="text-2xl font-bold text-gray-800">{{ $result['vote_count'] }}</p>
                        <p class="text-sm text-gray-500">suara</p>
                        @if($totalVotes > 0)
                        <p class="text-sm text-gray-500">{{ round(($result['vote_count'] / $totalVotes) * 100, 1) }}%</p>
                        @endif
                    </div>
                </div>

                <!-- Progress Bar -->
                @if($totalVotes > 0)
                <div class="mt-3">
                    <div class="w-full bg-gray-200 rounded-full h-2">
                        <div class="bg-blue-600 h-2 rounded-full" style="width: {{ ($result['vote_count'] / $totalVotes) * 100 }}%"></div>
                    </div>
                </div>
                @endif
            </div>
            @endforeach
        </div>

        <!-- Actions -->
        <div class="mt-8 flex space-x-4">
            <a href="{{ route('elections.votes.report', $election) }}"
               class="px-4 py-2 bg-blue-600 text-white rounded hover:bg-blue-700">
                📊 Laporan Detail
            </a>
            <a href="{{ route('elections.index') }}"
               class="px-4 py-2 bg-gray-600 text-white rounded hover:bg-gray-700">
                🔙 Kembali ke Daftar Pemilihan
            </a>
        </div>
    </div>
</div>
</x-app-layout>
