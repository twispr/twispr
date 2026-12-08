<?php

declare(strict_types=1);

namespace Twispr\Production;

use Random\Randomizer;

/** The comment the bot posts on the deploy issue. */
final class Postmortem
{
    public function __construct(private readonly string $repository)
    {
    }

    public function deployed(Deploy $deploy, Production $prod, Randomizer $random): string
    {
        $o = $deploy->outcome;
        $lines = [
            sprintf('### Deploy #%d: %s', $deploy->number, $o->label()),
            '',
            sprintf('Deployed by @%s, Friday 17:59.', $deploy->user),
            '',
            '> '.$deploy->cause,
            '',
            '| | |',
            '|---|---|',
            '| Status | '.$o->status().' |',
            '| Downtime | '.Format::duration($deploy->downtime).' |',
            '| Users affected | '.Format::number($deploy->usersAffected).' |',
            '| Uptime now | '.Format::percent($prod->uptime()).' |',
            '',
        ];

        if ($o->isGood()) {
            $lines[] = 'No action items.';
        } else {
            $lines[] = '**Action items**';
            $lines[] = '';
            foreach (Causes::actionItems($random, $o === Outcome::Outage ? 3 : 2) as $item) {
                $lines[] = '- [ ] '.$item;
            }
        }

        $rank = $prod->blameRank($deploy->user);
        if ($rank !== null && $rank <= 5 && !$o->isGood()) {
            $lines[] = '';
            $lines[] = sprintf("You're now #%d in the hall of blame.", $rank);
        }

        $lines[] = '';
        $lines[] = sprintf('Status page: https://github.com/%s', explode('/', $this->repository)[0]);

        return implode("\n", $lines)."\n";
    }

    public function freeze(string $user, int $wait): string
    {
        return implode("\n", [
            '### Not deployed',
            '',
            sprintf('@%s, you already deployed less than two minutes ago. Try again in %d seconds.', $user, $wait),
        ])."\n";
    }
}
