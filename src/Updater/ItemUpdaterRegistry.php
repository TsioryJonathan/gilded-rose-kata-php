<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;
use GildedRose\ItemCategory;
use GildedRose\ItemClassifier;
use GildedRose\NameBasedItemClassifier;

/**
 * Picks the ItemUpdater for an item. It only maps a category to a rule;
 * deciding which category an item belongs to is the classifier's job.
 */
final class ItemUpdaterRegistry
{
    private ItemClassifier $classifier;

    private ItemUpdater $normalUpdater;
    private ItemUpdater $conjuredUpdater;
    private ItemUpdater $agedBrieUpdater;
    private ItemUpdater $backstagePassUpdater;
    private ItemUpdater $sulfurasUpdater;

    public function __construct(?ItemClassifier $classifier = null)
    {
        $this->classifier = $classifier ?? new NameBasedItemClassifier();

        $this->normalUpdater = new DegradingItemUpdater(1);
        $this->conjuredUpdater = new DegradingItemUpdater(2);
        $this->agedBrieUpdater = new AgedBrieUpdater();
        $this->backstagePassUpdater = new BackstagePassUpdater();
        $this->sulfurasUpdater = new SulfurasUpdater();
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        return match ($this->classifier->classify($item->name)) {
            ItemCategory::AgedBrie => $this->agedBrieUpdater,
            ItemCategory::BackstagePass => $this->backstagePassUpdater,
            ItemCategory::Sulfuras => $this->sulfurasUpdater,
            ItemCategory::Conjured => $this->conjuredUpdater,
            ItemCategory::Normal => $this->normalUpdater,
        };
    }
}
