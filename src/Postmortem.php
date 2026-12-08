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
            sprintf('@%s shipped to production on a Friday at 17:59.', $deploy->user),
            '',
            '> '.$deploy->cause,
            '',
            '| | |',
            '|---|---|',
            '| Status | '.$o->status().' |',
            '| Downtime | '.Format::duration($deploy->downtime).' |',
            '| Users affected | '.($deploy->usersAffected === 0 ? '0 (that we know of)' : Format::number($deploy->usersAffected)).' |',
            '| Uptime now | '.Format::percent($prod->uptime()).' |',
            '',
        ];

        if ($o->isGood()) {
            $lines[] = '**Lessons learned**';
            $lines[] = '';
            $lines[] = $o === Outcome::Miracle
                ? 'None. Nobody will ever be able to reproduce this.'
                : "None. Keep an eye on it anyway, it's still Friday.";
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
            $lines[] = $rank === 1
                ? 'You are now **#1 in the hall of blame**. Congratulations, I guess.'
                : sprintf('You are now **#%d in the hall of blame**.', $rank);
        }

        $lines[] = '';
        $lines[] = sprintf('The status page is updated: https://github.com/%s', explode('/', $this->repository)[0]);

        return implode("\n", $lines)."\n";
    }

    public function freeze(string $user, int $wait): string
    {
        return implode("\n", [
            '### Change freeze',
            '',
            sprintf('@%s, you shipped less than two minutes ago. Let the dashboards breathe and try again in %d seconds.', $user, $wait),
            '',
            'Nothing was deployed. This issue is closed.',
        ])."\n";
    }
}
