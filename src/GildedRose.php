<?php

declare(strict_types=1);

namespace GildedRose;

interface ItemUpdater
{
    public function update(Item $item): void;
}

abstract class BaseItemUpdater implements ItemUpdater
{
    protected const MIN_QUALITY = 0;

    protected const MAX_QUALITY = 50;

    public function update(Item $item): void
    {
        $this->updateQualityForTheDay($item);

        $item->sellIn--;

        if ($item->sellIn < 0) {
            $this->updateQualityOnceExpired($item);
        }
    }

    abstract protected function updateQualityForTheDay(Item $item): void;

    abstract protected function updateQualityOnceExpired(Item $item): void;

    protected function increaseQuality(Item $item): void
    {
        if ($item->quality < self::MAX_QUALITY) {
            $item->quality++;
        }
    }

    protected function decreaseQuality(Item $item, int $amount = 1): void
    {
        if ($item->quality <= self::MIN_QUALITY) {
            return;
        }

        $item->quality = max(self::MIN_QUALITY, $item->quality - $amount);
    }

    protected function resetQuality(Item $item): void
    {
        $item->quality = self::MIN_QUALITY;
    }
}

class DegradingItemUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        $this->degradeQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->degradeQuality($item);
    }

    protected function qualityDegradationRate(): int
    {
        return 1;
    }

    private function degradeQuality(Item $item): void
    {
        $this->decreaseQuality($item, $this->qualityDegradationRate());
    }
}

final class NormalItemUpdater extends DegradingItemUpdater
{
}

final class ConjuredItemUpdater extends DegradingItemUpdater
{
    private const QUALITY_DEGRADATION_RATE = 1;

    protected function qualityDegradationRate(): int
    {
        return self::QUALITY_DEGRADATION_RATE;
    }
}

final class AgedBrieUpdater extends BaseItemUpdater
{
    protected function updateQualityForTheDay(Item $item): void
    {
        $this->increaseQuality($item);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->increaseQuality($item);
    }
}

final class BackstagePassUpdater extends BaseItemUpdater
{
    private const DOUBLE_INCREASE_THRESHOLD = 11;

    private const TRIPLE_INCREASE_THRESHOLD = 6;

    protected function updateQualityForTheDay(Item $item): void
    {
        $this->increaseQuality($item);
        $this->increaseQualityIfSellInBelow($item, self::DOUBLE_INCREASE_THRESHOLD);
        $this->increaseQualityIfSellInBelow($item, self::TRIPLE_INCREASE_THRESHOLD);
    }

    protected function updateQualityOnceExpired(Item $item): void
    {
        $this->resetQuality($item);
    }

    private function increaseQualityIfSellInBelow(Item $item, int $threshold): void
    {
        if ($item->sellIn < $threshold) {
            $this->increaseQuality($item);
        }
    }
}

final class SulfurasUpdater implements ItemUpdater
{
    public function update(Item $item): void
    {
    }
}

final class ItemUpdaterFactory
{
    private const AGED_BRIE = 'Aged Brie';

    private const BACKSTAGE_PASSES = 'Backstage passes to a TAFKAL80ETC concert';

    private const SULFURAS = 'Sulfuras, Hand of Ragnaros';

    private const CONJURED_PREFIX = 'Conjured';

    private ItemUpdater $agedBrieUpdater;

    private ItemUpdater $backstagePassUpdater;

    private ItemUpdater $sulfurasUpdater;

    private ItemUpdater $conjuredItemUpdater;

    private ItemUpdater $normalItemUpdater;

    public function __construct(
    ) {
        $this->agedBrieUpdater = new AgedBrieUpdater();
        $this->backstagePassUpdater = new BackstagePassUpdater();
        $this->sulfurasUpdater = new SulfurasUpdater();
        $this->conjuredItemUpdater = new ConjuredItemUpdater();
        $this->normalItemUpdater = new NormalItemUpdater();
    }

    public function updaterFor(Item $item): ItemUpdater
    {
        return match ($item->name) {
            self::AGED_BRIE => $this->agedBrieUpdater,
            self::BACKSTAGE_PASSES => $this->backstagePassUpdater,
            self::SULFURAS => $this->sulfurasUpdater,
            default => str_starts_with($item->name, self::CONJURED_PREFIX)
                ? $this->conjuredItemUpdater
                : $this->normalItemUpdater,
        };
    }
}

final class GildedRose
{
    private ItemUpdaterFactory $itemUpdaterFactory;

    /**
     * @param Item[] $items
     */
    public function __construct(
        private array $items
    ) {
        $this->itemUpdaterFactory = new ItemUpdaterFactory();
    }

    public function updateQuality(): void
    {
        foreach ($this->items as $item) {
            $this->itemUpdaterFactory->updaterFor($item)->update($item);
        }
    }
}
