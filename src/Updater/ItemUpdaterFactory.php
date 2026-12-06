<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Chooses the ItemUpdater matching an item.
 */
final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';
    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';
    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private ItemUpdater $defaultUpdater;

    /** @var array<string, ItemUpdater> */
    private array $updatersByName;

    public function __construct()
    {
        $this->defaultUpdater = new NormalItemUpdater();
        $this->updatersByName = [
            self::AGED_BRIE => new AgedBrieUpdater(),
            self::BACKSTAGE_PASSES => new BackstagePassUpdater(),
            self::SULFURAS => new SulfurasUpdater(),
        ];
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        return $this->updatersByName[$item->name] ?? $this->defaultUpdater;
    }
}
