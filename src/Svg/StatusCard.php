<?php

declare(strict_types=1);

namespace Twispr\Production\Svg;

use Twispr\Production\Format;
use Twispr\Production\Outcome;
use Twispr\Production\Production;

final class StatusCard
{
    private const W = 1200;
    private const H = 480;
    private const PAD = 48;

    private const BG = '#0d1117';
    private const BORDER = '#30363d';
    private const TEXT = '#e6edf3';
    private const MUTED = '#7d8590';
    private const EMPTY = '#21262d';

    public function __construct(private readonly string $glyphs)
    {
    }

    public function render(Production $prod): string
    {
        $g = new Glyphs($this->glyphs);
        $last = $prod->last();
        $color = $last?->outcome->color() ?? Outcome::Shipped->color();
        $status = $last?->outcome->status() ?? 'All systems operational';
        $right = self::W - self::PAD;

        $header = $g->text('twispr/', self::PAD, 62, 22, self::MUTED)
            .$g->text('production', self::PAD + $g->width('twispr/', 22), 62, 22, self::TEXT, 700)
            .$g->text($last ? sprintf('deploy #%d by @%s', $last->number, $last->user) : 'waiting for the first deploy', $right, 62, 18, self::MUTED, anchor: 'end');

        $banner = sprintf(
            '<rect class="fade" x="%d" y="88" width="%d" height="84" rx="10" fill="%s" fill-opacity=".12" stroke="%s" stroke-opacity=".55"/>',
            self::PAD, self::W - 2 * self::PAD, $color, $color,
        ).$g->text($status, self::PAD + 30, 143, 38, $color, 700, attributes: 'class="fade"')
            .$g->text('Friday, 17:59', $right - 30, 138, 18, self::MUTED, anchor: 'end', attributes: 'class="fade"');

        $quote = $last
            ? $g->text('>', self::PAD, 222, 21, $color, 700).$g->text($last->cause, self::PAD + 30, 222, 21, self::TEXT)
            : $g->text('No deploys yet. Production has never been this stable.', self::PAD, 222, 21, self::MUTED);

        $metrics = [
            [Format::percent($prod->uptime()), 'uptime'],
            [Format::number($prod->total()), 'deploys'],
            [$prod->total() === 0 ? '-' : (string) $prod->sinceIncident(), 'deploys since last incident'],
            [$prod->successRate() === null ? '-' : $prod->successRate().'%', 'success rate'],
        ];
        $cols = '';
        $colWidth = (self::W - 2 * self::PAD) / 4;
        foreach ($metrics as $i => [$value, $caption]) {
            $x = self::PAD + $i * $colWidth;
            $cols .= $g->text($value, $x, 306, 46, self::TEXT, 700).$g->text($caption, $x, 336, 16, self::MUTED);
        }

        $bars = '';
        $history = $prod->history();
        $slot = (self::W - 2 * self::PAD) / count($history);
        $barW = $slot - 4;
        foreach ($history as $i => $outcome) {
            $isNow = $i === array_key_last($history) && $outcome !== null;
            $class = 'bar'.($isNow && !$outcome->isGood() ? ' now' : '');
            $bars .= sprintf(
                '<rect class="%s" style="animation-delay:%dms" x="%s" y="372" width="%s" height="48" rx="3" fill="%s"/>',
                $class, 300 + $i * 12, Glyphs::n(self::PAD + $i * $slot), Glyphs::n($barW), $outcome?->color() ?? self::EMPTY,
            );
        }
        $barCaptions = $g->text(sprintf('last %d deploys', count($history)), self::PAD, 450, 15, self::MUTED)
            .$g->text('latest', $right, 450, 15, self::MUTED, anchor: 'end');

        $defs = $g->defs();
        [$w, $h, $bg, $border] = [self::W, self::H, self::BG, self::BORDER];
        [$innerW, $innerH] = [$w - 1, $h - 1];
        $title = htmlspecialchars(sprintf('twispr/production: %s. Uptime %s, %s deploys.', $status, Format::percent($prod->uptime()), Format::number($prod->total())), ENT_XML1);

        return <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 {$w} {$h}" width="{$w}" height="{$h}" role="img" aria-label="{$title}">
            <title>{$title}</title>
            <style>
            .bar{transform-box:fill-box;transform-origin:50% 100%;animation:grow .55s cubic-bezier(.2,.8,.2,1) both}
            .now{animation:grow .55s cubic-bezier(.2,.8,.2,1) both,blink 1.6s ease-in-out 1.4s infinite}
            .fade{animation:fade .8s ease both}
            @keyframes grow{from{transform:scaleY(0)}}
            @keyframes blink{50%{opacity:.3}}
            @keyframes fade{from{opacity:0}}
            @media (prefers-reduced-motion:reduce){*{animation:none!important}}
            </style>
            <defs>{$defs}</defs>
            <rect x=".5" y=".5" width="{$innerW}" height="{$innerH}" rx="12" fill="{$bg}" stroke="{$border}"/>
            {$header}
            {$banner}
            {$quote}
            {$cols}
            {$bars}
            {$barCaptions}
            </svg>

            SVG;
    }
}
