<?php

declare(strict_types=1);

namespace Tests;

use GildedRose\GildedRose;
use GildedRose\Item;
use PHPUnit\Framework\TestCase;

class GildedRoseTest extends TestCase
{
    /**
     * @dataProvider provideUpdateScenarios
     */
    public function testUpdateQualityMatchesCurrentBehaviour(
        string $name,
        int $sellIn,
        int $quality,
        int $days,
        int $expectedSellIn,
        int $expectedQuality
    ): void {
        $items = $this->update([new Item($name, $sellIn, $quality)], $days);

        $this->assertSame($expectedSellIn, $items[0]->sellIn);
        $this->assertSame($expectedQuality, $items[0]->quality);
    }

    public function provideUpdateScenarios(): array
    {
        return [
            'normal item degrades once per day' => ['+5 Dexterity Vest', 10, 20, 1, 9, 19],
            'normal item degrades over several days' => ['+5 Dexterity Vest', 10, 20, 5, 5, 15],
            'normal item reaches sell date' => ['+5 Dexterity Vest', 10, 20, 10, 0, 10],
            'normal item degrades twice as fast after sell date' => ['+5 Dexterity Vest', 10, 20, 11, -1, 8],
            'normal item already at sell date degrades twice' => ['+5 Dexterity Vest', 0, 10, 1, -1, 8],
            'normal item quality never goes below zero' => ['+5 Dexterity Vest', 5, 0, 3, 2, 0],
            'normal item quality stops at zero after sell date' => ['+5 Dexterity Vest', 10, 1, 2, 8, 0],

            'aged brie increases once per day' => ['Aged Brie', 2, 0, 1, 1, 1],
            'aged brie increases on sell date' => ['Aged Brie', 2, 0, 2, 0, 2],
            'aged brie increases twice as fast after sell date' => ['Aged Brie', 2, 0, 3, -1, 4],
            'aged brie keeps increasing after sell date' => ['Aged Brie', 2, 0, 5, -3, 8],
            'aged brie is capped at fifty' => ['Aged Brie', 2, 0, 26, -24, 50],
            'aged brie stays capped at fifty' => ['Aged Brie', 2, 0, 30, -28, 50],
            'aged brie reaching fifty on sell date is capped' => ['Aged Brie', 0, 49, 1, -1, 50],
            'aged brie crossing sell date at forty-eight is capped' => ['Aged Brie', 0, 48, 1, -1, 50],
            'aged brie already at fifty does not change quality' => ['Aged Brie', 5, 50, 3, 2, 50],

            'sulfuras never changes' => ['Sulfuras, Hand of Ragnaros', 0, 80, 1, 0, 80],
            'sulfuras never changes over many days' => ['Sulfuras, Hand of Ragnaros', 0, 80, 30, 0, 80],
            'sulfuras with negative sell date never changes' => ['Sulfuras, Hand of Ragnaros', -1, 80, 10, -1, 80],
            'sulfuras quality is not capped at fifty' => ['Sulfuras, Hand of Ragnaros', 5, 50, 3, 5, 50],
            'sulfuras with zero quality never changes' => ['Sulfuras, Hand of Ragnaros', 0, 0, 1, 0, 0],

            'backstage passes increase by one far from concert' => ['Backstage passes to a TAFKAL80ETC concert', 15, 20, 1, 14, 21],
            'backstage passes increase by one until ten days left' => ['Backstage passes to a TAFKAL80ETC concert', 15, 20, 5, 10, 25],
            'backstage passes increase by two at ten days left' => ['Backstage passes to a TAFKAL80ETC concert', 15, 20, 6, 9, 27],
            'backstage passes increase by two until five days left' => ['Backstage passes to a TAFKAL80ETC concert', 15, 20, 10, 5, 35],
            'backstage passes increase by three at five days left' => ['Backstage passes to a TAFKAL80ETC concert', 15, 20, 15, 0, 50],
            'backstage passes drop to zero after concert' => ['Backstage passes to a TAFKAL80ETC concert', 15, 20, 16, -1, 0],
            'backstage passes at eleven days increase by one' => ['Backstage passes to a TAFKAL80ETC concert', 11, 49, 1, 10, 50],
            'backstage passes at ten days increase by two' => ['Backstage passes to a TAFKAL80ETC concert', 10, 20, 1, 9, 22],
            'backstage passes at six days increase by two' => ['Backstage passes to a TAFKAL80ETC concert', 6, 20, 1, 5, 22],
            'backstage passes at five days increase by three' => ['Backstage passes to a TAFKAL80ETC concert', 5, 20, 1, 4, 23],
            'backstage passes already capped do not increase' => ['Backstage passes to a TAFKAL80ETC concert', 15, 50, 1, 14, 50],
            'backstage passes capped stay at fifty until concert' => ['Backstage passes to a TAFKAL80ETC concert', 10, 49, 10, 0, 50],
            'backstage passes capped drop to zero after concert' => ['Backstage passes to a TAFKAL80ETC concert', 10, 49, 11, -1, 0],
            'backstage passes at five days capped stay at fifty' => ['Backstage passes to a TAFKAL80ETC concert', 5, 49, 5, 0, 50],
            'backstage passes at five days drop to zero after concert' => ['Backstage passes to a TAFKAL80ETC concert', 5, 49, 6, -1, 0],
            'backstage passes on sell date drop to zero' => ['Backstage passes to a TAFKAL80ETC concert', 0, 10, 1, -1, 0],

            'conjured item degrades twice as fast as a normal item' => ['Conjured Mana Cake', 3, 6, 1, 2, 4],
            'conjured item degrades twice per day over several days' => ['Conjured Mana Cake', 3, 6, 2, 1, 2],
            'conjured item reaches zero before sell date' => ['Conjured Mana Cake', 3, 6, 3, 0, 0],
            'conjured item degrades four times as fast after sell date' => ['Conjured Mana Cake', 0, 10, 1, -1, 6],
            'conjured item keeps degrading four per day after sell date' => ['Conjured Mana Cake', 0, 10, 2, -2, 2],
            'conjured item quality never goes below zero' => ['Conjured Mana Cake', 5, 1, 1, 4, 0],
            'conjured item at zero quality stays at zero' => ['Conjured Mana Cake', 3, 0, 1, 2, 0],
            'any item whose name starts with conjured is conjured' => ['Conjured Elixir of the Mongoose', 5, 10, 1, 4, 8],

            'unknown item degrades like a normal item' => ['foo', 5, 10, 1, 4, 9],
            'unknown item on sell date degrades twice' => ['foo', 0, 10, 1, -1, 8],
            'unknown item with zero quality keeps zero quality' => ['foo', 0, 0, 1, -1, 0],
            'unknown item eventually reaches zero quality' => ['foo', 5, 10, 10, -5, 0],
        ];
    }

