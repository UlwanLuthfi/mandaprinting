<?php

namespace App\Enums;

enum OrderStatus: string
{
    case PendingConfirmation = 'Menunggu Konfirmasi';
    case Confirmed = 'Dikonfirmasi';
    case Processing = 'Diproses';
    case Completed = 'Selesai';
    case Cancelled = 'Dibatalkan';

    /**
     * @return array<int, string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * @return array<int, self>
     */
    public function allowedTransitions(): array
    {
        return match ($this) {
            self::PendingConfirmation => [self::Confirmed, self::Processing, self::Cancelled],
            self::Confirmed => [self::Processing, self::Completed, self::Cancelled],
            self::Processing => [self::Completed, self::Cancelled],
            self::Completed, self::Cancelled => [],
        };
    }

    public function canTransitionTo(self $next): bool
    {
        return in_array($next, $this->allowedTransitions(), true);
    }
}
