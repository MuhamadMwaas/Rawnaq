<x-filament-panels::page>
    <form wire:submit="save" class="w-full">
        {{ $this->form }}

        <div class="fi-form-actions mt-4">
            @foreach ($this->getFormActions() as $action)
                {{ $action }}
            @endforeach
        </div>
    </form>

    @php
        // Register the form via Livewire's property injection
    @endphp
</x-filament-panels::page>
