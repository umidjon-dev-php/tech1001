<?php

use Livewire\Component;
use Livewire\Attributes\Computed;
use App\Services\ProductData;
use Flux\Flux;

new class extends Component
{
    public string $search = '';
    public string $selectedCategory = '';
    public string $sortBy = 'default';
    public int $perPage = 8;
    public array $cart = [];

    #[Computed]
    public function products()
    {
        $products = ProductData::all();

        if ($this->search) {
            $search = mb_strtolower($this->search);
            $products = $products->filter(fn($p) =>
                str_contains(mb_strtolower($p['title']), $search) ||
                str_contains(mb_strtolower($p['description']), $search)
            );
        }

        if ($this->selectedCategory) {
            $products = $products->where('category', $this->selectedCategory);
        }

        $products = match ($this->sortBy) {
            'price_asc' => $products->sortBy('price'),
            'price_desc' => $products->sortByDesc('price'),
            'rating' => $products->sortByDesc('rating'),
            'name' => $products->sortBy('title'),
            default => $products,
        };

        return $products->values();
    }

    #[Computed]
    public function visibleProducts()
    {
        return $this->products->take($this->perPage);
    }

    #[Computed]
    public function totalCount(): int
    {
        return $this->products->count();
    }

    #[Computed]
    public function hasMore(): bool
    {
        return $this->products->count() > $this->perPage;
    }

    #[Computed]
    public function categories()
    {
        return ProductData::categories();
    }

    public function loadMore(): void
    {
        $this->perPage += 8;
    }

    public function selectCategory(string $category): void
    {
        $this->selectedCategory = $this->selectedCategory === $category ? '' : $category;
        $this->perPage = 8;
    }

    public function selectProduct(int $productId): void
    {
        $this->dispatch('product-selected', productId: $productId);
    }

    public function addToCart(int $productId): void
    {
        $product = ProductData::find($productId);
        if ($product) {
            $this->cart[$productId] = ($this->cart[$productId] ?? 0) + 1;
            $this->dispatch('cart-updated', count: array_sum($this->cart));
            Flux::toast(variant: 'success', text: "{$product['title']} добавлен в корзину");
        }
    }

    public function resetFilters(): void
    {
        $this->search = '';
        $this->selectedCategory = '';
        $this->sortBy = 'default';
        $this->perPage = 8;
    }
};
?>

