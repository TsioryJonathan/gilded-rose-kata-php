<?php

declare(strict_types=1);

namespace GildedRose;

use GildedRose\Updater\ItemUpdaterFactory;
use InvalidArgumentException;

final class GildedRose
{
    /** @var Item[] */
    private array $items;

    private ItemUpdaterFactory $updaters;

    /**
     * @param Item[] $items
     */
    public function __construct(array $items)
    {
        foreach ($items as $item) {
            if (!$item instanceof Item) {
                throw new InvalidArgumentException('items must contain only Item instances');
            }
        }

        $this->items = $items;
        $this->updaters = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->updaters->updaterFor($item)->update($item);
        }
    }
}
