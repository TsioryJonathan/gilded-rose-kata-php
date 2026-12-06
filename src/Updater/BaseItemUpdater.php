<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Template of a daily update: change the quality, decrease the sell-in date,
 * then adjust the quality a second time if the item has expired.
 * Subclasses only describe how quality evolves.
 */
abstract class BaseItemUpdater implements ItemUpdater
{
    private const MIN_QUALITY = 0;
    private const MAX_QUALITY = 50;

    final public function update(Item $item): void
    {
        $this->updateQualityForTheDay($item);
        $item->sellIn--;

        if ($item->sellIn < 0) {
            $this->updateQualityOnceExpired($item);
        }
    }

    abstract protected function updateQualityForTheDay(Item $item): void;

    abstract protected function updateQualityOnceExpired(Item $item): void;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    protected function decreaseQuality(Item $item, int $amount = 1): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
        }
    }

    protected function resetQuality(Item $item): void
    {
        $item->quality = self::MIN_QUALITY;
    }
}
