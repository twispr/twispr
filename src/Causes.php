<?php

declare(strict_types=1);

namespace Twispr\Production;

use Random\Randomizer;

final class Causes
{
    private const LINES = [
        'shipped' => [
            'Green on the first try. Nobody believes it.',
            'Shipped. Nobody noticed. The best kind of deploy.',
            'Deployed and went home. The pager stayed quiet. Suspicious.',
            'All checks passed, including the ones nobody wrote.',
            'Zero downtime. Zero idea why.',
            'It works in production. It never worked on staging.',
            'The migration ran in 0.4 s. Everyone is checking it twice.',
            'Shipped. The only error was a typo in the changelog.',
            'Cache cleared, workers restarted, nothing on fire. Frame it.',
            'Deployed. The client says it feels faster. Nothing changed.',
        ],
        'rolled-back' => [
            'Cache warmup ate 4 GB of RAM.',
            'Composer resolved a version nobody had ever heard of.',
            'Worked on staging. Staging lies.',
            'A dd() made it to production. It dumped. Then it died.',
            'The migration took 40 minutes on a table with 3 rows.',
            'Assets were built with the wrong Node version.',
            'A .env.local was committed. Keys are being rotated.',
            'The new homepage loaded in 11 seconds. On fiber.',
            "Someone shipped console.log('here') 214 times.",
            'The health check returned 200 with the word "error" in it.',
            'PHP 8.5 in CI, PHP 7.4 on the server. Nobody checked.',
            'A Twig template asked for a variable that left in 2019.',
        ],
        'incident' => [
            'Migration dropped `users`. Backups exist. Probably.',
            "Timezones. It's always timezones.",
            'Cron ran every minute instead of every month. 43,200 invoices sent.',
            'A feature flag was inverted. Everyone got the beta.',
            'A SELECT * without WHERE met 40 million rows.',
            "Queue workers kept running yesterday's code for three hours.",
            'Disk full. The logs were busy logging that the disk was full.',
            'The CDN cached the error page. Globally.',
            'An N+1 query became an N×N query.',
            'The SSL certificate expired during the deploy. Pure coincidence.',
            'Test emails went to customers. Customer emails went to tests.',
            'The rate limiter rate limited the rate limiter.',
        ],
        'outage' => [
            'DNS. It was DNS.',
            'Deleted the wrong server. It was the right server.',
            'rm -rf / var/cache. Note the space.',
            'Force-pushed to main. History is now a matter of opinion.',
            'Database restored from the 2019 backup. Welcome back, 2019.',
            'The load balancer balanced all the load onto one server.',
            'Ran the migrations twice. The second run was very confident.',
            'Someone tested the backup restore. In production.',
        ],
        'miracle' => [
            'The deploy fixed a bug nobody had reported yet.',
            'Deployed on Friday at 17:59. Nothing broke. Science has no answer.',
            'The site got faster. git blame shows no changes.',
            'The tests were wrong and the code was right. A first.',
        ],
    ];

    private const PROMISES = [
        "Add a test. (We won't.)",
        "Stop deploying on Fridays. (We won't.)",
    ];

    private const ACTION_ITEMS = [
        'Restart the workers. Then restart them again.',
        'Add monitoring for the monitoring.',
        'Ask, once and for all, why staging exists.',
        'Rename final_v2_REAL.php to something else.',
        'Pin the Composer dependencies. Really pin them this time.',
        'Buy the on-call person a coffee.',
        'Read the logs before deleting them.',
        'Write this postmortem. (Done.)',
    ];

    /** @param list<string> $avoid causes used recently, so the same joke doesn't come back too soon */
    public static function pick(Outcome $outcome, Randomizer $random, array $avoid = []): string
    {
        $lines = self::LINES[$outcome->value];
        $fresh = array_values(array_diff($lines, $avoid)) ?: $lines;

        return $fresh[$random->getInt(0, count($fresh) - 1)];
    }

    /** @return list<string> */
    public static function actionItems(Randomizer $random, int $count = 2): array
    {
        // At most one promise nobody will keep per postmortem. More would be honest, but repetitive.
        $promise = $random->getInt(0, 1) === 1 ? [self::PROMISES[$random->getInt(0, count(self::PROMISES) - 1)]] : [];
        $keys = $random->pickArrayKeys(self::ACTION_ITEMS, $count - count($promise));

        return [...array_map(fn (int $k) => self::ACTION_ITEMS[$k], $keys), ...$promise];
    }
}
