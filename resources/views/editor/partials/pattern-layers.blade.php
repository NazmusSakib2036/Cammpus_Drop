<g x-show="jerseyPattern === 'geometric_shards'">
    <rect x="0" y="0" width="620" height="680" fill="url(#cdShardsPat)" />
    <path d="M190,74 L70,136 M195,84 L75,146 M430,74 L550,136 M425,84 L545,146" :stroke="jerseyAccentColor" stroke-width="5" stroke-linecap="round" opacity="0.9"/>
</g>

<g x-show="jerseyPattern === 'side_panels'">
    <path d="M160,210 L212,265 L212,650 L160,650 Z" :fill="jerseyAccentColor" opacity="0.88" />
    <path d="M460,210 L408,265 L408,650 L460,650 Z" :fill="jerseyAccentColor" opacity="0.88" />
    <path d="M190,68 L220,95 L88,164 L52,140 Z" :fill="jerseyAccentColor" opacity="0.9" />
    <path d="M430,68 L400,95 L532,164 L568,140 Z" :fill="jerseyAccentColor" opacity="0.9" />
</g>

<g x-show="jerseyPattern === 'polygonal_web'">
    <rect x="0" y="0" width="620" height="680" fill="url(#cdWebPat)" />
</g>

<g x-show="jerseyPattern === 'camo_splash'">
    <rect x="0" y="0" width="620" height="680" fill="url(#cdCamoPat)" />
    <path d="M190,76 L85,132 M430,76 L535,132" :stroke="jerseyAccentColor" stroke-width="8" stroke-linecap="round" opacity="0.85"/>
</g>

<g x-show="jerseyPattern === 'diagonal_slash'" fill="none" stroke-linecap="round">
    <line x1="120" y1="470" x2="495" y2="185" :stroke="jerseyAccentColor" stroke-width="18" opacity="0.9" />
    <line x1="140" y1="535" x2="490" y2="270" :stroke="jerseyAccentColor" stroke-width="7" opacity="0.7" />
    <line x1="150" y1="390" x2="455" y2="160" stroke="#FFFFFF" stroke-width="2.5" opacity="0.25" />
</g>

<g x-show="jerseyPattern === 'halftone_v'">
    <polygon points="175,135 310,285 445,135 445,195 310,345 175,195" :fill="jerseyAccentColor" opacity="0.28" />
    <polygon points="175,245 310,395 445,245 445,295 310,445 175,295" :fill="jerseyAccentColor" opacity="0.16" />
    <path d="M185,90 L310,205 L435,90" fill="none" :stroke="jerseyAccentColor" stroke-width="9" stroke-linecap="round" opacity="0.85"/>
</g>

<g x-show="jerseyPattern === 'cyber_stripes'" fill="none" stroke-linecap="round">
    <path d="M100,160 L380,640" stroke="url(#cdSpeedGrad)" stroke-width="42" opacity="0.88" />
    <path d="M150,140 L430,620" stroke="url(#cdSpeedGrad)" stroke-width="16" opacity="0.65" />
    <path d="M60,200 L280,640" stroke="url(#cdSpeedGrad)" stroke-width="10" opacity="0.45" />
</g>

<g x-show="jerseyPattern === 'hex_mesh'">
    <rect x="0" y="0" width="620" height="680" fill="url(#cdHexPat)" />
</g>

<g x-show="jerseyPattern === 'varsity_split'">
    <path :fill="jerseyAccentColor" opacity="0.62" d="M310,60 L588,60 L588,655 L310,655 Z" />
</g>

<g x-show="jerseyPattern === 'chevron_rise'" fill="none" :stroke="jerseyAccentColor" stroke-width="10" stroke-linecap="round" stroke-linejoin="round" opacity="0.78">
    <polyline points="215,350 310,295 405,350" />
    <polyline points="200,435 310,375 420,435" />
    <polyline points="190,520 310,455 430,520" />
</g>

<g x-show="jerseyPattern === 'retro_hoops'">
    <rect x="130" y="255" width="360" height="26" :fill="jerseyAccentColor" opacity="0.82" />
    <rect x="130" y="292" width="360" height="10" :fill="jerseyAccentColor" opacity="0.45" />
</g>

<g x-show="jerseyPattern === 'minimal_crest'" fill="none">
    <rect x="195" y="160" width="230" height="390" rx="22" :stroke="jerseyAccentColor" stroke-width="2" stroke-dasharray="10 6" opacity="0.45" />
    <line x1="255" y1="575" x2="365" y2="575" :stroke="jerseyAccentColor" stroke-width="4" stroke-linecap="round" opacity="0.75" />
</g>

<g x-show="jerseyPattern === 'circuit'">
    <rect x="0" y="0" width="620" height="680" fill="url(#cdCircuitPat)" />
</g>
