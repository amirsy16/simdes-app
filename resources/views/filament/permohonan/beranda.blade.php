<x-filament-panels::page>
    {{-- Kartu antrean: angkanya 0 sampai tiket permohonan mengisi angka nyata. --}}
    <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-4">
        @foreach ([
            'Menunggu pemeriksaan' => 'heroicon-o-inbox-arrow-down',
            'Menunggu pejabat' => 'heroicon-o-clock',
            'Terlambat' => 'heroicon-o-exclamation-triangle',
            'Selesai hari ini' => 'heroicon-o-check-circle',
        ] as $label => $ikon)
            <x-filament::card>
                <div class="flex items-center gap-4">
                    <x-filament::icon icon="{{ $ikon }}" class="h-6 w-6 text-primary-600" />

                    <div>
                        <p class="text-sm text-gray-500 dark:text-gray-400">{{ $label }}</p>

                        <p class="text-3xl font-bold">0</p>
                    </div>
                </div>
            </x-filament::card>
        @endforeach
    </div>
</x-filament-panels::page>
