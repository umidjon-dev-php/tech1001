<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use Livewire\Attributes\Lazy;
use App\Services\ProductData;

new #[Lazy] class extends Component
{
    #[Computed]
    public function stats(): array
    {
        $products = ProductData::all();

        $byCategory = $products->groupBy('category')->map(function ($items, $category) {
            return [
                'category' => $category,
                'count' => $items->count(),
                'avgPrice' => (int) round($items->avg('price')),
                'minPrice' => $items->min('price'),
                'maxPrice' => $items->max('price'),
            ];
        })->values()->all();

        return [
            'total' => $products->count(),
            'avgPrice' => (int) round($products->avg('price')),
            'minPrice' => $products->min('price'),
            'maxPrice' => $products->max('price'),
            'byCategory' => $byCategory,
        ];
    }
};
?>

@placeholder
    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4 animate-pulse">
        @for ($i = 0; $i < 4; $i++)
            <div class="p-4 bg-white dark:bg-zinc-800/80 rounded-2xl border border-zinc-200/80 dark:border-zinc-800/80">
                <div class="h-3 bg-zinc-200 dark:bg-zinc-700 rounded w-2/3 mb-3"></div>
                <div class="h-6 bg-zinc-200 dark:bg-zinc-700 rounded w-1/2"></div>
            </div>
        @endfor
    </div>
@endplaceholder

<div class="space-y-4">
    <h3 class="text-sm font-semibold text-zinc-500 dark:text-zinc-400 uppercase tracking-wider">Аналитика каталога</h3>

    <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
        {{-- Total --}}
        <div class="p-4 bg-white dark:bg-zinc-900/80 rounded-2xl border border-zinc-200/80 dark:border-zinc-800/80">
            <div class="flex items-center gap-2 mb-2">
                <div class="p-1.5 rounded-lg bg-blue-50 dark:bg-blue-950/30">
                    <svg class="w-4 h-4 text-blue-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m20.25 7.5-.625 10.632a2.25 2.25 0 0 1-2.247 2.118H6.622a2.25 2.25 0 0 1-2.247-2.118L3.75 7.5M10 11.25h4M3.375 7.5h17.25c.621 0 1.125-.504 1.125-1.125v-1.5c0-.621-.504-1.125-1.125-1.125H3.375c-.621 0-1.125.504-1.125 1.125v1.5c0 .621.504 1.125 1.125 1.125Z" /></svg>
                </div>
                <span class="text-xs text-zinc-500 dark:text-zinc-400">Товаров</span>
            </div>
            <span class="text-2xl font-bold text-zinc-900 dark:text-white">{{ $this->stats['total'] }}</span>
        </div>

        {{-- Avg Price --}}
        <div class="p-4 bg-white dark:bg-zinc-900/80 rounded-2xl border border-zinc-200/80 dark:border-zinc-800/80">
            <div class="flex items-center gap-2 mb-2">
                <div class="p-1.5 rounded-lg bg-emerald-50 dark:bg-emerald-950/30">
                    <svg class="w-4 h-4 text-emerald-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6v12m-3-2.818.879.659c1.171.879 3.07.879 4.242 0 1.172-.879 1.172-2.303 0-3.182C13.536 12.219 12.768 12 12 12c-.725 0-1.45-.22-2.003-.659-1.106-.879-1.106-2.303 0-3.182s2.9-.879 4.006 0l.415.33M21 12a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z" /></svg>
                </div>
                <span class="text-xs text-zinc-500 dark:text-zinc-400">Средняя</span>
            </div>
            <span class="text-2xl font-bold text-zinc-900 dark:text-white">{{ number_format($this->stats['avgPrice'], 0, '.', ' ') }}</span>
            <span class="text-xs text-zinc-400"> сўм</span>
        </div>

        {{-- Min Price --}}
        <div class="p-4 bg-white dark:bg-zinc-900/80 rounded-2xl border border-zinc-200/80 dark:border-zinc-800/80">
            <div class="flex items-center gap-2 mb-2">
                <div class="p-1.5 rounded-lg bg-amber-50 dark:bg-amber-950/30">
                    <svg class="w-4 h-4 text-amber-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 5.25 7.5 7.5 7.5-7.5m-15 6 7.5 7.5 7.5-7.5" /></svg>
                </div>
                <span class="text-xs text-zinc-500 dark:text-zinc-400">Мин.</span>
            </div>
            <span class="text-2xl font-bold text-zinc-900 dark:text-white">{{ number_format($this->stats['minPrice'], 0, '.', ' ') }}</span>
            <span class="text-xs text-zinc-400"> сўм</span>
        </div>

        {{-- Max Price --}}
        <div class="p-4 bg-white dark:bg-zinc-900/80 rounded-2xl border border-zinc-200/80 dark:border-zinc-800/80">
            <div class="flex items-center gap-2 mb-2">
                <div class="p-1.5 rounded-lg bg-purple-50 dark:bg-purple-950/30">
                    <svg class="w-4 h-4 text-purple-500" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="m4.5 18.75 7.5-7.5 7.5 7.5m-15-6 7.5-7.5 7.5 7.5" /></svg>
                </div>
                <span class="text-xs text-zinc-500 dark:text-zinc-400">Макс.</span>
            </div>
            <span class="text-2xl font-bold text-zinc-900 dark:text-white">{{ number_format($this->stats['maxPrice'], 0, '.', ' ') }}</span>
            <span class="text-xs text-zinc-400"> сўм</span>
        </div>
    </div>

    {{-- Categories breakdown --}}
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-3">
        @foreach ($this->stats['byCategory'] as $catStat)
            <div class="flex items-center justify-between p-3 bg-white dark:bg-zinc-900/80 rounded-xl border border-zinc-200/80 dark:border-zinc-800/80">
                <div>
                    <span class="text-sm font-medium text-zinc-900 dark:text-white">{{ $catStat['category'] }}</span>
                    <div class="text-xs text-zinc-400 dark:text-zinc-500">{{ $catStat['count'] }} товаров • ∅ {{ number_format($catStat['avgPrice'], 0, '.', ' ') }} сўм</div>
                </div>
                <span class="text-xs font-medium px-2 py-1 bg-zinc-100 dark:bg-zinc-800 text-zinc-600 dark:text-zinc-400 rounded-lg">
                    {{ number_format($catStat['minPrice'], 0, '.', ' ') }}–{{ number_format($catStat['maxPrice'], 0, '.', ' ') }} сўм
                </span>
            </div>
        @endforeach
    </div>
</div>