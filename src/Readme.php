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
            'body' => "You are about to deploy to production.\n\n"
                ."It is Friday, 17:59. The tests are somewhere. Probably.\n\n"
                ."Press **Create** to ship. Don't change anything, the bot only reads the title.\n"
                .'Your postmortem arrives in about thirty seconds.',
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
              It's Friday, 17:59. Press the button, create the issue, and GitHub Actions ships it to my production.<br>
              A bot replies with the postmortem about thirty seconds later. The status page remembers who did it.
            </p>

            {$this->recentDeploys($prod)}
            {$this->hallOfBlame($prod)}
            ## Who runs this production

            I'm Julien, a web developer in the south of France, near Perpignan. I build with Symfony, Turbo, Stimulus, Vue and Tailwind, and I run the code side of [twini](https://agencetwini.fr), a small agency. I keep PHP 8.0 to 8.5 installed because old projects never die, and I look after my own servers.

            For the record, I never deploy on Fridays. This repository is the exception.

            <details>
            <summary>How it works</summary>

            The button opens a prefilled issue. A [GitHub Actions workflow](.github/workflows/production.yml) picks it up and runs [`bin/deploy`](bin/deploy), plain PHP 8.3 with no dependencies. It rolls the outcome, commits the new state of production, posts the postmortem and closes the issue.

            The odds are fixed: shipped 38%, rolled back 27%, incident 23%, outage 10%, miracle 2%. One deploy per person every two minutes.

            The status page is an SVG rebuilt on every deploy. It loads no font: each letter is a Geist Mono outline drawn once and placed with `<use>`, so it looks the same on every machine.

            </details>

            Say hi at coucou@agencetwini.fr.

            MD;
    }

    private function recentDeploys(Production $prod): string
    {
        $deploys = $prod->recent(8);
        if ($deploys === []) {
            return "## Recent deploys\n\nNobody has deployed yet. Be the first to break it.\n";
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
