<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Picks the ItemUpdater matching an item name.
 */
final class ItemUpdaterRegistry
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';
    private const CONJURED_PREFIX = 'Conjured';

    private ItemUpdater $defaultUpdater;
    private ItemUpdater $conjuredUpdater;

    /** @var array<string, ItemUpdater> */
    private array $updatersByName;

    public function __construct()
    {
        $this->defaultUpdater = new DegradingItemUpdater(1);
        $this->conjuredUpdater = new DegradingItemUpdater(2);
        $this->updatersByName = [
            self::AGED_BRIE => new AgedBrieUpdater(),
            self::BACKSTAGE_PASSES => new BackstagePassUpdater(),
            self::SULFURAS => new SulfurasUpdater(),
        ];
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        $updater = $this->updatersByName[$item->name] ?? null;
        if ($updater !== null) {
            return $updater;
        }

        return str_starts_with($item->name, self::CONJURED_PREFIX)
            ? $this->conjuredUpdater
            : $this->defaultUpdater;
    }
}
