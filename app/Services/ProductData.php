<?php

namespace App\Services;

use Illuminate\Support\Collection;

class ProductData
{
    public static function all(): Collection
    {
        return collect([
            [
                'id' => 1,
                'title' => 'Беспроводные наушники',
                'description' => 'Наушники с шумоподавлением и 30 часами работы от батареи. Поддержка Bluetooth 5.3.',
                'price' => 1819000,
                'oldPrice' => 2239000,
                'category' => 'Электроника',
                'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=400&h=300&fit=crop',
                'rating' => 4.8,
                'reviews' => 234,
                'badge' => 'Хит',
            ],
            [
                'id' => 2,
                'title' => 'Смарт-часы Pro',
                'description' => 'Умные часы с GPS, пульсометром и водозащитой IP68. AMOLED дисплей 1.4".',
                'price' => 3499000,
                'oldPrice' => null,
                'category' => 'Электроника',
                'image' => 'https://images.unsplash.com/photo-1523275335684-37898b6baf30?w=400&h=300&fit=crop',
                'rating' => 4.6,
                'reviews' => 128,
                'badge' => null,
            ],
            [
                'id' => 3,
                'title' => 'Портативная колонка',
                'description' => 'Bluetooth колонка с защитой от воды IPX7. Мощный бас и 12 часов работы.',
                'price' => 839000,
                'oldPrice' => 1049000,
                'category' => 'Электроника',
                'image' => 'https://images.unsplash.com/photo-1608043152269-423dbba4e7e1?w=400&h=300&fit=crop',
                'rating' => 4.4,
                'reviews' => 89,
                'badge' => 'Скидка',
            ],
            [
                'id' => 4,
                'title' => 'Пуховик зимний',
                'description' => 'Тёплый пуховик с капюшоном для морозов до -30°C. Легкий и компактный.',
                'price' => 2239000,
                'oldPrice' => null,
                'category' => 'Одежда',
                'image' => 'https://images.unsplash.com/photo-1539533113208-f6df8cc8b543?w=400&h=300&fit=crop',
                'rating' => 4.7,
                'reviews' => 156,
                'badge' => null,
            ],
            [
                'id' => 5,
                'title' => 'Кроссовки спортивные',
                'description' => 'Удобные кроссовки для бега с амортизацией. Дышащий верх из сетки.',
                'price' => 1189000,
                'oldPrice' => 1539000,
                'category' => 'Одежда',
                'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=400&h=300&fit=crop',
                'rating' => 4.9,
                'reviews' => 312,
                'badge' => 'Хит',
            ],
            [
                'id' => 6,
                'title' => 'Худи оверсайз',
                'description' => 'Стильное худи из хлопка с капюшоном. Унисекс, размеры S-XXL.',
                'price' => 559000,
                'oldPrice' => null,
                'category' => 'Одежда',
                'image' => 'https://images.unsplash.com/photo-1556821840-3a63f95609a7?w=400&h=300&fit=crop',
                'rating' => 4.3,
                'reviews' => 67,
                'badge' => null,
            ],
            [
                'id' => 7,
                'title' => 'Рюкзак городской',
                'description' => 'Рюкзак с отделением для ноутбука до 15.6". USB-порт для зарядки.',
                'price' => 649000,
                'oldPrice' => 839000,
                'category' => 'Одежда',
                'image' => 'https://images.unsplash.com/photo-1553062407-98eeb64c6a62?w=400&h=300&fit=crop',
                'rating' => 4.5,
                'reviews' => 98,
                'badge' => null,
            ],
            [
                'id' => 8,
                'title' => 'Настольная лампа LED',
                'description' => 'Лампа с регулировкой яркости и цветовой температуры. Сенсорное управление.',
                'price' => 419000,
                'oldPrice' => null,
                'category' => 'Дом и сад',
                'image' => 'https://images.unsplash.com/photo-1513506003901-1e6a229e2d15?w=400&h=300&fit=crop',
                'rating' => 4.2,
                'reviews' => 45,
                'badge' => null,
            ],
            [
                'id' => 9,
                'title' => 'Робот-пылесос',
                'description' => 'Умный пылесос с лидаром и влажной уборкой. Управление через приложение.',
                'price' => 4199000,
                'oldPrice' => 4899000,
                'category' => 'Дом и сад',
                'image' => 'https://images.unsplash.com/photo-1589894404892-7310b92ea7a2?w=400&h=300&fit=crop',
                'rating' => 4.7,
                'reviews' => 201,
                'badge' => 'Хит',
            ],
            [
                'id' => 10,
                'title' => 'Комплект постельного белья',
                'description' => 'Сатиновое постельное белье из 100% хлопка. Размер евро.',
                'price' => 909000,
                'oldPrice' => null,
                'category' => 'Дом и сад',
                'image' => 'https://images.unsplash.com/photo-1522771739844-6a9f6d5f14af?w=400&h=300&fit=crop',
                'rating' => 4.4,
                'reviews' => 73,
                'badge' => null,
            ],
            [
                'id' => 11,
                'title' => 'Кофемашина автомат',
                'description' => 'Автоматическая кофемашина с капучинатором. 15 бар давления.',
                'price' => 4899000,
                'oldPrice' => 5599000,
                'category' => 'Дом и сад',
                'image' => 'https://images.unsplash.com/photo-1517668808822-9ebb02f2a0e6?w=400&h=300&fit=crop',
                'rating' => 4.8,
                'reviews' => 187,
                'badge' => 'Премиум',
            ],
            [
                'id' => 12,
                'title' => 'Power Bank 20000 mAh',
                'description' => 'Портативное зарядное устройство с быстрой зарядкой QC3.0 и USB-C PD.',
                'price' => 489000,
                'oldPrice' => null,
                'category' => 'Электроника',
                'image' => 'https://images.unsplash.com/photo-1609091839311-d5365f9ff1c5?w=400&h=300&fit=crop',
                'rating' => 4.1,
                'reviews' => 54,
                'badge' => null,
            ],
        ]);
    }

    public static function find(int $id): ?array
    {
        return static::all()->firstWhere('id', $id);
    }

    public static function categories(): Collection
    {
        return static::all()->pluck('category')->unique()->values();
    }
}
