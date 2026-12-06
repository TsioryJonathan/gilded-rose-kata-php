<?php

declare(strict_types=1);

namespace GildedRose\Updater;

use GildedRose\Item;

/**
 * Applies the daily update rules of one kind of item.
 */
interface ItemUpdater
{
    public function update(Item $item): void;
}
