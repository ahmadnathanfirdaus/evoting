<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Voting - {{ $election->name }}</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <meta name="csrf-token" content="{{ csrf_token() }}">
</head>
<body class="bg-gray-100">
    <div class="min-h-screen py-8">
        <div class="max-w-4xl mx-auto px-4">
            <!-- Header -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h1 class="text-3xl font-bold text-gray-800 mb-2">{{ $election->name }}</h1>
                <p class="text-gray-600 mb-4">{{ $election->description }}</p>
                <div class="flex items-center space-x-4 text-sm text-gray-500">
                    <span>📅 {{ $election->start_date->format('d M Y H:i') }} - {{ $election->end_date->format('d M Y H:i') }}</span>
                    <span>🗳️ Pilih tepat {{ $election->max_candidates_per_vote }} kandidat</span>
                </div>
            </div>

            <!-- Token Input -->
            <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                <h2 class="text-xl font-semibold mb-4">Masukkan Token Voting</h2>
                <div class="flex space-x-4">
                    <input type="text" id="tokenInput"
                           class="flex-1 px-4 py-2 border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500"
                           placeholder="Masukkan token anda">
                    <button id="verifyButton"
                            style="position: relative; z-index: 1000;"
                            class="px-6 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700">
                        Verifikasi
                    </button>
                </div>
                <div id="tokenMessage" class="mt-2 text-sm"></div>
            </div>

            <!-- Voting Section (Hidden by default) -->
            <div id="votingSection" class="hidden">
                <div class="bg-white rounded-lg shadow-md p-6 mb-8">
                    <h2 class="text-xl font-semibold mb-4">Pilih Kandidat</h2>
                    <p class="text-gray-600 mb-4">Anda harus memilih tepat {{ $election->max_candidates_per_vote }} kandidat</p>

                    <!-- Selection Counter -->
                    <div class="mb-6 p-4 bg-blue-50 border border-blue-200 rounded-lg">
                        <div class="flex items-center justify-between">
                            <span class="text-blue-800 font-medium">Kandidat terpilih:</span>
                            <span id="selectionCounter" class="text-blue-900 font-bold text-lg">0 / {{ $election->max_candidates_per_vote }}</span>
                        </div>
                        <div class="mt-2 w-full bg-blue-200 rounded-full h-2">
                            <div id="selectionProgress" class="bg-blue-600 h-2 rounded-full transition-all duration-300" style="width: 0%"></div>
                        </div>
                    </div>

                    <div class="grid md:grid-cols-2 lg:grid-cols-3 gap-6" id="candidatesGrid">
                        @foreach($election->candidates as $candidate)
                        <div class="candidate-card border border-gray-200 rounded-lg p-4 cursor-pointer hover:shadow-md transition-all duration-300 ease-in-out transform hover:scale-105"
                             data-candidate-id="{{ $candidate->id }}">
                            @if($candidate->photo)
                            <img src="{{ Storage::url($candidate->photo) }}"
                                 alt="{{ $candidate->name }}"
                                 class="w-full h-48 object-cover rounded-lg mb-4">
                            @else
                            <div class="w-full h-48 bg-gray-200 rounded-lg mb-4 flex items-center justify-center">
                                <span class="text-gray-500">No Photo</span>
                            </div>
                            @endif

                            <div class="text-center">
                                <h3 class="text-lg font-semibold text-gray-800">{{ $candidate->name }}</h3>
                                <p class="text-sm text-gray-600 mt-2">{{ $candidate->description }}</p>
                                <div class="mt-3">
                                    <span class="inline-block bg-blue-100 text-blue-800 text-xs px-2 py-1 rounded">
                                        No. {{ $candidate->order_number }}
                                    </span>
                                </div>
                            </div>

                            <!-- Checkbox -->
                            <div class="mt-4 text-center">
                                <input type="checkbox" name="candidates[]" value="{{ $candidate->id }}"
                                       class="candidate-checkbox w-4 h-4 text-blue-600">
                                <label class="ml-2 text-sm text-gray-700">Pilih</label>
                            </div>
                        </div>
                        @endforeach
                    </div>

                    <div class="mt-8 text-center">
                        <button id="submitButton"
                                style="position: relative; z-index: 1000;"
                                class="px-8 py-3 bg-green-600 text-white rounded-lg hover:bg-green-700 font-semibold">
                            Submit Suara
                        </button>
                    </div>
                </div>
            </div>

            <!-- Success Message -->
            <div id="successMessage" class="hidden bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded mb-4">
                <strong>Sukses!</strong> Suara anda telah berhasil disimpan.
            </div>
        </div>
    </div>

    <script>
        let selectedCandidates = [];
        const maxCandidates = {{ $election->max_candidates_per_vote ?? 1 }};
        let isTokenVerified = false;
        let currentToken = '';

        console.log('JavaScript loaded! Max candidates:', maxCandidates);

        function verifyToken() {
            console.log('verifyToken function called!');
            const token = document.getElementById('tokenInput').value.trim();
            const messageDiv = document.getElementById('tokenMessage');
            const verifyButton = document.getElementById('verifyButton');

            if (!token) {
                showTokenMessage('Token tidak boleh kosong', 'error');
                return;
            }

            // Disable button and show loading
            verifyButton.disabled = true;
            verifyButton.textContent = 'Memverifikasi...';
            showTokenMessage('Memverifikasi token...', 'info');

            // Verify token with server
            fetch(`/elections/{{ $election->id }}/verify-token`, {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                },
                body: JSON.stringify({
                    token: token
                })
            })
            .then(response => response.json())
            .then(data => {
                verifyButton.disabled = false;
                verifyButton.textContent = 'Verifikasi';

                if (data.success) {
                    currentToken = token;
                    isTokenVerified = true;
                    showTokenMessage('Token valid! Silakan pilih kandidat', 'success');
                    document.getElementById('votingSection').classList.remove('hidden');
                    document.getElementById('tokenInput').disabled = true;
                } else {
                    showTokenMessage(data.error || 'Token tidak valid', 'error');
                }
            })
            .catch(error => {
                console.error('Error:', error);
                verifyButton.disabled = false;
                verifyButton.textContent = 'Verifikasi';
                showTokenMessage('Terjadi kesalahan saat memverifikasi token', 'error');
            });
        }

        function showTokenMessage(message, type) {
            const messageDiv = document.getElementById('tokenMessage');
            messageDiv.textContent = message;
            let className = 'mt-2 text-sm ';
            if (type === 'success') {
                className += 'text-green-600';
            } else if (type === 'error') {
                className += 'text-red-600';
            } else if (type === 'info') {
                className += 'text-blue-600';
            }
            messageDiv.className = className;
        }

        // Handle candidate selection
        document.addEventListener('DOMContentLoaded', function() {
            console.log('DOM loaded, setting up event listeners...');

            // Setup button event listeners
            setupButtonListeners();

            // Handle Enter key on token input
            const tokenInput = document.getElementById('tokenInput');
            if (tokenInput) {
                tokenInput.addEventListener('keypress', function(e) {
                    if (e.key === 'Enter') {
                        verifyToken();
                    }
                });
            }

            // Setup candidate selection
            setupCandidateSelection();
        });

        function setupButtonListeners() {
            console.log('Setting up button listeners...');
            const verifyBtn = document.getElementById('verifyButton');
            const submitBtn = document.getElementById('submitButton');

            if (verifyBtn) {
                // Remove any existing listeners first
                verifyBtn.removeEventListener('click', verifyToken);
                verifyBtn.addEventListener('click', function(e) {
                    console.log('Verify button clicked via event listener!');
                    verifyToken();
                });
                console.log('Verify button event listener added');

                // Test if button is accessible
                console.log('Verify button style:', window.getComputedStyle(verifyBtn).pointerEvents);
            } else {
                console.error('Verify button not found!');
            }

            if (submitBtn) {
                // Remove any existing listeners first
                submitBtn.removeEventListener('click', submitVote);
                submitBtn.addEventListener('click', function(e) {
                    console.log('Submit button clicked via event listener!');
                    submitVote();
                });
                console.log('Submit button event listener added');

                // Test if button is accessible
                console.log('Submit button style:', window.getComputedStyle(submitBtn).pointerEvents);
            } else {
                console.error('Submit button not found!');
            }
        }

        function setupCandidateSelection() {
            const checkboxes = document.querySelectorAll('.candidate-checkbox');
            const candidateCards = document.querySelectorAll('.candidate-card');

            // Setup checkbox change listeners
            checkboxes.forEach(checkbox => {
                checkbox.addEventListener('change', function() {
                    handleCandidateSelection(this);
                });
            });

            // Setup card click listeners
            candidateCards.forEach(card => {
                card.addEventListener('click', function(e) {
                    // Prevent triggering when clicking on checkbox directly
                    if (e.target.type === 'checkbox' || e.target.tagName === 'LABEL') {
                        return;
                    }

                    const checkbox = card.querySelector('.candidate-checkbox');
                    if (checkbox) {
                        checkbox.checked = !checkbox.checked;
                        // Trigger change event to use existing logic
                        checkbox.dispatchEvent(new Event('change'));
                    }
                });
            });
        }

        function handleCandidateSelection(checkbox) {
            const candidateId = checkbox.value;
            const card = checkbox.closest('.candidate-card');

            if (checkbox.checked) {
                if (selectedCandidates.length >= maxCandidates) {
                    alert(`Anda hanya boleh memilih tepat ${maxCandidates} kandidat`);
                    checkbox.checked = false;
                    return;
                }
                selectedCandidates.push(parseInt(candidateId));
                card.classList.add('ring-2', 'ring-blue-500', 'bg-blue-50');
                card.classList.remove('hover:scale-105'); // Remove hover effect when selected
            } else {
                const index = selectedCandidates.indexOf(parseInt(candidateId));
                if (index > -1) {
                    selectedCandidates.splice(index, 1);
                }
                card.classList.remove('ring-2', 'ring-blue-500', 'bg-blue-50');
                card.classList.add('hover:scale-105'); // Re-add hover effect when deselected
            }

            console.log('Selected candidates:', selectedCandidates);
            updateSelectionCounter();
        }

        function updateSelectionCounter() {
            const counter = document.getElementById('selectionCounter');
            const progress = document.getElementById('selectionProgress');

            if (counter && progress) {
                counter.textContent = `${selectedCandidates.length} / ${maxCandidates}`;
                const percentage = (selectedCandidates.length / maxCandidates) * 100;
                progress.style.width = `${percentage}%`;

                // Change color based on completion
                if (selectedCandidates.length === maxCandidates) {
                    progress.className = 'bg-green-600 h-2 rounded-full transition-all duration-300';
                    counter.className = 'text-green-900 font-bold text-lg';
                } else if (selectedCandidates.length > maxCandidates) {
                    progress.className = 'bg-red-600 h-2 rounded-full transition-all duration-300';
                    counter.className = 'text-red-900 font-bold text-lg';
                } else {
                    progress.className = 'bg-blue-600 h-2 rounded-full transition-all duration-300';
                    counter.className = 'text-blue-900 font-bold text-lg';
                }
            }
        }

        function submitVote() {
            console.log('submitVote function called!');
            if (!isTokenVerified) {
                alert('Silakan verifikasi token terlebih dahulu');
                return;
            }

            if (selectedCandidates.length !== maxCandidates) {
                alert(`Anda harus memilih tepat ${maxCandidates} kandidat. Saat ini dipilih: ${selectedCandidates.length}`);
                return;
            }

            if (confirm(`Anda akan memberikan suara untuk ${selectedCandidates.length} kandidat. Lanjutkan?`)) {
                // Send vote
                fetch(`/elections/{{ $election->id }}/vote`, {
                    method: 'POST',
                    headers: {
                        'Content-Type': 'application/json',
                        'X-CSRF-TOKEN': document.querySelector('meta[name="csrf-token"]').getAttribute('content')
                    },
                    body: JSON.stringify({
                        token: currentToken,
                        candidates: selectedCandidates
                    })
                })
                .then(response => response.json())
                .then(data => {
                    if (data.success) {
                        document.getElementById('votingSection').classList.add('hidden');
                        document.getElementById('successMessage').classList.remove('hidden');

                        // Disable token input
                        document.getElementById('tokenInput').disabled = true;
                    } else {
                        alert(data.error || 'Terjadi kesalahan');
                    }
                })
                .catch(error => {
                    console.error('Error:', error);
                    alert('Terjadi kesalahan saat menyimpan suara');
                });
            }
        }
    </script>
</body>
</html>
