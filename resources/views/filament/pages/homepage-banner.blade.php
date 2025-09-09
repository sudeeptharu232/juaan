<x-filament-panels::page>
    <form wire:submit.prevent="save">
        {{ $this->form }}

      
        <div class="mt-4 space-y-2">
            @foreach ($this->getFormActions() as $action)
                <div class="w-full mt-2">
                    {{ $action->render() }}
                </div>
            @endforeach
        </div>
    </form>
</x-filament-panels::page>
