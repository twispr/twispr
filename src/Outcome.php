<?php

declare(strict_types=1);

namespace Twispr\Production;

use Random\Randomizer;

enum Outcome: string
{
    case Shipped = 'shipped';
    case RolledBack = 'rolled-back';
    case Incident = 'incident';
    case Outage = 'outage';
    case Miracle = 'miracle';

    /** Chance out of 100. It's Friday, 17:59. The odds are what they are. */
    public function weight(): int
    {
        return match ($this) {
            self::Shipped => 38,
            self::RolledBack => 27,
            self::Incident => 23,
            self::Outage => 10,
            self::Miracle => 2,
        };
    }

    public function label(): string
    {
        return match ($this) {
            self::Shipped => 'SHIPPED',
            self::RolledBack => 'ROLLED BACK',
            self::Incident => 'INCIDENT',
            self::Outage => 'OUTAGE',
            self::Miracle => 'MIRACLE',
        };
    }

    public function status(): string
    {
        return match ($this) {
            self::Shipped, self::Miracle => 'All systems operational',
            self::RolledBack => 'Degraded performance',
            self::Incident => 'Partial outage',
            self::Outage => 'Major outage',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::Shipped => '#3fb950',
            self::RolledBack => '#d29922',
            self::Incident => '#f0883e',
            self::Outage => '#f85149',
            self::Miracle => '#a371f7',
        };
    }

    /** @return array{int, int} minutes of downtime, min and max */
    public function downtime(): array
    {
        return match ($this) {
            self::Shipped, self::Miracle => [0, 0],
            self::RolledBack => [3, 15],
            self::Incident => [20, 120],
            self::Outage => [90, 600],
        };
    }

    /** @return array{int, int} */
    public function usersAffected(): array
    {
        return match ($this) {
            self::Shipped, self::Miracle => [0, 0],
            self::RolledBack => [40, 900],
            self::Incident => [1_200, 48_000],
            self::Outage => [60_000, 900_000],
        };
    }

    public function isGood(): bool
    {
        return $this === self::Shipped || $this === self::Miracle;
    }

    public function breaksStreak(): bool
    {
        return $this === self::Incident || $this === self::Outage;
    }

    public static function roll(Randomizer $random): self
    {
        $ticket = $random->getInt(1, array_sum(array_map(fn (self $o) => $o->weight(), self::cases())));

        foreach (self::cases() as $outcome) {
            $ticket -= $outcome->weight();
            if ($ticket <= 0) {
                return $outcome;
            }
        }

        return self::Outage;
    }
}
