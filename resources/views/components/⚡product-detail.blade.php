<?php

use Livewire\Component;
use Livewire\Attributes\On;
use App\Services\ProductData;
use Flux\Flux;

new class extends Component
{
    public bool $showModal = false;
    public ?array $product = null;
    public int $quantity = 1;

    #[On('product-selected')]
    public function showProduct(int $productId): void
    {
        $this->product = ProductData::find($productId);
        $this->quantity = 1;
        $this->showModal = true;
    }

    public function closeModal(): void
    {
        $this->showModal = false;
        $this->product = null;
    }

    public function increment(): void
    {
        if ($this->quantity < 10) $this->quantity++;
    }

    public function decrement(): void
    {
        if ($this->quantity > 1) $this->quantity--;
    }

    public function addToCart(): void
    {
        if ($this->product) {
            $this->dispatch('cart-updated', count: $this->quantity);
            Flux::toast(variant: 'success', text: "{$this->product['title']} ({$this->quantity} шт.) добавлен в корзину");
        }
    }

    public function buyNow(): void
    {
        if ($this->product) {
            Flux::toast(variant: 'success', text: "Заказ оформлен! {$this->product['title']} × {$this->quantity}");
            $this->showModal = false;
        }
    }
};
?>

<div>
    <flux:modal wire:model="showModal" class="max-w-3xl !p-0">
        @if ($product)
            <div class="grid grid-cols-1 md:grid-cols-2">
                {{-- Left: Image --}}
                <div class="relative aspect-square md:aspect-auto overflow-hidden rounded-t-xl md:rounded-l-xl md:rounded-tr-none">
                    <img
                        src="{{ $product['image'] }}"
                        alt="{{ $product['title'] }}"
                        class="w-full h-full object-cover"
                    />
                    @if($product['badge'])
                        <div class="absolute top-4 left-4">
                            <span class="px-3 py-1 text-xs font-bold rounded-lg
                                {{ $product['badge'] === 'Хит' ? 'bg-emerald-500 text-white' : '' }}
                                {{ $product['badge'] === 'Скидка' ? 'bg-red-500 text-white' : '' }}
                                {{ $product['badge'] === 'Премиум' ? 'bg-amber-500 text-white' : '' }}
                                {{ !in_array($product['badge'], ['Хит', 'Скидка', 'Премиум']) ? 'bg-blue-500 text-white' : '' }}
                            ">{{ $product['badge'] }}</span>
                        </div>
                    @endif
                </div>

                {{-- Right: Info --}}
                <div class="p-6 space-y-5 flex flex-col">
                    <div>
                        <span class="text-xs font-medium text-zinc-400 dark:text-zinc-500 uppercase tracking-wider">{{ $product['category'] }}</span>
                        <h2 class="text-xl font-bold text-zinc-900 dark:text-white mt-1">{{ $product['title'] }}</h2>
                    </div>

                    {{-- Rating --}}
                    <div class="flex items-center gap-2">
                        <div class="flex items-center gap-0.5">
                            @for ($i = 1; $i <= 5; $i++)
                                <svg class="w-4 h-4 {{ $i <= round($product['rating']) ? 'text-amber-400' : 'text-zinc-200 dark:text-zinc-700' }}" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                            @endfor
                        </div>
                        <span class="text-sm font-semibold text-zinc-700 dark:text-zinc-300">{{ $product['rating'] }}</span>
                        <span class="text-sm text-zinc-400 dark:text-zinc-500">({{ $product['reviews'] }} отзывов)</span>
                    </div>

                    <p class="text-sm text-zinc-600 dark:text-zinc-400 leading-relaxed flex-1">
                        {{ $product['description'] }}
                    </p>

                    {{-- Price --}}
                    <div class="space-y-1">
                        <div class="flex items-baseline gap-2">
                            <span class="text-2xl font-bold text-zinc-900 dark:text-white">
                                {{ number_format($product['price'], 0, '.', ' ') }} сўм
                            </span>
                            @if($product['oldPrice'])
                                <span class="text-base text-zinc-400 line-through">
                                    {{ number_format($product['oldPrice'], 0, '.', ' ') }} сўм
                                </span>
                                <span class="text-xs font-semibold text-red-500 bg-red-50 dark:bg-red-950/30 px-2 py-0.5 rounded-md">
                                    -{{ round(100 - ($product['price'] / $product['oldPrice'] * 100)) }}%
                                </span>
                            @endif
                        </div>
                    </div>

                    <flux:separator />

                    {{-- Quantity --}}
                    <div class="flex items-center gap-4">
                        <span class="text-sm font-medium text-zinc-700 dark:text-zinc-300">Количество</span>
                        <div class="flex items-center gap-0 border border-zinc-200 dark:border-zinc-700 rounded-xl overflow-hidden">
                            <button wire:click="decrement" class="px-3 py-2 text-zinc-500 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors text-sm font-bold">−</button>
                            <span class="px-4 py-2 text-sm font-semibold text-zinc-900 dark:text-white min-w-[40px] text-center border-x border-zinc-200 dark:border-zinc-700">{{ $quantity }}</span>
                            <button wire:click="increment" class="px-3 py-2 text-zinc-500 hover:text-zinc-900 dark:hover:text-white hover:bg-zinc-100 dark:hover:bg-zinc-800 transition-colors text-sm font-bold">+</button>
                        </div>
                    </div>

                    {{-- Actions --}}
                    <div class="flex gap-3 pt-2">
                        <flux:button wire:click="addToCart" variant="subtle" class="flex-1">
                            В корзину
                        </flux:button>
                        <flux:button wire:click="buyNow" variant="primary" class="flex-1">
                            Купить сейчас
                        </flux:button>
                    </div>
                </div>
            </div>
        @endif
    </flux:modal>
</div>