<div class="space-y-6">
    <!-- Header -->
    <div class="sm:flex sm:items-center sm:justify-between">
        <div>
            <h2 class="text-xl font-semibold text-gray-900">Elections</h2>
            <p class="mt-1 text-sm text-gray-700">Manage all elections in the system</p>
        </div>
        <div class="mt-4 sm:mt-0">
            <a href="{{ route('elections.create') }}" 
               class="inline-flex items-center px-4 py-2 border border-transparent rounded-md shadow-sm text-sm font-medium text-white bg-blue-600 hover:bg-blue-700">
                Create Election
            </a>
        </div>
    </div>

    <!-- Filters -->
    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
        <div>
            <label for="search" class="block text-sm font-medium text-gray-700">Search</label>
            <input type="text" 
                   wire:model.live="search" 
                   placeholder="Search elections..."
                   class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
        </div>
        <div>
            <label for="status" class="block text-sm font-medium text-gray-700">Status</label>
            <select wire:model.live="statusFilter" 
                    class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500">
                <option value="">All Status</option>
                <option value="draft">Draft</option>
                <option value="active">Active</option>
                <option value="ended">Ended</option>
            </select>
        </div>
    </div>

    <!-- Elections Table -->
    <div class="bg-white shadow overflow-hidden sm:rounded-md">
        <ul role="list" class="divide-y divide-gray-200">
            @forelse($elections as $election)
                <li class="px-6 py-4">
                    <div class="flex items-center justify-between">
                        <div class="flex-1 min-w-0">
                            <div class="flex items-center space-x-3">
                                <h3 class="text-sm font-medium text-gray-900 truncate">
                                    {{ $election->name }}
                                </h3>
                                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                    @if($election->status === 'draft') bg-gray-100 text-gray-800
                                    @elseif($election->status === 'active') bg-green-100 text-green-800
                                    @else bg-red-100 text-red-800
                                    @endif">
                                    {{ ucfirst($election->status) }}
                                </span>
                            </div>
                            <div class="mt-1">
                                <p class="text-sm text-gray-600">{{ $election->description }}</p>
                                <p class="text-xs text-gray-500 mt-1">
                                    Created by {{ $election->creator->name }} • 
                                    {{ $election->start_date->format('M d, Y') }} - {{ $election->end_date->format('M d, Y') }}
                                </p>
                            </div>
                        </div>
                        <div class="flex items-center space-x-2">
                            <a href="{{ route('elections.show', $election) }}" 
                               class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                                View
                            </a>
                            @if($election->status === 'draft')
                                <a href="{{ route('elections.edit', $election) }}" 
                                   class="text-green-600 hover:text-green-900 text-sm font-medium">
                                    Edit
                                </a>
                                <button wire:click="deleteElection({{ $election->id }})" 
                                        wire:confirm="Are you sure you want to delete this election?"
                                        class="text-red-600 hover:text-red-900 text-sm font-medium">
                                    Delete
                                </button>
                            @endif
                        </div>
                    </div>
                </li>
            @empty
                <li class="px-6 py-4 text-center text-gray-500">
                    No elections found.
                </li>
            @endforelse
        </ul>
    </div>

    <!-- Pagination -->
    <div class="mt-6">
        {{ $elections->links() }}
    </div>
</div>
