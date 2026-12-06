<?php

declare(strict_types=1);

namespace GildedRose;

/**
 * The kinds of item the shop knows about. Anything unrecognised is Normal.
 */
enum ItemCategory
{
    case Normal;
    case AgedBrie;
    case BackstagePass;
    case Sulfuras;
    case Conjured;
}
