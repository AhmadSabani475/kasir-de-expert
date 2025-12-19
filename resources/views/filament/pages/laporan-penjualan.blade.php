<x-filament-panels::page>
    <form wire:submit="cetak">

        {{ $this->form }}

        <div class="mt-4 flex justify-end">
            <x-filament::button type="submit" icon="heroicon-o-printer">
                Cetak Laporan
            </x-filament::button>
        </div>
    </form>
</x-filament-panels::page>
