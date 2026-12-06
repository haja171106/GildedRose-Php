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
            $this->updateItem($item);
        }
    }

    private function updateItem(Item $item): void
    {
        if ($item->name === self::SULFURAS) {
            return;
        }

        $this->updateQualityBeforeSellDate($item);

        $item->sellIn--;

        $this->updateQualityAfterSellDate($item);
    }

    private function updateQualityBeforeSellDate(Item $item): void
    {
        if ($item->name === self::AGED_BRIE) {
            $this->increaseQuality($item);
            return;
        }

        if ($item->name === self::BACKSTAGE_PASSES) {
            $this->increaseBackstageQuality($item);
            return;
        }

        $this->decreaseQuality($item);
    }

    private function updateQualityAfterSellDate(Item $item): void
    {
        if ($item->sellIn >= 0) {
            return;
        }

        if ($item->name === self::AGED_BRIE) {
            $this->increaseQuality($item);
            return;
        }

        if ($item->name === self::BACKSTAGE_PASSES) {
            $item->quality = self::MIN_QUALITY;
            return;
        }

        $this->decreaseQuality($item);
    }

    private function increaseBackstageQuality(Item $item): void
    {
        $this->increaseQuality($item);

        if ($item->sellIn < self::BACKSTAGE_DOUBLE_INCREASE_THRESHOLD) {
            $this->increaseQuality($item);
        }

        if ($item->sellIn < self::BACKSTAGE_TRIPLE_INCREASE_THRESHOLD) {
            $this->increaseQuality($item);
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
