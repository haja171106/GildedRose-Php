<?php

declare(strict_types=1);

namespace GildedRose;

final class GildedRose
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const MIN_QUALITY = 0;

    private const MAX_QUALITY = 50;

    private const BACKSTAGE_DOUBLE_INCREASE_THRESHOLD = 11;

    private const BACKSTAGE_TRIPLE_INCREASE_THRESHOLD = 6;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $isAgedBrie = $item->name === self::AGED_BRIE;
            $isBackstagePass = $item->name === self::BACKSTAGE_PASSES;
            $isSulfuras = $item->name === self::SULFURAS;

            if (! $isAgedBrie && ! $isBackstagePass) {
                if (! $isSulfuras) {
                    $this->decreaseQuality($item);
                }
            } else {
                $this->increaseQuality($item);

                if ($isBackstagePass) {
                    if ($item->sellIn < self::BACKSTAGE_DOUBLE_INCREASE_THRESHOLD) {
                        $this->increaseQuality($item);
                    }

                    if ($item->sellIn < self::BACKSTAGE_TRIPLE_INCREASE_THRESHOLD) {
                        $this->increaseQuality($item);
                    }
                }
            }

            if (! $isSulfuras) {
                $item->sellIn--;
            }

            if ($item->sellIn < 0) {
                if (! $isAgedBrie) {
                    if (! $isBackstagePass) {
                        if (! $isSulfuras) {
                            $this->decreaseQuality($item);
                        }
                    } else {
                        $item->quality = self::MIN_QUALITY;
                    }
                } else {
                    $this->increaseQuality($item);
                }
            }
        }
    }

    private function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    private function decreaseQuality(Item $item): void
    {
        if ($item->quality > self::MIN_QUALITY) {
            $item->quality--;
        }
    }
}
