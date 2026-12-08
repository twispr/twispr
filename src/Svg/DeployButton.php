<?php

declare(strict_types=1);

namespace Twispr\Production\Svg;

final class DeployButton
{
    public function __construct(private readonly string $glyphs)
    {
    }

    public function render(): string
    {
        $g = new Glyphs($this->glyphs);
        $label = $g->text('DEPLOY TO PRODUCTION', 320, 84, 32, '#ffffff', 700, 'middle', .04);
        $shadow = $g->text('DEPLOY TO PRODUCTION', 320, 86, 32, '#7d0f16', 700, 'middle', .04, 'opacity=".55"');
        $defs = $g->defs();

        return <<<SVG
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 640 140" width="640" height="140" role="img" aria-label="Deploy to production">
            <title>Deploy to production</title>
            <style>
            .glint{animation:glint 4.5s cubic-bezier(.5,0,.3,1) 1.2s infinite}
            @keyframes glint{0%{transform:translateX(-260px)}35%,100%{transform:translateX(900px)}}
            @media (prefers-reduced-motion:reduce){.glint{animation:none;display:none}}
            </style>
            <defs>
            {$defs}
            <pattern id="hazard" width="28" height="28" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
            <rect width="28" height="28" fill="#161b22"/><rect width="14" height="28" fill="#e3b341"/>
            </pattern>
            <linearGradient id="red" x1="0" y1="0" x2="0" y2="1">
            <stop offset="0" stop-color="#ff6b63"/><stop offset=".55" stop-color="#e5342d"/><stop offset="1" stop-color="#b8221d"/>
            </linearGradient>
            <clipPath id="face"><rect x="14" y="14" width="612" height="108" rx="12"/></clipPath>
            </defs>
            <rect width="640" height="140" rx="20" fill="url(#hazard)"/>
            <rect x="14" y="20" width="612" height="108" rx="12" fill="#6e0f12"/>
            <rect x="14" y="14" width="612" height="108" rx="12" fill="url(#red)"/>
            <rect x="15" y="15" width="610" height="106" rx="11" fill="none" stroke="#ffffff" stroke-opacity=".28"/>
            {$shadow}
            {$label}
            <g clip-path="url(#face)"><path class="glint" d="M40 0 H110 L60 140 H-10 Z" fill="#ffffff" opacity=".2" transform="translate(-260 0)"/></g>
            </svg>

            SVG;
    }
}