    public function testItemNameIsNeverChanged(): void
    {
        $items = $this->update([new Item('+5 Dexterity Vest', 10, 20)], 30);

        $this->assertSame('+5 Dexterity Vest', $items[0]->name);
    }

    public function testFixtureItemsAreUpdatedIndependently(): void
    {
        $items = [
            new Item('+5 Dexterity Vest', 10, 20),
            new Item('Aged Brie', 2, 0),
            new Item('Elixir of the Mongoose', 5, 7),
            new Item('Sulfuras, Hand of Ragnaros', 0, 80),
            new Item('Sulfuras, Hand of Ragnaros', -1, 80),
            new Item('Backstage passes to a TAFKAL80ETC concert', 15, 20),
            new Item('Backstage passes to a TAFKAL80ETC concert', 10, 49),
            new Item('Backstage passes to a TAFKAL80ETC concert', 5, 49),
            new Item('Conjured Mana Cake', 3, 6),
        ];

        $this->update($items, 1);

        $this->assertSame(
            [
                '+5 Dexterity Vest, 9, 19',
                'Aged Brie, 1, 1',
                'Elixir of the Mongoose, 4, 6',
                'Sulfuras, Hand of Ragnaros, 0, 80',
                'Sulfuras, Hand of Ragnaros, -1, 80',
                'Backstage passes to a TAFKAL80ETC concert, 14, 21',
                'Backstage passes to a TAFKAL80ETC concert, 9, 50',
                'Backstage passes to a TAFKAL80ETC concert, 4, 50',
                'Conjured Mana Cake, 2, 4',
            ],
            array_map('strval', $items)
        );
    }

    /**
     * @param Item[] $items
     * @return Item[]
     */
    private function update(array $items, int $days = 1): array
    {
        $gildedRose = new GildedRose($items);

        for ($day = 0; $day < $days; $day++) {
            $gildedRose->updateQuality();
        }

        return $items;
    }
}
