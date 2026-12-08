<?php

declare(strict_types=1);

namespace Twispr\Production;

use Random\Randomizer;

final class Causes
{
    private const LINES = [
        'shipped' => [
            'Deployed without errors on the first attempt.',
            'No errors so far. Nobody has looked yet.',
            'Migrations ran in 0.4 s and the health check passed.',
            'The only bug report is a typo in the changelog.',
            'Cache cleared, workers restarted, error rate unchanged.',
            'The client says the site feels faster. This deploy changed a footer link.',
            'All 212 tests passed, including the 3 that are usually skipped.',
            'Deployed at 17:59, everyone was gone by 18:01, nothing happened.',
        ],
        'rolled-back' => [
            'Cache warmup used 4 GB of RAM and the server started swapping.',
            'Composer installed a package version nobody on the team had heard of.',
            'It worked on staging, which runs a different PHP version.',
            'A dd() left in a controller replaced the homepage with a variable dump.',
            'A migration took 40 minutes on a table with 3 rows.',
            'The assets were built with Node 14 instead of 22.',
            '.env.local was committed with the production keys in it. Keys rotated.',
            'The new homepage took 11 seconds to load on a fiber connection.',
            "console.log('here') was left in 214 places.",
            'The health check returned 200 with "error" in the body.',
            'CI runs PHP 8.5. The server still runs 7.4.',
            'A Twig template used a variable that was removed in 2019.',
        ],
        'incident' => [
            'A migration dropped the users table. The last backup is from yesterday, probably.',
            'Every appointment moved by one hour after a timezone change in the config.',
            'A monthly cron ran every minute and sent 43,200 invoices.',
            'A feature flag was inverted and every user got the beta.',
            'A SELECT * with no WHERE clause ran against 40 million rows.',
            'Queue workers kept running the previous release for three hours.',
            'The disk filled up with log lines saying the disk was full.',
            'The CDN cached the 500 page in every region.',
            'The N+1 query on the product list became N squared.',
            'The SSL certificate expired halfway through the deploy.',
            'Test emails went to customers and customer emails went to the test inbox.',
            'The rate limiter blocked its own health checks.',
        ],
        'outage' => [
            'It was DNS.',
            'A server marked as unused was deleted. It was production.',
            'Someone ran rm -rf / var/cache with a space after the slash.',
            'A force push to main shipped a branch from March.',
            'The database was restored from a 2019 backup.',
            'The load balancer sent all traffic to one server.',
            'The migrations ran twice and the second run dropped what the first one created.',
            'Someone tested the backup restore procedure on the production database.',
        ],
        'miracle' => [
            'The deploy fixed a bug nobody had reported yet.',
            'Error rate went down after the deploy. Nobody can explain it.',
            'Page load time dropped 30 percent. The diff only touches the README.',
            'A test that had failed for two years started passing.',
        ],
    ];

    private const ACTION_ITEMS = [
        'Add a test for this.',
        'Move deploys off Fridays.',
        'Restart the workers in the deploy script.',
        'Add an alert on disk usage.',
        'Find out why staging runs a different PHP version.',
        'Rename final_v2_REAL.php.',
        'Commit composer.lock.',
        'Buy the on-call person lunch.',
        'Read the logs before rotating them.',
        'Check the backups actually restore.',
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
        return array_map(fn (int $k) => self::ACTION_ITEMS[$k], $random->pickArrayKeys(self::ACTION_ITEMS, $count));
    }
}
