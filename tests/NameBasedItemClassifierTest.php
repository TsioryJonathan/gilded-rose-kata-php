<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\ItemCategory;
use GildedRose\NameBasedItemClassifier;
use PHPUnit\Framework\TestCase;

final class NameBasedItemClassifierTest extends TestCase
{
    public function testKnownNamesAreClassified(): void
    {
        $classifier = new NameBasedItemClassifier();

        $this->assertSame(ItemCategory::AgedBrie, $classifier->classify('Aged Brie'));
        $this->assertSame(ItemCategory::Sulfuras, $classifier->classify('Sulfuras, Hand of Ragnaros'));
        $this->assertSame(
            ItemCategory::BackstagePass,
            $classifier->classify('Backstage passes to a TAFKAL80ETC concert')
        );
    }

    public function testUnknownNamesFallBackToNormal(): void
    {
        $classifier = new NameBasedItemClassifier();

        $this->assertSame(ItemCategory::Normal, $classifier->classify('+5 Dexterity Vest'));
        $this->assertSame(ItemCategory::Normal, $classifier->classify('Elixir of the Mongoose'));
        $this->assertSame(ItemCategory::Normal, $classifier->classify('Something the shop has never seen'));
    }

    public function testConjuredPrefixIsClassifiedAsConjured(): void
    {
        $classifier = new NameBasedItemClassifier();

        $this->assertSame(ItemCategory::Conjured, $classifier->classify('Conjured Mana Cake'));
        $this->assertSame(ItemCategory::Conjured, $classifier->classify('Conjured Elixir of the Mongoose'));
    }
}
