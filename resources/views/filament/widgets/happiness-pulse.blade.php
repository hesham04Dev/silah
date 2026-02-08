<x-filament-widgets::widget>
    <x-filament::section>
        <div class="space-y-8 py-2">
            <div class="text-center max-w-2xl mx-auto">
                <h2 class="text-xl font-semibold tracking-tight text-gray-950 dark:text-white">
                   {{___("How is your week going")}}
                </h2>
                <p class="mt-2 text-sm italic text-gray-500 dark:text-gray-400">
                    "{{ $this->getDynamicMessage() }}"
                </p>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-2 gap-8 divide-y md:divide-y-0 md:divide-x divide-gray-200 dark:divide-gray-800">
                
                <div class="space-y-4 flex flex-col items-center justify-center">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">{{ ___("Current Vibe") }}</span>
                    <div class="flex justify-center gap-4 lg:gap-6">
                        @foreach([
                            '1' => ['icon' => '😡', 'label' => ___('Frustrated')],
                            '2' => ['icon' => '😔', 'label' => ___('Sad')],
                            '3' => ['icon' => '😐', 'label' => ___('Neutral')],
                            '4' => ['icon' => '🙂', 'label' => ___('Happy')],
                            '5' => ['icon' => '🤩', 'label' => ___('Great')]
                        ] as $value => $mood)
                            <button 
                                wire:click="submitMood({{ $value }})" 
                                title="{{ $mood['label'] }}"
                                class="group flex flex-col items-center transition-all hover:scale-110 active:scale-95"
                            >
                                <span class="text-4xl drop-shadow-sm">{{ $mood['icon'] }}</span>
                                <span class="text-[10px] mt-1 opacity-0 group-hover:opacity-100 transition-opacity text-gray-500 font-medium">
                                    {{ $mood['label'] }}
                                </span>
                            </button>
                        @endforeach
                    </div>
                </div>

                <div class="space-y-4 flex flex-col items-center pt-8 md:pt-0 md:pl-8">
                    <span class="text-xs font-bold uppercase tracking-wider text-gray-400">{{ ___("Would you recommend us") }}</span>
                    <div class="flex flex-wrap justify-center gap-1">
                        @foreach(range(0, 10) as $score)
                            @php
                                $color = match(true) {
                                    $score <= 6 => 'hover:bg-red-50 hover:text-red-600 border-red-100',
                                    $score <= 8 => 'hover:bg-yellow-50 hover:text-yellow-600 border-yellow-100',
                                    default => 'hover:bg-green-50 hover:text-green-600 border-green-100',
                                };
                            @endphp
                            <button 
                                wire:click="submitEnps({{ $score }})"
                                class="w-8 h-8 md:w-9 md:h-9 flex items-center justify-center rounded-lg border text-sm font-semibold transition-colors {{ $color }} dark:border-gray-700 dark:hover:bg-gray-800"
                            >
                                {{ $score }}
                            </button>
                        @endforeach
                    </div>
                    <div class="flex justify-between w-full max-w-[280px] text-[10px] font-medium text-gray-400">
                        <span>{{ ___("Not Likely") }}</span>
                        <span>{{ ___("Highly Likely") }}</span>
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap items-center justify-center gap-3 pt-4 border-t border-gray-100 dark:border-gray-800">
                <x-filament::button 
    tag="a" 
    href="{{ route('filament.r_panel.resources.reports.create') }}"
    color="gray" 
    icon="heroicon-m-megaphone" 
    labeled-from="md"
    size="sm"
    class="rounded-full"
>
    {{ ___("Report Issue") }}
</x-filament::button>

<x-filament::button 
    tag="a" 
    href="{{ route('filament.r_panel.resources.suggestions.create') }}"
    color="gray" 
    icon="heroicon-m-light-bulb" 
    labeled-from="md"
    size="sm"
    class="rounded-full"
>
    {{ ___("Suggestion") }}
</x-filament::button>
            </div>
        </div>
    </x-filament::section>
</x-filament-widgets::widget>