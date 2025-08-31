<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                👨‍💼 Manage Admins - {{ $election->name }}
            </h2>
            <div class="flex space-x-2">
                <a href="{{ route('elections.admins.create', $election) }}"
                   class="inline-flex items-center px-4 py-2 bg-blue-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-blue-700">
                    ➕ Assign Admin
                </a>
                <a href="{{ route('elections.show', $election) }}"
                   class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                    ← Back to Election
                </a>
            </div>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">

            @if(session('success'))
                <div class="mb-4 bg-green-100 border border-green-400 text-green-700 px-4 py-3 rounded">
                    {{ session('success') }}
                </div>
            @endif

            @if(session('error'))
                <div class="mb-4 bg-red-100 border border-red-400 text-red-700 px-4 py-3 rounded">
                    {{ session('error') }}
                </div>
            @endif

            <div class="bg-white overflow-hidden shadow-sm sm:rounded-lg">
                <div class="p-6">

                    <!-- Election Info -->
                    <div class="mb-6 p-4 bg-gray-50 rounded-lg">
                        <h3 class="text-lg font-medium text-gray-900 mb-2">{{ $election->name }}</h3>
                        <p class="text-sm text-gray-600">{{ $election->description }}</p>
                        <div class="mt-2">
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($election->status === 'draft') bg-gray-100 text-gray-800
                                @elseif($election->status === 'active') bg-green-100 text-green-800
                                @else bg-red-100 text-red-800
                                @endif">
                                {{ ucfirst($election->status) }}
                            </span>
                        </div>
                    </div>

                    <!-- Quick Add Admin -->
                    @if($availableAdmins->count() > 0)
                    <div class="mb-6 p-4 bg-blue-50 rounded-lg">
                        <h4 class="text-md font-medium text-gray-900 mb-3">Quick Assign Admin</h4>
                        <form action="{{ route('elections.admins.store', $election) }}" method="POST" class="flex items-end space-x-3">
                            @csrf
                            <div class="flex-1">
                                <label for="user_id" class="block text-sm font-medium text-gray-700">Select Admin</label>
                                <select name="user_id" id="user_id" class="mt-1 block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500" required>
                                    <option value="">Choose an admin...</option>
                                    @foreach($availableAdmins as $admin)
                                        <option value="{{ $admin->id }}">{{ $admin->name }} ({{ $admin->email }})</option>
                                    @endforeach
                                </select>
                            </div>
                            <button type="submit" class="px-4 py-2 bg-blue-600 text-white rounded-md hover:bg-blue-700 text-sm font-medium">
                                Assign
                            </button>
                        </form>
                    </div>
                    @endif

                    <!-- Assigned Admins -->
                    <div>
                        <h3 class="text-lg font-medium text-gray-900 mb-4">
                            Assigned Admins ({{ $admins->total() }})
                        </h3>

                        @if($admins->count() > 0)
                            <div class="overflow-hidden shadow ring-1 ring-black ring-opacity-5 md:rounded-lg">
                                <table class="min-w-full divide-y divide-gray-300">
                                    <thead class="bg-gray-50">
                                        <tr>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Admin
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Email
                                            </th>
                                            <th class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Assigned At
                                            </th>
                                            <th class="px-6 py-3 text-right text-xs font-medium text-gray-500 uppercase tracking-wider">
                                                Actions
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="bg-white divide-y divide-gray-200">
                                        @foreach($admins as $admin)
                                            <tr class="hover:bg-gray-50">
                                                <td class="px-6 py-4 whitespace-nowrap">
                                                    <div class="flex items-center">
                                                        <div class="h-10 w-10 rounded-full bg-gray-300 flex items-center justify-center">
                                                            <span class="text-sm font-medium text-gray-600">
                                                                {{ substr($admin->name, 0, 2) }}
                                                            </span>
                                                        </div>
                                                        <div class="ml-4">
                                                            <div class="text-sm font-medium text-gray-900">{{ $admin->name }}</div>
                                                            <div class="text-sm text-gray-500">{{ $admin->role }}</div>
                                                        </div>
                                                    </div>
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-900">
                                                    {{ $admin->email }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-sm text-gray-500">
                                                    {{ $admin->pivot->created_at ? $admin->pivot->created_at->format('M d, Y H:i') : 'N/A' }}
                                                </td>
                                                <td class="px-6 py-4 whitespace-nowrap text-right text-sm font-medium">
                                                    <form action="{{ route('elections.admins.destroy', [$election, $admin->id]) }}"
                                                          method="POST"
                                                          class="inline"
                                                          onsubmit="return confirm('Are you sure you want to remove this admin?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="text-red-600 hover:text-red-900">
                                                            Remove
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>

                            <!-- Pagination -->
                            <div class="mt-6">
                                {{ $admins->links() }}
                            </div>
                        @else
                            <div class="text-center py-12">
                                <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M34 14l1.235-1.235a2 2 0 002.826 0L40 11l-1.235-1.235a2 2 0 000-2.826L40 6l-1.235-1.235a2 2 0 00-2.826 0L34 6v8zm0 0v10m0-10L32 14H22m12 0v10m0-10a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2h22a2 2 0 002-2V14z"></path>
                                </svg>
                                <h3 class="mt-2 text-sm font-medium text-gray-900">No admins assigned</h3>
                                <p class="mt-1 text-sm text-gray-500">Get started by assigning an admin to this election.</p>
                                @if($availableAdmins->count() > 0)
                                    <div class="mt-6">
                                        <a href="{{ route('elections.admins.create', $election) }}"
                                           class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                            Assign Admin
                                        </a>
                                    </div>
                                @endif
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
