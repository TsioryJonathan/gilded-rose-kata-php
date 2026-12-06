<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaterFactory;

final class GildedRose
{
    private ItemUpdaterFactory $updaters;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
        $this->updaters = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaters->updaterFor($item)->update($item);
        }
    }
}
