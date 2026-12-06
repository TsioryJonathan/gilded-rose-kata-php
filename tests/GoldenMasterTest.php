<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

/**
 * Golden master: compares a very large number of item evolutions over several days
 * with a reference produced from the original code.
 *
 * Regenerate the reference only when a behaviour change is intended:
 * UPDATE_GOLDEN=1 vendor/bin/phpunit --filter GoldenMasterTest
 */
final class GoldenMasterTest extends TestCase
{
    private const NAMES = [
        '+5 Dexterity Vest',
        'Aged Brie',
        'Sulfuras, Hand of Ragnaros',
        'Backstage passes to a TAFKAL80ETC concert',
    ];

    private const DAYS = 3;

    public function testBehaviourMatchesTheGoldenMaster(): void
    {
        $actual = $this->simulate();
        $reference = __DIR__ . '/resources/golden-master.txt';

        if (getenv('UPDATE_GOLDEN') === '1') {
            if (!is_dir(dirname($reference))) {
                mkdir(dirname($reference), 0777, true);
            }

            file_put_contents($reference, $actual);
        }

        $this->assertSame(file_get_contents($reference), $actual);
    }

    private function simulate(): string
    {
        $output = '';

        foreach (self::NAMES as $name) {
            for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
                for ($quality = 0; $quality <= 50; $quality++) {
                    $output .= $this->simulateOne($name, $sellIn, $quality);
                }
            }
        }

        // Sulfuras is legendary: its quality is 80.
        for ($sellIn = -2; $sellIn <= 15; $sellIn++) {
            $output .= $this->simulateOne('Sulfuras, Hand of Ragnaros', $sellIn, 80);
        }

        return $output;
    }

    private function simulateOne(string $name, int $sellIn, int $quality): string
    {
        $item = new Item($name, $sellIn, $quality);
        $app = new GildedRose([$item]);
        $line = (string) $item;

        for ($day = 1; $day <= self::DAYS; $day++) {
            $app->updateQuality();
            $line .= " -> {$item->sellIn},{$item->quality}";
        }

        return $line . PHP_EOL;
    }
}
