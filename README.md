# Gilded Rose — PHP

PHP version of the [Gilded Rose refactoring kata](GildedRoseRequirements.md).
`Item` is kept untouched, as the exercise requires; only `GildedRose` is refactored.

## Getting started

```sh
composer install
composer test
```

Print the inventory for a number of days:

```sh
php fixtures/texttest_fixture.php 10
```

## Behaviour is covered first

- `tests/GildedRoseTest.php` freezes the rules for normal items, Aged Brie, Sulfuras, backstage passes
  and conjured items.
- `tests/GoldenMasterTest.php` replays 3690 item scenarios over three days and compares the whole trace
  with `tests/resources/golden-master.txt`. To regenerate the reference after an intended behaviour
  change, run `UPDATE_GOLDEN=1 vendor/bin/phpunit --filter GoldenMasterTest`.

## Design

- `GildedRose::updateQuality()` only delegates: for each item, `ItemUpdaterRegistry` picks an
  `ItemUpdater` and applies it.
- `ItemClassifier` (implemented by `NameBasedItemClassifier`) turns a name into an `ItemCategory`.
  Name parsing, including the `Conjured` prefix, lives there and nowhere else.
- `ItemUpdaterRegistry` maps a category to its rule; it does not know any item name.
- `BaseItemUpdater` holds the shared daily template (final public `update()`, decrease `sellIn`,
  adjust once expired) and the 0–50 quality bounds. Subclasses only define how quality evolves.
- One updater per behaviour: `DegradingItemUpdater` (normal and conjured items, with a daily rate of 1
  or 2), `AgedBrieUpdater`, `BackstagePassUpdater` and `SulfurasUpdater`.
- Items whose name starts with `Conjured` degrade twice as fast.
- A new item type is added by adding a category, a classifier rule and an updater registration.
- An inventory containing anything other than `Item` instances is rejected with an
  `InvalidArgumentException`.
