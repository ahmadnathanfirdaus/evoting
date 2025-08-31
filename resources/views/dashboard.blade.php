<x-app-layout>
    <x-slot name="header">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">
            🗳️ {{ __('E-Voting Dashboard') }}
        </h2>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-6">

            <!-- Welcome Message -->
            <div class="bg-gradient-to-r from-blue-500 to-purple-600 overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6 text-white">
                    <div class="flex items-center justify-between">
                        <div>
                            <h3 class="text-2xl font-bold">Selamat Datang, {{ Auth::user()->name }}! 👋</h3>
                            <p class="mt-2 text-blue-100">
                                @if(Auth::user()->isSuperadmin())
                                    Anda masuk sebagai <span class="font-semibold">Superadmin</span> - Kelola semua pemilihan
                                @elseif(Auth::user()->isAdmin())
                                    Anda masuk sebagai <span class="font-semibold">Admin</span> - Kelola pemilihan yang ditugaskan
                                @else
                                    Selamat datang di sistem e-voting
                                @endif
                            </p>
                        </div>
                        <div class="text-6xl opacity-20">
                            @if(Auth::user()->isSuperadmin())
                                👑
                            @elseif(Auth::user()->isAdmin())
                                👨‍💼
                            @else
                                👤
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            @php
                $user = Auth::user();

                if ($user->isSuperadmin()) {
                    $elections = \App\Models\Election::with(['candidates', 'tokens', 'votes'])->get();
                    $myElections = $elections;
                } elseif ($user->isAdmin()) {
                    $myElections = $user->adminElections()->with(['candidates', 'tokens', 'votes'])->get();
                    $elections = \App\Models\Election::with(['candidates', 'tokens', 'votes'])->get();
                } else {
                    $elections = collect();
                    $myElections = collect();
                }

                $totalElections = $elections->count();
                $activeElections = $elections->where('status', 'active')->count();
                $totalVotes = $elections->sum(fn($e) => $e->votes->count());
                $totalTokens = $elections->sum(fn($e) => $e->tokens->count());
                $usedTokens = $elections->sum(fn($e) => $e->tokens->where('is_used', true)->count());
            @endphp

            <!-- Statistics Cards -->
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
                <!-- Total Elections -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-3xl">🗳️</div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Total Pemilihan</div>
                                <div class="text-2xl font-bold text-gray-900">{{ $totalElections }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Active Elections -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-3xl">✅</div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Pemilihan Aktif</div>
                                <div class="text-2xl font-bold text-green-600">{{ $activeElections }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Total Votes -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-3xl">📊</div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Total Suara</div>
                                <div class="text-2xl font-bold text-blue-600">{{ $totalVotes }}</div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Participation Rate -->
                <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                    <div class="p-6">
                        <div class="flex items-center">
                            <div class="flex-shrink-0">
                                <div class="text-3xl">📈</div>
                            </div>
                            <div class="ml-4">
                                <div class="text-sm font-medium text-gray-500">Partisipasi</div>
                                <div class="text-2xl font-bold text-purple-600">
                                    {{ $totalTokens > 0 ? round(($usedTokens / $totalTokens) * 100, 1) : 0 }}%
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Quick Actions -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">🚀 Aksi Cepat</h3>
                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-4">
                        @if(Auth::user()->isSuperadmin())
                        <a href="{{ route('elections.create') }}" class="flex items-center p-4 bg-blue-50 rounded-lg hover:bg-blue-100 transition-colors">
                            <div class="text-2xl mr-3">➕</div>
                            <div>
                                <div class="font-medium text-blue-900">Buat Pemilihan Baru</div>
                                <div class="text-sm text-blue-600">Tambah pemilihan baru</div>
                            </div>
                        </a>
                        @endif

                        <a href="{{ route('elections.index') }}" class="flex items-center p-4 bg-green-50 rounded-lg hover:bg-green-100 transition-colors">
                            <div class="text-2xl mr-3">📋</div>
                            <div>
                                <div class="font-medium text-green-900">Kelola Pemilihan</div>
                                <div class="text-sm text-green-600">Lihat semua pemilihan</div>
                            </div>
                        </a>

                        @if($myElections->where('status', 'active')->count() > 0)
                        <a href="{{ route('vote.index') }}" class="flex items-center p-4 bg-purple-50 rounded-lg hover:bg-purple-100 transition-colors">
                            <div class="text-2xl mr-3">🗳️</div>
                            <div>
                                <div class="font-medium text-purple-900">Test Voting</div>
                                <div class="text-sm text-purple-600">Coba voting public</div>
                            </div>
                        </a>
                        @endif

                        <a href="{{ route('profile.edit') }}" class="flex items-center p-4 bg-gray-50 rounded-lg hover:bg-gray-100 transition-colors">
                            <div class="text-2xl mr-3">⚙️</div>
                            <div>
                                <div class="font-medium text-gray-900">Pengaturan Profil</div>
                                <div class="text-sm text-gray-600">Edit profil anda</div>
                            </div>
                        </a>
                    </div>
                </div>
            </div>

            @if($myElections->count() > 0)
            <!-- My Elections -->
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="text-lg font-semibold text-gray-900">
                            @if(Auth::user()->isSuperadmin())
                                📊 Semua Pemilihan
                            @else
                                📊 Pemilihan Saya
                            @endif
                        </h3>
                        <a href="{{ route('elections.index') }}" class="text-blue-600 hover:text-blue-800 text-sm font-medium">
                            Lihat Semua →
                        </a>
                    </div>

                    <div class="space-y-4">
                        @foreach($myElections->take(5) as $election)
                        <div class="border border-gray-200 rounded-lg p-4 hover:border-blue-300 transition-colors">
                            <div class="flex items-center justify-between">
                                <div class="flex-1">
                                    <div class="flex items-center space-x-3">
                                        <h4 class="font-medium text-gray-900">{{ $election->name }}</h4>
                                        <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                            @if($election->status === 'active') bg-green-100 text-green-800
                                            @elseif($election->status === 'draft') bg-yellow-100 text-yellow-800
                                            @else bg-red-100 text-red-800 @endif">
                                            {{ ucfirst($election->status) }}
                                        </span>
                                    </div>
                                    <div class="mt-2 grid grid-cols-2 md:grid-cols-4 gap-4 text-sm text-gray-600">
                                        <div>👥 {{ $election->candidates->count() }} kandidat</div>
                                        <div>🎫 {{ $election->tokens->count() }} token</div>
                                        <div>📊 {{ $election->votes->count() }} suara</div>
                                        <div>📅 {{ $election->start_date->format('d M Y') }}</div>
                                    </div>
                                </div>
                                <div class="flex space-x-2">
                                    @if($election->status === 'active')
                                    <a href="{{ route('elections.vote', $election) }}"
                                       class="text-blue-600 hover:text-blue-800 text-sm font-medium"
                                       target="_blank">
                                        Vote
                                    </a>
                                    <a href="{{ route('elections.votes.results', $election) }}"
                                       class="text-green-600 hover:text-green-800 text-sm font-medium">
                                        Hasil
                                    </a>
                                    @endif
                                    <a href="{{ route('elections.show', $election) }}"
                                       class="text-gray-600 hover:text-gray-800 text-sm font-medium">
                                        Detail
                                    </a>
                                </div>
                            </div>
                        </div>
                        @endforeach
                    </div>
                </div>
            </div>
            @endif

            <!-- Recent Activity -->
            @if($totalVotes > 0)
            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">
                    <h3 class="text-lg font-semibold text-gray-900 mb-4">📈 Aktivitas Terbaru</h3>
                    @php
                        $recentVotes = \App\Models\Vote::with(['election', 'candidates'])
                            ->whereIn('election_id', $myElections->pluck('id'))
                            ->orderBy('voted_at', 'desc')
                            ->take(5)
                            ->get();
                    @endphp

                    <div class="space-y-3">
                        @forelse($recentVotes as $vote)
                        <div class="flex items-center space-x-4 text-sm">
                            <div class="text-2xl">🗳️</div>
                            <div class="flex-1">
                                <div class="text-gray-900">
                                    Suara masuk untuk <span class="font-medium">{{ $vote->election->name }}</span>
                                </div>
                                <div class="text-gray-500">
                                    {{ $vote->candidates->count() }} kandidat dipilih • {{ $vote->created_at->diffForHumans() }}
                                </div>
                            </div>
                        </div>
                        @empty
                        <div class="text-center text-gray-500 py-4">
                            Belum ada aktivitas voting terbaru
                        </div>
                        @endforelse
                    </div>
                </div>
            </div>
            @endif
        </div>
    </div>
</x-app-layout>
