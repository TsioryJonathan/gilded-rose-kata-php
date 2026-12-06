<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * Turns an item name into the category of update rules that apply to it.
 */
interface ItemClassifier
{
    public function classify(string $name): ItemCategory;
}
