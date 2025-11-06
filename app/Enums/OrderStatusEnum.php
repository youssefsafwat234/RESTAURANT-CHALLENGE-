<?php

namespace App\Enums;

enum OrderStatusEnum: string
{
    case PENDING = 'pending';
    case CONFIRMED = 'confirmed';
    case PREPARING = 'preparing';
    case READY = 'ready';
    case DELIVERED = 'delivered';
    case CANCELLED = 'cancelled';

    /**
     * Get all order statuses as array.
     *
     * @return array
     */
    public static function getStatuses(): array
    {
        return [
            self::PENDING->value => ___('Pending'),
            self::CONFIRMED->value => ___('Confirmed'),
            self::PREPARING->value => ___('Preparing'),
            self::READY->value => ___('Ready'),
            self::DELIVERED->value => ___('Delivered'),
            self::CANCELLED->value => ___('Cancelled'),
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
            self::PENDING => ___('Pending'),
            self::CONFIRMED => ___('Confirmed'),
            self::PREPARING => ___('Preparing'),
            self::READY => ___('Ready'),
            self::DELIVERED => ___('Delivered'),
            self::CANCELLED => ___('Cancelled'),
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
            self::PENDING => 'warning',
            self::CONFIRMED => 'info',
            self::PREPARING => 'primary',
            self::READY => 'success',
            self::DELIVERED => 'success',
            self::CANCELLED => 'danger',
        };
    }

    /**
     * Check if status is active (not cancelled or delivered).
     *
     * @return bool
     */
    public function isActive(): bool
    {
        return !in_array($this, [self::CANCELLED, self::DELIVERED]);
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
