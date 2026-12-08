<?php

declare(strict_types=1);

namespace Twispr\Production;

use Random\Randomizer;

/**
 * The state of production, kept in a JSON file committed after every deploy.
 * Full details for the last deploys, running totals for everything else.
 */
final class Production
{
    public const HISTORY = 60;
    public const COOLDOWN = 120;

    private int $total = 0;
    private int $downtime = 0;
    private int $sinceIncident = 0;
    /** @var array<string, int> */
    private array $outcomes = [];
    /** @var array<string, array{downtime: int, deploys: int, incidents: int}> */
    private array $blame = [];
    /** @var list<Deploy> oldest first */
    private array $recent = [];

    public function __construct(private readonly string $path)
    {
        if (!is_file($path)) {
            return;
        }

        $state = json_decode((string) file_get_contents($path), true, flags: JSON_THROW_ON_ERROR);
        $this->total = $state['total'];
        $this->downtime = $state['downtime'];
        $this->sinceIncident = $state['sinceIncident'];
        $this->outcomes = $state['outcomes'];
        $this->blame = $state['blame'];
        $this->recent = array_map(Deploy::fromArray(...), $state['recent']);
    }

    public function deploy(string $user, ?int $issue, Randomizer $random, \DateTimeImmutable $now): Deploy
    {
        $outcome = Outcome::roll($random);
        [$minDown, $maxDown] = $outcome->downtime();
        [$minUsers, $maxUsers] = $outcome->usersAffected();

        $deploy = new Deploy(
            number: $this->total + 1,
            user: $user,
            outcome: $outcome,
            cause: Causes::pick($outcome, $random, array_map(fn (Deploy $d) => $d->cause, array_slice($this->recent, -12))),
            downtime: $random->getInt($minDown, $maxDown),
            usersAffected: $random->getInt($minUsers, $maxUsers),
            issue: $issue,
            at: $now->format(\DATE_ATOM),
        );

        $this->total++;
        $this->downtime += $deploy->downtime;
        $this->outcomes[$outcome->value] = ($this->outcomes[$outcome->value] ?? 0) + 1;
        $this->sinceIncident = $outcome->breaksStreak() ? 0 : $this->sinceIncident + 1;

        $blame = $this->blame[$user] ?? ['downtime' => 0, 'deploys' => 0, 'incidents' => 0];
        $blame['downtime'] += $deploy->downtime;
        $blame['deploys']++;
        $blame['incidents'] += $outcome->breaksStreak() ? 1 : 0;
        $this->blame[$user] = $blame;

        $this->recent[] = $deploy;
        $this->recent = array_slice($this->recent, -self::HISTORY);

        return $deploy;
    }

    /** Seconds this user still has to wait before shipping again, 0 if they can go. */
    public function cooldown(string $user, \DateTimeImmutable $now): int
    {
        foreach (array_reverse($this->recent) as $deploy) {
            if ($deploy->user === $user) {
                $elapsed = $now->getTimestamp() - (new \DateTimeImmutable($deploy->at))->getTimestamp();

                return max(0, self::COOLDOWN - $elapsed);
            }
        }

        return 0;
    }

    public function save(): void
    {
        file_put_contents($this->path, json_encode([
            'total' => $this->total,
            'downtime' => $this->downtime,
            'sinceIncident' => $this->sinceIncident,
            'outcomes' => $this->outcomes ?: new \stdClass(),
            'blame' => $this->blame ?: new \stdClass(),
            'recent' => array_map(fn (Deploy $d) => $d->toArray(), $this->recent),
        ], JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE | JSON_THROW_ON_ERROR)."\n");
    }

    public function total(): int
    {
        return $this->total;
    }

    public function last(): ?Deploy
    {
        return $this->recent[array_key_last($this->recent) ?? -1] ?? null;
    }

    /** As if every deploy were one day of production. Friday, every day. */
    public function uptime(): float
    {
        return $this->total === 0 ? 100.0 : 100 * (1 - $this->downtime / ($this->total * 1440));
    }

    public function successRate(): ?int
    {
        if ($this->total === 0) {
            return null;
        }
        $good = ($this->outcomes['shipped'] ?? 0) + ($this->outcomes['miracle'] ?? 0);

        return (int) round(100 * $good / $this->total);
    }

    public function sinceIncident(): int
    {
        return $this->sinceIncident;
    }

    /** @return list<Deploy> newest first */
    public function recent(int $count): array
    {
        return array_slice(array_reverse($this->recent), 0, $count);
    }

    /** @return list<?Outcome> the last HISTORY slots, oldest first, null where nobody deployed yet */
    public function history(): array
    {
        $outcomes = array_map(fn (Deploy $d) => $d->outcome, $this->recent);

        return [...array_fill(0, self::HISTORY - count($outcomes), null), ...$outcomes];
    }

    /** @return list<array{user: string, downtime: int, deploys: int, incidents: int}> */
    public function hallOfBlame(int $count): array
    {
        $rows = [];
        foreach ($this->blame as $user => $stats) {
            if ($stats['downtime'] > 0) {
                $rows[] = ['user' => (string) $user, ...$stats];
            }
        }
        usort($rows, fn (array $a, array $b) => [$b['downtime'], $a['deploys']] <=> [$a['downtime'], $b['deploys']]);

        return array_slice($rows, 0, $count);
    }

    public function blameRank(string $user): ?int
    {
        foreach ($this->hallOfBlame(PHP_INT_MAX) as $i => $row) {
            if ($row['user'] === $user) {
                return $i + 1;
            }
        }

        return null;
    }
}