<div class="space-y-6">
    {{-- Hero Search Section --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-br from-blue-600 via-indigo-600 to-purple-700 p-6 sm:p-8 lg:p-10">
        <div class="absolute inset-0 bg-[url('data:image/svg+xml;base64,PHN2ZyB3aWR0aD0iNjAiIGhlaWdodD0iNjAiIHZpZXdCb3g9IjAgMCA2MCA2MCIgeG1sbnM9Imh0dHA6Ly93d3cudzMub3JnLzIwMDAvc3ZnIj48ZyBmaWxsPSJub25lIiBmaWxsLXJ1bGU9ImV2ZW5vZGQiPjxnIGZpbGw9IiNmZmYiIGZpbGwtb3BhY2l0eT0iMC4wNSI+PHBhdGggZD0iTTM2IDE0VjZIOHYyOGgyOFYxNGgtMnYxNkgxMFY4aDI0djZoMnoiLz48L2c+PC9nPjwvc3ZnPg==')] opacity-50"></div>
        <div class="relative">
            <h1 class="text-2xl sm:text-3xl lg:text-4xl font-bold text-white mb-2">Каталог товаров</h1>
            <p class="text-blue-100 text-sm sm:text-base mb-6">Livewire 4 + FluxUI + Tailwind CSS</p>

            <div class="max-w-2xl">
                <div class="relative">
                    <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none">
                        <svg class="w-5 h-5 text-zinc-400" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                        </svg>
                    </div>
                    <input
                        wire:model.live.debounce.300ms="search"
                        type="text"
                        placeholder="Поиск товаров..."
                        class="w-full pl-12 pr-4 py-3.5 bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl text-white placeholder-blue-200 focus:outline-none focus:ring-2 focus:ring-white/30 focus:bg-white/15 transition-all text-sm sm:text-base"
                    />
                    @if($search)
                        <button wire:click="$set('search', '')" class="absolute inset-y-0 right-0 pr-4 flex items-center text-blue-200 hover:text-white transition-colors">
                            <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Filter Bar --}}
    <div class="flex flex-col sm:flex-row sm:items-center gap-4">
        <div class="flex-1 overflow-x-auto">
            <div class="flex items-center gap-2 pb-1">
                <button
                    wire:click="$set('selectedCategory', '')"
                    class="shrink-0 px-4 py-2 rounded-full text-sm font-medium transition-all {{ !$selectedCategory ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25' : 'bg-white dark:bg-zinc-800/80 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-700/80 border border-zinc-200 dark:border-zinc-700' }}"
                >
                    Все
                </button>
                @foreach ($this->categories as $category)
                    <button
                        wire:click="selectCategory('{{ $category }}')"
                        class="shrink-0 px-4 py-2 rounded-full text-sm font-medium transition-all {{ $selectedCategory === $category ? 'bg-blue-600 text-white shadow-lg shadow-blue-500/25' : 'bg-white dark:bg-zinc-800/80 text-zinc-600 dark:text-zinc-400 hover:bg-zinc-100 dark:hover:bg-zinc-700/80 border border-zinc-200 dark:border-zinc-700' }}"
                    >
                        {{ $category }}
                    </button>
                @endforeach
            </div>
        </div>

        <div class="flex items-center gap-2 shrink-0">
            <flux:select wire:model.live="sortBy" size="sm" class="min-w-[160px]">
                <flux:select.option value="default">По умолчанию</flux:select.option>
                <flux:select.option value="price_asc">Цена ↑</flux:select.option>
                <flux:select.option value="price_desc">Цена ↓</flux:select.option>
                <flux:select.option value="rating">По рейтингу</flux:select.option>
                <flux:select.option value="name">По названию</flux:select.option>
            </flux:select>

            <div class="hidden sm:flex items-center gap-1.5 px-3 py-1.5 bg-white dark:bg-zinc-800/80 rounded-xl border border-zinc-200 dark:border-zinc-700 text-sm text-zinc-500 dark:text-zinc-400">
                <span class="font-semibold text-zinc-900 dark:text-white">{{ $this->totalCount }}</span>
                <span>товаров</span>
            </div>

            @if ($selectedCategory || $search || $sortBy !== 'default')
                <button wire:click="resetFilters" class="p-2 rounded-xl text-zinc-400 hover:text-red-500 hover:bg-red-50 dark:hover:bg-red-950/30 transition-all" title="Сбросить фильтры">
                    <svg class="w-5 h-5" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" d="M6 18 18 6M6 6l12 12" /></svg>
                </button>
            @endif
        </div>
    </div>

    {{-- Product Grid --}}
    @if ($this->visibleProducts->isEmpty())
        <div class="flex flex-col items-center justify-center py-16 sm:py-24">
            <div class="w-20 h-20 bg-zinc-100 dark:bg-zinc-800 rounded-2xl flex items-center justify-center mb-6">
                <svg class="w-10 h-10 text-zinc-300 dark:text-zinc-600" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" d="m21 21-5.197-5.197m0 0A7.5 7.5 0 1 0 5.196 5.196a7.5 7.5 0 0 0 10.607 10.607Z" />
                </svg>
            </div>
            <h3 class="text-lg font-semibold text-zinc-900 dark:text-white mb-1">Ничего не найдено</h3>
            <p class="text-zinc-500 dark:text-zinc-400 text-sm mb-6">Попробуйте изменить параметры поиска</p>
            <flux:button wire:click="resetFilters" variant="primary" size="sm">
                Сбросить фильтры
            </flux:button>
        </div>
    @else
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 xl:grid-cols-4 gap-4 sm:gap-5 lg:gap-6">
            @foreach ($this->visibleProducts as $product)
                <div wire:key="product-{{ $product['id'] }}" class="group">
                    <div class="relative bg-white dark:bg-zinc-900/80 rounded-2xl border border-zinc-200/80 dark:border-zinc-800/80 overflow-hidden transition-all duration-300 hover:shadow-xl hover:shadow-zinc-200/50 dark:hover:shadow-zinc-950/50 hover:-translate-y-1 hover:border-zinc-300 dark:hover:border-zinc-700">
                        {{-- Image --}}
                        <div class="relative aspect-[4/3] overflow-hidden cursor-pointer" wire:click="selectProduct({{ $product['id'] }})">
                            <img
                                src="{{ $product['image'] }}"
                                alt="{{ $product['title'] }}"
                                class="w-full h-full object-cover transition-transform duration-500 group-hover:scale-110"
                                loading="lazy"
                            />
                            <div class="absolute inset-0 bg-gradient-to-t from-black/20 to-transparent opacity-0 group-hover:opacity-100 transition-opacity duration-300"></div>

                            @if($product['badge'])
                                <div class="absolute top-3 left-3">
                                    <span class="px-2.5 py-1 text-xs font-bold rounded-lg
                                        {{ $product['badge'] === 'Хит' ? 'bg-emerald-500 text-white' : '' }}
                                        {{ $product['badge'] === 'Скидка' ? 'bg-red-500 text-white' : '' }}
                                        {{ $product['badge'] === 'Премиум' ? 'bg-amber-500 text-white' : '' }}
                                        {{ !in_array($product['badge'], ['Хит', 'Скидка', 'Премиум']) ? 'bg-blue-500 text-white' : '' }}
                                    ">{{ $product['badge'] }}</span>
                                </div>
                            @endif

                            <div class="absolute inset-0 flex items-center justify-center opacity-0 group-hover:opacity-100 transition-all duration-300">
                                <span class="px-4 py-2 bg-white/90 dark:bg-zinc-900/90 backdrop-blur-sm text-zinc-900 dark:text-white text-sm font-medium rounded-xl shadow-lg transform translate-y-2 group-hover:translate-y-0 transition-transform duration-300">
                                    Быстрый просмотр
                                </span>
                            </div>
                        </div>

                        {{-- Content --}}
                        <div class="p-4 space-y-3">
                            <div class="flex items-center justify-between">
                                <span class="text-xs font-medium text-zinc-400 dark:text-zinc-500 uppercase tracking-wider">{{ $product['category'] }}</span>
                                <div class="flex items-center gap-1">
                                    <svg class="w-3.5 h-3.5 text-amber-400" fill="currentColor" viewBox="0 0 20 20"><path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" /></svg>
                                    <span class="text-xs font-semibold text-zinc-700 dark:text-zinc-300">{{ $product['rating'] }}</span>
                                    <span class="text-xs text-zinc-400 dark:text-zinc-500">({{ $product['reviews'] }})</span>
                                </div>
                            </div>

                            <h3 class="font-semibold text-zinc-900 dark:text-white text-sm leading-snug line-clamp-1 cursor-pointer group-hover:text-blue-600 dark:group-hover:text-blue-400 transition-colors" wire:click="selectProduct({{ $product['id'] }})">
                                {{ $product['title'] }}
                            </h3>

                            <div class="flex items-end justify-between pt-1">
                                <div>
                                    <span class="text-lg font-bold text-zinc-900 dark:text-white">
                                        {{ number_format($product['price'], 0, '.', ' ') }} сўм
                                    </span>
                                    @if($product['oldPrice'])
                                        <span class="ml-1.5 text-xs text-zinc-400 line-through">
                                            {{ number_format($product['oldPrice'], 0, '.', ' ') }} сўм
                                        </span>
                                    @endif
                                </div>
                                <button
                                    wire:click="addToCart({{ $product['id'] }})"
                                    class="p-2 rounded-xl bg-blue-600 hover:bg-blue-700 text-white shadow-lg shadow-blue-500/25 opacity-0 group-hover:opacity-100 translate-y-1 group-hover:translate-y-0 transition-all duration-300 active:scale-95"
                                    title="В корзину"
                                >
                                    <svg class="w-4 h-4" fill="none" viewBox="0 0 24 24" stroke-width="2" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 0 0-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 0 0-16.536-1.84M7.5 14.25 5.106 5.272M6 20.25a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Zm12.75 0a.75.75 0 1 1-1.5 0 .75.75 0 0 1 1.5 0Z" />
                                    </svg>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if ($this->hasMore)
            <div class="flex justify-center pt-8">
                <flux:button wire:click="loadMore" variant="subtle" size="sm" class="px-8">
                    <span wire:loading.remove wire:target="loadMore">Показать ещё</span>
                    <span wire:loading wire:target="loadMore" class="flex items-center gap-2">
                        <svg class="animate-spin w-4 h-4" fill="none" viewBox="0 0 24 24"><circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle><path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path></svg>
                        Загрузка...
                    </span>
                </flux:button>
            </div>
        @endif
    @endif

    {{-- Stats at bottom --}}
    <livewire:product-stats lazy />

    {{-- Product Detail Modal --}}
    <livewire:product-detail />
</div>