<g x-show="jerseyPattern === 'diagonal_slash'">
    <line x1="15" y1="310" x2="285" y2="95" :stroke="jerseyAccentColor" stroke-width="16" opacity="0.85"/>
    <line x1="35" y1="348" x2="285" y2="155" :stroke="jerseyAccentColor" stroke-width="7" opacity="0.65"/>
</g>
<g x-show="jerseyPattern === 'cyber_stripes'">
    <path d="M25,40 L225,360" :stroke="jerseyAccentColor" stroke-width="24" opacity="0.45"/>
    <path d="M68,25 L268,345" :stroke="jerseyAccentColor" stroke-width="10" opacity="0.65"/>
</g>
<g x-show="jerseyPattern === 'geometric_shards'">
    <rect x="0" y="0" width="300" height="365" fill="url(#sheetShardsPat)"/>
</g>
<g x-show="jerseyPattern === 'side_panels'">
    <rect x="15" y="0" width="24" height="365" :fill="jerseyAccentColor" opacity="0.85"/>
    <rect x="261" y="0" width="24" height="365" :fill="jerseyAccentColor" opacity="0.85"/>
</g>
<g x-show="jerseyPattern === 'polygonal_web'">
    <rect x="0" y="0" width="300" height="365" fill="url(#sheetWebPat)"/>
</g>
<g x-show="jerseyPattern === 'camo_splash'">
    <rect x="0" y="0" width="300" height="365" fill="url(#sheetCamoPat)"/>
</g>
<g x-show="jerseyPattern === 'halftone_v'">
    <polygon points="30,70 150,190 270,70 270,115 150,235 30,115" :fill="jerseyAccentColor" opacity="0.28"/>
</g>
<g x-show="jerseyPattern === 'hex_mesh'">
    <rect x="0" y="0" width="300" height="365" fill="url(#sheetHexPat)"/>
</g>
<g x-show="jerseyPattern === 'varsity_split'">
    <rect x="150" y="0" width="150" height="365" :fill="jerseyAccentColor" opacity="0.5"/>
</g>
<g x-show="jerseyPattern === 'chevron_rise'" fill="none" :stroke="jerseyAccentColor" stroke-width="9" opacity="0.8">
    <polyline points="55,215 150,155 245,215"/>
    <polyline points="45,280 150,220 255,280"/>
</g>
<g x-show="jerseyPattern === 'retro_hoops'">
    <rect x="0" y="135" width="300" height="24" :fill="jerseyAccentColor" opacity="0.82"/>
</g>
<g x-show="jerseyPattern === 'minimal_crest'" fill="none">
    <rect x="42" y="60" width="216" height="260" rx="16" :stroke="jerseyAccentColor" stroke-width="2" stroke-dasharray="8 5" opacity="0.48"/>
</g>
<g x-show="jerseyPattern === 'circuit'">
    <rect x="0" y="0" width="300" height="365" fill="url(#sheetCircuitPat)"/>
</g>
