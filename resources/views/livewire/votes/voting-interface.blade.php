<div class="max-w-6xl mx-auto p-6">
    <!-- Election Header -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $election->name }}</h1>
        <p class="text-gray-600 mb-4">{{ $election->description }}</p>
        <div class="flex flex-wrap items-center gap-4 text-sm text-gray-500">
            <span class="flex items-center">
                📅 {{ $election->start_date->format('d M Y H:i') }} - {{ $election->end_date->format('d M Y H:i') }}
            </span>
            <span class="flex items-center">
                🗳️ Maksimal {{ $election->max_candidates }} kandidat
            </span>
            <span class="flex items-center">
                👥 {{ $candidates->count() }} kandidat tersedia
            </span>
        </div>
    </div>

    @if (session()->has('success'))
        <div class="bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-6">
            {{ session('success') }}
        </div>
    @endif

    @if (session()->has('error'))
        <div class="bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded mb-6">
            {{ session('error') }}
        </div>
    @endif

    @if(!$hasVoted)
    <!-- Token Verification Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <h2 class="text-xl font-semibold mb-4">Verifikasi Token</h2>
        <div class="flex flex-col sm:flex-row gap-4">
            <input type="text"
                   wire:model="token"
                   placeholder="Masukkan token voting Anda"
                   class="flex-1 px-4 py-3 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                   @if($isTokenVerified) disabled @endif>

            @if(!$isTokenVerified)
            <button wire:click="verifyToken"
                    class="px-6 py-3 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition-colors">
                Verifikasi Token
            </button>
            @endif
        </div>

        @if($tokenMessage)
        <div class="mt-3 text-sm {{ $tokenMessageType === 'success' ? 'text-green-600' : 'text-red-600' }}">
            {{ $tokenMessage }}
        </div>
        @endif
    </div>

    @if($isTokenVerified)
    <!-- Candidate Selection Section -->
    <div class="bg-white rounded-lg shadow-md p-6 mb-8">
        <div class="flex justify-between items-center mb-6">
            <h2 class="text-xl font-semibold">Pilih Kandidat</h2>
            <div class="text-sm text-gray-600">
                Dipilih: <span class="font-semibold">{{ count($selectedCandidates) }}</span> / {{ $election->max_candidates }}
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-6">
            @foreach($candidates as $candidate)
            <div class="candidate-card border rounded-lg p-4 cursor-pointer transition-all duration-200 hover:shadow-lg
                        {{ in_array($candidate->id, $selectedCandidates) ? 'ring-2 ring-blue-500 bg-blue-50' : 'border-gray-200 hover:border-blue-300' }}"
                 wire:click="toggleCandidate({{ $candidate->id }})">

                <!-- Candidate Photo -->
                <div class="mb-4">
                    @if($candidate->photo)
                    <img src="{{ Storage::url($candidate->photo) }}"
                         alt="{{ $candidate->name }}"
                         class="w-full h-48 object-cover rounded-lg">
                    @else
                    <div class="w-full h-48 bg-gray-200 rounded-lg flex items-center justify-center">
                        <div class="text-center">
                            <div class="text-4xl text-gray-400 mb-2">👤</div>
                            <span class="text-gray-500 text-sm">No Photo</span>
                        </div>
                    </div>
                    @endif
                </div>

                <!-- Candidate Info -->
                <div class="text-center">
                    <h3 class="text-lg font-semibold text-gray-800 mb-2">{{ $candidate->name }}</h3>

                    @if($candidate->description)
                    <p class="text-sm text-gray-600 mb-3 line-clamp-3">{{ $candidate->description }}</p>
                    @endif

                    <div class="flex justify-center items-center space-x-2 mb-3">
                        <span class="bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded-full font-medium">
                            No. {{ $candidate->order_number }}
                        </span>
                    </div>

                    <!-- Selection Indicator -->
                    <div class="flex justify-center">
                        @if(in_array($candidate->id, $selectedCandidates))
                        <div class="flex items-center text-blue-600">
                            ✓ <span class="ml-1 text-sm font-medium">Dipilih</span>
                        </div>
                        @else
                        <div class="text-gray-400 text-sm">Klik untuk memilih</div>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        </div>

        <!-- Submit Button -->
        @if(count($selectedCandidates) > 0)
        <div class="mt-8 text-center">
            <button wire:click="submitVote"
                    onclick="return confirm('Apakah Anda yakin dengan pilihan ini? Pilihan tidak dapat diubah setelah submit.')"
                    class="px-8 py-4 bg-green-600 text-white rounded-lg hover:bg-green-700 transition-colors font-semibold text-lg">
                🗳️ Submit Suara ({{ count($selectedCandidates) }} kandidat)
            </button>
        </div>
        @endif
    </div>
    @endif

    @else
    <!-- Success State -->
    <div class="bg-white rounded-lg shadow-md p-8 text-center">
        <div class="text-6xl mb-4">✅</div>
        <h2 class="text-2xl font-bold text-green-600 mb-2">Suara Berhasil Disimpan!</h2>
        <p class="text-gray-600 mb-6">Terima kasih telah berpartisipasi dalam pemilihan ini.</p>
        <p class="text-sm text-gray-500">Token Anda telah digunakan dan tidak dapat digunakan lagi.</p>
    </div>
    @endif
</div>

<style>
.line-clamp-3 {
    display: -webkit-box;
    -webkit-line-clamp: 3;
    -webkit-box-orient: vertical;
    overflow: hidden;
}

.candidate-card:hover {
    transform: translateY(-2px);
}

.candidate-card.selected {
    transform: translateY(-2px);
    box-shadow: 0 10px 25px rgba(59, 130, 246, 0.15);
}
</style>
