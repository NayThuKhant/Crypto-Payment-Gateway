<x-filament::card>
    <div class="text-sm text-gray-700">
        Your new secret is:
    </div>
    <div class="mt-2 font-mono px-3 py-2 rounded-md bg-gray-100 border text-gray-800">
        {{ $secret }}
    </div>
    <div class="mt-4">
        <x-filament::button
            color="primary"
            x-on:click="$clipboard('{{ $secret }}'); $dispatch('notify', { title: 'Copied!' })"
        >
            Copy to Clipboard
        </x-filament::button>
    </div>
</x-filament::card>
