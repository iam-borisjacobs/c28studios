<x-filament-widgets::widget>
    <x-filament::section
        heading="C28 Studio Quick Actions"
        description="Jump straight to the tasks you use most often to keep c28studios.dev fresh and credible."
    >
        <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-5 gap-4">
            @foreach($actions as $action)
                <a
                    href="{{ $action['url'] }}"
                    @if($action['external']) target="_blank" rel="noopener" @endif
                    class="group flex flex-col justify-between rounded-xl border border-gray-200 dark:border-white/10 bg-gray-50/70 dark:bg-white/[0.03] p-4 hover:border-emerald-500/60 hover:bg-emerald-500/[0.05] transition"
                >
                    <div>
                        <span class="inline-block px-2 py-0.5 rounded-md text-[11px] font-mono font-semibold uppercase tracking-wider bg-emerald-500/15 text-emerald-700 dark:text-emerald-400 mb-2.5">
                            {{ $action['badge'] }}
                        </span>
                        <div class="text-base font-bold text-gray-950 dark:text-white group-hover:text-emerald-600 dark:group-hover:text-emerald-400 transition mb-1">
                            {{ $action['title'] }}
                        </div>
                        <p class="text-xs text-gray-600 dark:text-gray-400 leading-relaxed">
                            {{ $action['description'] }}
                        </p>
                    </div>
                    <div class="mt-3 pt-2.5 border-t border-gray-200/70 dark:border-white/10 text-xs font-semibold text-emerald-700 dark:text-emerald-400">
                        Open &rarr;
                    </div>
                </a>
            @endforeach
        </div>
    </x-filament::section>
</x-filament-widgets::widget>
