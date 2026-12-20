<x-filament-panels::page>
    <form wire:submit="save" class="space-y-6">
        {{ $this->form }}

        <div class="flex items-center justify-between gap-4 pt-2">
            <p class="text-sm text-gray-500 dark:text-gray-400">
                Changes apply immediately to your live public website without touching code.
            </p>

            <x-filament::button type="submit" size="lg" icon="heroicon-o-check-circle">
                Save Studio Settings
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
