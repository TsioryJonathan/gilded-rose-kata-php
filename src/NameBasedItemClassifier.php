<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Name-based classification: the kata only gives us item names to work with.
 */
final class NameBasedItemClassifier implements ItemClassifier
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED_PREFIX = 'Conjured';

    public function classify(string $name): ItemCategory
    {
        return match ($name) {
            self::AGED_BRIE => ItemCategory::AgedBrie,
            self::BACKSTAGE_PASSES => ItemCategory::BackstagePass,
            self::SULFURAS => ItemCategory::Sulfuras,
            default => str_starts_with($name, self::CONJURED_PREFIX)
                ? ItemCategory::Conjured
                : ItemCategory::Normal,
        };
    }
}
