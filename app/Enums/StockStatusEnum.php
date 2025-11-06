<?php

namespace App\Enums;

enum StockStatusEnum: string
{
    case IN_STOCK = 'in_stock';
    case LOW_STOCK = 'low_stock';
    case OUT_OF_STOCK = 'out_of_stock';

    /**
     * Get all stock statuses as array.
     *
     * @return array
     */
    public static function getStatuses(): array
    {
        return [
            self::IN_STOCK->value => ___('In Stock'),
            self::LOW_STOCK->value => ___('Low Stock'),
            self::OUT_OF_STOCK->value => ___('Out of Stock'),
        ];
    }

    /**
     * Get status label.
     *
     * @return string
     */
    public function getLabel(): string
    {
        return match ($this) {
            self::IN_STOCK => ___('In Stock'),
            self::LOW_STOCK => ___('Low Stock'),
            self::OUT_OF_STOCK => ___('Out of Stock'),
        };
    }

    /**
     * Get status color for UI.
     *
     * @return string
     */
    public function getColor(): string
    {
        return match ($this) {
            self::IN_STOCK => 'success',
            self::LOW_STOCK => 'warning',
            self::OUT_OF_STOCK => 'danger',
        };
    }

    /**
     * Get stock status based on quantity.
     *
     * @param int $quantity
     * @param int $lowStockThreshold
     * @return self
     */
    public static function fromQuantity(int $quantity, int $lowStockThreshold = 10): self
    {
        if ($quantity <= 0) {
            return self::OUT_OF_STOCK;
        } elseif ($quantity <= $lowStockThreshold) {
            return self::LOW_STOCK;
        } else {
            return self::IN_STOCK;
        }
    }

    /**
     * Get all values as array.
     *
     * @return array
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }
}
