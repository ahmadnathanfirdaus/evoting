<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">Token Management</h2>
            <p class="mt-1 text-sm text-gray-700">{{ $election->name }}</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('elections.tokens.print', $election) }}" 
               class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-md shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 mr-3">
                Print Tokens
            </a>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-blue-500 rounded-md flex items-center justify-center">
                            <span class="text-white text-sm font-medium">T</span>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Total Tokens</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['total'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-green-500 rounded-md flex items-center justify-center">
                            <span class="text-white text-sm font-medium">U</span>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Used Tokens</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['used'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>

        <div class="bg-white overflow-hidden shadow rounded-lg">
            <div class="p-5">
                <div class="flex items-center">
                    <div class="flex-shrink-0">
                        <div class="w-8 h-8 bg-yellow-500 rounded-md flex items-center justify-center">
                            <span class="text-white text-sm font-medium">A</span>
                        </div>
                    </div>
                    <div class="ml-5 w-0 flex-1">
                        <dl>
                            <dt class="text-sm font-medium text-gray-500 truncate">Available Tokens</dt>
                            <dd class="text-lg font-medium text-gray-900">{{ $stats['unused'] }}</dd>
                        </dl>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Token Generation Form -->
    <div class="bg-white shadow sm:rounded-lg">
        <div class="px-4 py-5 sm:p-6">
            <h3 class="text-lg leading-6 font-medium text-gray-900">Generate New Tokens</h3>
            <div class="mt-2 max-w-xl text-sm text-gray-500">
                <p>Generate voting tokens for this election. Each token can be used once to vote.</p>
            </div>
            <form wire:submit="generateTokens" class="mt-5 sm:flex sm:items-center">
                <div class="w-full sm:max-w-xs">
                    <input type="number" 
                           wire:model="tokenCount" 
                           min="1" 
                           max="1000"
                           class="shadow-sm focus:ring-blue-500 focus:border-blue-500 block w-full sm:text-sm border-gray-300 rounded-md @error('tokenCount') border-red-300 @enderror"
                           placeholder="Number of tokens">
                </div>
                <button type="submit" 
                        class="mt-3 w-full inline-flex items-center justify-center px-4 py-2 border border-transparent shadow-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-blue-500 sm:mt-0 sm:ml-3 sm:w-auto sm:text-sm">
                    Generate Tokens
                </button>
            </form>
            @error('tokenCount')
                <p class="mt-2 text-sm text-red-600">{{ $message }}</p>
            @enderror
        </div>
    </div>

    <!-- Filters -->
    <div class="flex justify-between items-center">
        <div>
            <button wire:click="toggleShowUsed" 
                    class="inline-flex items-center px-3 py-2 border border-gray-300 shadow-sm text-sm leading-4 font-medium rounded-md text-gray-700 bg-white hover:bg-gray-50">
                {{ $showUsed ? 'Hide Used Tokens' : 'Show Used Tokens' }}
            </button>
        </div>
        <div class="text-sm text-gray-500">
            Showing {{ $showUsed ? 'all' : 'unused' }} tokens
        </div>
    </div>

    <!-- Tokens Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($tokens as $token)
                <li class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center space-x-4">
                            <div class="font-mono text-lg font-semibold {{ $token->is_used ? 'text-gray-500' : 'text-gray-900' }}">
                                {{ $token->token_code }}
                            </div>
                            <div>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    {{ $token->is_used ? 'bg-red-100 text-red-800' : 'bg-green-100 text-green-800' }}">
                                    {{ $token->is_used ? 'Used' : 'Available' }}
                                </span>
                            </div>
                        </div>
                        <div class="flex items-center space-x-4">
                            @if($token->is_used)
                                <div class="text-sm text-gray-500">
                                    Used: {{ $token->used_at->format('M d, Y H:i') }}
                                    @if($token->voter_info)
                                        <br>{{ $token->voter_info }}
                                    @endif
                                </div>
                            @else
                                <button wire:click="deleteToken({{ $token->id }})" 
                                        wire:confirm="Are you sure you want to delete this token?"
                                        class="text-red-600 hover:text-red-900 text-sm font-medium">
                                    Delete
                                </button>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-6 py-4 text-center text-gray-500">
                    No tokens found. Generate some tokens to get started.
                </li>
            @endforelse
        </ul>
    </div>

    <!-- Pagination -->
    @if($tokens->hasPages())
        <div class="mt-6">
            {{ $tokens->links() }}
        </div>
    @endif
</div>
