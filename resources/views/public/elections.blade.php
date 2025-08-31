<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting - Daftar Pemilihan</title>
    <script src="https://cdn.tailwindcss.com"></script>
</head>
<body class="bg-gray-100">
    <div class="min-h-screen py-8">
        <div class="max-w-6xl mx-auto px-4">
            <!-- Header -->
            <div class="text-center mb-8">
                <h1 class="text-4xl font-bold text-gray-800 mb-2">🗳️ E-Voting System</h1>
                <p class="text-gray-600">Pilih pemilihan yang sedang aktif untuk memberikan suara</p>
            </div>

            @if($activeElections->count() > 0)
            <!-- Active Elections -->
            <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6">
                @foreach($activeElections as $election)
                <div class="bg-white rounded-lg shadow-md overflow-hidden hover:shadow-lg transition-shadow">
                    <div class="p-6">
                        <div class="flex items-center justify-between mb-4">
                            <h2 class="text-xl font-semibold text-gray-800">{{ $election->name }}</h2>
                            <span class="bg-green-100 text-green-800 text-xs px-2 py-1 rounded-full font-medium">
                                AKTIF
                            </span>
                        </div>

                        @if($election->description)
                        <p class="text-gray-600 mb-4 text-sm">{{ Str::limit($election->description, 120) }}</p>
                        @endif

                        <div class="space-y-2 mb-6">
                            <div class="flex items-center text-sm text-gray-500">
                                <span class="w-4 h-4 mr-2">📅</span>
                                <span>{{ $election->start_date->format('d M Y H:i') }} - {{ $election->end_date->format('d M Y H:i') }}</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <span class="w-4 h-4 mr-2">👥</span>
                                <span>{{ $election->candidates()->count() }} kandidat</span>
                            </div>
                            <div class="flex items-center text-sm text-gray-500">
                                <span class="w-4 h-4 mr-2">🎯</span>
                                <span>Pilih tepat {{ $election->max_candidates_per_vote }} kandidat</span>
                            </div>
                        </div>

                        <!-- Voting Stats -->
                        @php
                            $totalTokens = $election->tokens()->count();
                            $usedTokens = $election->tokens()->where('is_used', true)->count();
                            $participationRate = $totalTokens > 0 ? round(($usedTokens / $totalTokens) * 100, 1) : 0;
                        @endphp

                        <div class="bg-gray-50 p-3 rounded-lg mb-4">
                            <div class="flex justify-between items-center text-sm">
                                <span class="text-gray-600">Partisipasi</span>
                                <span class="font-semibold">{{ $usedTokens }}/{{ $totalTokens }} ({{ $participationRate }}%)</span>
                            </div>
                            <div class="w-full bg-gray-200 rounded-full h-2 mt-2">
                                <div class="bg-blue-600 h-2 rounded-full transition-all" style="width: {{ $participationRate }}%"></div>
                            </div>
                        </div>

                        <a href="{{ route('elections.vote', $election) }}"
                           class="block w-full text-center bg-blue-600 text-white py-3 rounded-lg hover:bg-blue-700 transition-colors font-semibold">
                            🗳️ VOTE SEKARANG
                        </a>
                    </div>
                </div>
                @endforeach
            </div>

            @else
            <!-- No Active Elections -->
            <div class="text-center py-16">
                <div class="text-6xl mb-4">🗳️</div>
                <h2 class="text-2xl font-bold text-gray-600 mb-2">Tidak Ada Pemilihan Aktif</h2>
                <p class="text-gray-500 mb-6">Saat ini tidak ada pemilihan yang sedang berlangsung.</p>
                <a href="/" class="inline-block bg-blue-600 text-white px-6 py-3 rounded-lg hover:bg-blue-700">
                    Kembali ke Beranda
                </a>
            </div>
            @endif

            <!-- Footer -->
            <div class="text-center mt-12 pt-8 border-t border-gray-200">
                <p class="text-gray-500 text-sm">
                    © {{ date('Y') }} E-Voting System. Powered by Laravel & Livewire.
                </p>
                <div class="mt-2">
                    <a href="/login" class="text-blue-600 hover:text-blue-800 text-sm">Admin Login</a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
