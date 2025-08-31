<x-app-layout>
    <x-slot name="header">
        <div class="flex justify-between items-center">
            <h2 class="font-semibold text-xl text-gray-800 leading-tight">
                {{ __('Candidates - ') . $election->name }}
            </h2>
            <a href="{{ route('elections.show', $election) }}" 
               class="text-blue-600 hover:text-blue-900 text-sm font-medium">
                ← Back to Election
            </a>
        </div>
    </x-slot>

    <div class="py-12">
        <div class="max-w-7xl mx-auto sm:px-6 lg:px-8">
            <livewire:candidates.candidate-manager :election="$election" />
        </div>
    </div>
</x-app-layout>
