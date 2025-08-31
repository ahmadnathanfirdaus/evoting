<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                ➕ Assign Admin - {{ $election->name }}
            </h2>
            <a href="{{ route('elections.admins.index', $election) }}"
               class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                ← Back to Admins
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-3xl mx-auto sm:px-6 lg:px-8">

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
                    </div>

                    @if($availableAdmins->count() > 0)
                        <form action="{{ route('elections.admins.store', $election) }}" method="POST">
                            @csrf

                            <div class="mb-6">
                                <label for="user_id" class="block text-sm font-medium text-gray-700 mb-2">
                                    Select Admin to Assign
                                </label>
                                <select name="user_id" id="user_id"
                                        class="block w-full border-gray-300 rounded-md shadow-sm focus:ring-blue-500 focus:border-blue-500"
                                        required>
                                    <option value="">Choose an admin...</option>
                                    @foreach($availableAdmins as $admin)
                                        <option value="{{ $admin->id }}">
                                            {{ $admin->name }} ({{ $admin->email }})
                                        </option>
                                    @endforeach
                                </select>
                                @error('user_id')
                                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <!-- Available Admins Preview -->
                            <div class="mb-6">
                                <h4 class="text-md font-medium text-gray-900 mb-3">Available Admins</h4>
                                <div class="space-y-3">
                                    @foreach($availableAdmins as $admin)
                                        <div class="flex items-center p-3 border border-gray-200 rounded-lg hover:bg-gray-50">
                                            <div class="h-8 w-8 rounded-full bg-gray-300 flex items-center justify-center">
                                                <span class="text-xs font-medium text-gray-600">
                                                    {{ substr($admin->name, 0, 2) }}
                                                </span>
                                            </div>
                                            <div class="ml-3 flex-1">
                                                <div class="text-sm font-medium text-gray-900">{{ $admin->name }}</div>
                                                <div class="text-sm text-gray-500">{{ $admin->email }}</div>
                                            </div>
                                            <div class="text-xs text-gray-400">{{ $admin->role }}</div>
                                        </div>
                                    @endforeach
                                </div>
                            </div>

                            <div class="flex justify-end space-x-3">
                                <a href="{{ route('elections.admins.index', $election) }}"
                                   class="px-4 py-2 border border-gray-300 rounded-md text-sm font-medium text-gray-700 hover:bg-gray-50">
                                    Cancel
                                </a>
                                <button type="submit"
                                        class="px-4 py-2 bg-blue-600 border border-transparent rounded-md text-sm font-medium text-white hover:bg-blue-700">
                                    Assign Admin
                                </button>
                            </div>
                        </form>
                    @else
                        <div class="text-center py-12">
                            <svg class="mx-auto h-12 w-12 text-gray-300" fill="none" stroke="currentColor" viewBox="0 0 48 48">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M34 14l1.235-1.235a2 2 0 002.826 0L40 11l-1.235-1.235a2 2 0 000-2.826L40 6l-1.235-1.235a2 2 0 00-2.826 0L34 6v8zm0 0v10m0-10L32 14H22m12 0v10m0-10a2 2 0 00-2-2H8a2 2 0 00-2 2v14a2 2 0 002 2h22a2 2 0 002-2V14z"></path>
                            </svg>
                            <h3 class="mt-2 text-sm font-medium text-gray-900">No available admins</h3>
                            <p class="mt-1 text-sm text-gray-500">All admins have already been assigned to this election, or there are no admin users in the system.</p>
                            <div class="mt-6">
                                <a href="{{ route('elections.admins.index', $election) }}"
                                   class="inline-flex items-center px-4 py-2 border border-transparent shadow-sm text-sm font-medium rounded-md text-white bg-blue-600 hover:bg-blue-700">
                                    Back to Admins
                                </a>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</x-app-layout>
