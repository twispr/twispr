<?php

declare(strict_types=1);

namespace Twispr\Production;

/** README.md is generated on every deploy. Edit this file, not the README. */
final class Readme
{
    public function __construct(private readonly string $repository)
    {
    }

    public function deployUrl(): string
    {
        return sprintf('https://github.com/%s/issues/new?%s', $this->repository, http_build_query([
            'title' => 'Deploy to production',
            'body' => "You're about to deploy to production. It's Friday, 17:59.\n\n"
                ."Click **Create** to ship it. Keep the title as it is, it's the only thing the bot reads.\n"
                .'Your postmortem will be posted here about 30 seconds later.',
        ], encoding_type: PHP_QUERY_RFC3986));
    }

    public function render(Production $prod): string
    {
        $url = htmlspecialchars($this->deployUrl());
        $version = $prod->total();
        $last = $prod->last();
        $alt = htmlspecialchars(sprintf(
            'Status of twispr/production: %s. Uptime %s over %s deploys.',
            $last?->outcome->status() ?? 'All systems operational',
            Format::percent($prod->uptime()),
            Format::number($prod->total()),
        ));

        return <<<MD
            <a href="{$url}"><img src="assets/status.svg?v={$version}" width="100%" alt="{$alt}"></a>

            <p align="center">
              <a href="{$url}"><img src="assets/deploy.svg" width="360" alt="Deploy to production"></a>
            </p>

            <p align="center">
              Click the button, submit the issue that opens, and a GitHub Action deploys to my production.<br>
              It's always Friday 17:59 here, so expect the worst. The bot posts a postmortem on your issue about 30 seconds later.
            </p>

            {$this->recentDeploys($prod)}
            {$this->hallOfBlame($prod)}
            ## About me

            I'm Julien, a web developer near Perpignan, in the south of France. I co-run [twini](https://agencetwini.fr), a small web agency, and I write most of its code, in Symfony with Turbo and Stimulus, Vue when a screen needs it, and Tailwind.

            I still have every PHP version from 8.0 to 8.5 installed, because clients keep bringing me old projects. I also host and maintain our servers myself.

            <details>
            <summary>How it works</summary>

            The button opens a prefilled issue. A [GitHub Actions workflow](.github/workflows/production.yml) runs [`bin/deploy`](bin/deploy), plain PHP 8.3 with no dependencies. It picks an outcome, commits the new state of production, posts the postmortem and closes the issue.

            Odds per deploy are 38% shipped, 27% rolled back, 23% incident, 10% outage and 2% miracle. Each person can deploy once every two minutes.

            The status page is an SVG regenerated on every deploy. It doesn't load any font. Each letter is a Geist Mono outline, defined once in the file and placed with `<use>`, so it renders the same on every machine.

            </details>

            You can reach me at coucou@agencetwini.fr.

            MD;
    }

    private function recentDeploys(Production $prod): string
    {
        $deploys = $prod->recent(8);
        if ($deploys === []) {
            return "## Recent deploys\n\nNobody has deployed yet.\n";
        }

        $rows = '';
        foreach ($deploys as $d) {
            $number = $d->issue ? sprintf('[#%d](https://github.com/%s/issues/%d)', $d->number, $this->repository, $d->issue) : '#'.$d->number;
            $rows .= sprintf("| %s | [@%s](https://github.com/%s) | **%s** | %s |\n", $number, self::nowrap($d->user), $d->user, self::nowrap($d->outcome->label()), self::cell($d->cause));
        }

        return "## Recent deploys\n\n| | Deployed by | Result | What happened |\n|--:|---|---|---|\n".$rows;
    }

    private function hallOfBlame(Production $prod): string
    {
        $rows = $prod->hallOfBlame(5);
        if ($rows === []) {
            return '';
        }

        $md = "\n## Hall of blame\n\n| | Deployer | Downtime caused | Incidents | Deploys |\n|--:|---|--:|--:|--:|\n";
        foreach ($rows as $i => $row) {
            $md .= sprintf(
                "| %d | [@%s](https://github.com/%s) | %s | %d | %d |\n",
                $i + 1, self::nowrap($row['user']), $row['user'], self::nowrap(Format::duration($row['downtime'])), $row['incidents'], $row['deploys'],
            );
        }

        return $md;
    }

    /** Keeps "ROLLED BACK" and "@git-push-force" on one line in narrow table cells. */
    private static function nowrap(string $text): string
    {
        return str_replace([' ', '-'], ['&nbsp;', "\u{2011}"], $text);
    }

    private static function cell(string $text): string
    {
        return str_replace('|', '\|', $text);
    }
}
