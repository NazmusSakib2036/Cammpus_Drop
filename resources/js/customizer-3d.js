import * as THREE from 'three';

// Curated Campus & NUB (Northern University Bangladesh) Ready Theme Designs with High-Res Vector SVG Graphics
export const READY_THEMES = {
    nub_cseday: {
        id: 'nub_cseday',
        name: 'NUB CSE Day 2026',
        subtitle: 'Batch 64 Sec 9B // Official Varsity Badge',
        color: '#0F172A',
        textColor: '#38BDF8',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 72,
        textPosition: 'below',
        defaultText: 'NORTHERN UNIVERSITY BANGLADESH // CSE DAY',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubBlueGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#38BDF8"/>
                        <stop offset="50%" stop-color="#0284C7"/>
                        <stop offset="100%" stop-color="#1D4ED8"/>
                    </linearGradient>
                    <linearGradient id="nubNeonCyan" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#67E8F9"/>
                        <stop offset="100%" stop-color="#06B6D4"/>
                    </linearGradient>
                    <radialGradient id="nubGlow" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#0284C7" stop-opacity="0.45"/>
                        <stop offset="100%" stop-color="#0284C7" stop-opacity="0"/>
                    </radialGradient>
                    <filter id="nubShadow" x="-10%" y="-10%" width="120%" height="120%">
                        <feDropShadow dx="0" dy="8" stdDeviation="12" flood-color="#0284C7" flood-opacity="0.6"/>
                    </filter>
                    <path id="nubTopArch" d="M 170 380 A 240 240 0 0 1 630 380" fill="none" />
                </defs>

                <!-- Outer Glow & Background Disk -->
                <circle cx="400" cy="400" r="380" fill="url(#nubGlow)"/>
                <circle cx="400" cy="400" r="360" fill="#070D1E" stroke="url(#nubBlueGrad)" stroke-width="12" filter="url(#nubShadow)"/>
                <circle cx="400" cy="400" r="338" fill="none" stroke="#38BDF8" stroke-width="3" stroke-dasharray="14 7"/>

                <!-- Circular Arched Text: NORTHERN UNIVERSITY BANGLADESH -->
                <text font-family="'Space Grotesk', 'Impact', sans-serif" font-size="30" font-weight="900" fill="#E0F2FE" letter-spacing="9">
                    <textPath href="#nubTopArch" startOffset="50%" text-anchor="middle">
                        ★ NORTHERN UNIVERSITY BANGLADESH ★
                    </textPath>
                </text>

                <!-- Inner University Crest Emblem -->
                <circle cx="400" cy="225" r="54" fill="#0C1938" stroke="url(#nubNeonCyan)" stroke-width="4"/>
                <circle cx="400" cy="225" r="44" fill="none" stroke="#38BDF8" stroke-width="1.5" stroke-dasharray="4 4"/>
                <!-- Flame of Knowledge & Open Book -->
                <path d="M400,185 C392,198 408,206 400,222 C395,206 385,204 400,185 Z" fill="#38BDF8"/>
                <path d="M375,235 C388,230 400,234 400,234 C400,234 412,230 425,235 L420,248 C410,244 400,246 400,246 C400,246 390,244 380,248 Z" fill="#67E8F9"/>
                <text x="400" y="260" font-family="'Space Grotesk', sans-serif" font-size="11" font-weight="bold" fill="#BAE6FD" text-anchor="middle" letter-spacing="1.5">Nub.ac.bd</text>

                <!-- Giant 3D CSE Varsity Lettering -->
                <text x="400" y="375" font-family="'Space Grotesk', 'Impact', sans-serif" font-size="130" font-weight="900" fill="url(#nubNeonCyan)" text-anchor="middle" letter-spacing="14" filter="url(#nubShadow)">CSE</text>
                <text x="400" y="405" font-family="'Space Grotesk', sans-serif" font-size="17" font-weight="900" fill="#F0F9FF" text-anchor="middle" letter-spacing="5">COMPUTER SCIENCE AND ENGINEERING</text>
                <text x="400" y="425" font-family="'Space Grotesk', sans-serif" font-size="12" font-weight="bold" fill="#7DD3FC" text-anchor="middle" letter-spacing="3.5">LEARN • BUILD • GROW • TOGETHER</text>

                <!-- Code Brackets & Tech Laurel Wreath -->
                <g fill="none" stroke="#38BDF8" stroke-width="4" stroke-linecap="round" stroke-linejoin="round">
                    <polyline points="370,455 350,470 370,485"/>
                    <line x1="390" y1="490" x2="410" y2="450"/>
                    <polyline points="430,455 450,470 430,485"/>
                </g>

                <!-- Left & Right Stylized Laurel Leaves -->
                <g fill="url(#nubBlueGrad)" stroke="#38BDF8" stroke-width="2">
                    <path d="M210,360 C180,310 200,250 250,230 C235,270 230,320 210,360 Z"/>
                    <path d="M195,430 C165,380 175,320 220,290 C215,340 210,390 195,430 Z"/>
                    <path d="M215,500 C185,460 185,400 230,370 C230,420 230,470 215,500 Z"/>
                    
                    <path d="M590,360 C620,310 600,250 550,230 C565,270 570,320 590,360 Z"/>
                    <path d="M605,430 C635,380 625,320 580,290 C585,340 590,390 605,430 Z"/>
                    <path d="M585,500 C615,460 615,400 570,370 C570,420 570,470 585,500 Z"/>
                </g>

                <!-- Primary Ribbon Banner 1: BATCH - 64 -->
                <polygon points="290,515 510,515 490,545 310,545" fill="#0C1D42" stroke="#38BDF8" stroke-width="3"/>
                <text x="400" y="538" font-family="'Space Grotesk', sans-serif" font-size="20" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="6">BATCH - 64</text>

                <!-- Primary Ribbon Banner 2: SECTION 9B -->
                <polygon points="230,555 570,555 540,610 260,610" fill="url(#nubBlueGrad)" stroke="#E0F2FE" stroke-width="4"/>
                <text x="400" y="595" font-family="'Space Grotesk', sans-serif" font-size="34" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">SECTION 9B</text>

                <!-- Bottom Curved Banner: NUB CSE DAY -->
                <path d="M250,620 L550,620 L520,665 L280,665 Z" fill="#070D1E" stroke="#38BDF8" stroke-width="3"/>
                <text x="400" y="652" font-family="'Space Grotesk', sans-serif" font-size="22" font-weight="900" fill="#38BDF8" text-anchor="middle" letter-spacing="6">★ NUB CSE DAY ★</text>
            </svg>
        `)}`
    },
    nub_robotics: {
        id: 'nub_robotics',
        name: 'NUB Robotics Society',
        subtitle: 'Mechatronics & Automation Club',
        color: '#090D16',
        textColor: '#38BDF8',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 72,
        textPosition: 'below',
        defaultText: 'NUB ROBOTICS // DHAKA 2026',
        scale: 0.68,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="roboGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#06B6D4"/>
                        <stop offset="50%" stop-color="#3B82F6"/>
                        <stop offset="100%" stop-color="#7C3AED"/>
                    </linearGradient>
                </defs>
                <circle cx="400" cy="400" r="350" fill="#0A0F1D" stroke="url(#roboGrad)" stroke-width="10"/>
                <polygon points="400,100 660,250 660,550 400,700 140,550 140,250" fill="none" stroke="#38BDF8" stroke-width="6" stroke-dasharray="20 10"/>
                <!-- Robotic Core Gear -->
                <circle cx="400" cy="380" r="160" fill="#0F172A" stroke="url(#roboGrad)" stroke-width="12"/>
                <polygon points="400,260 480,330 450,420 350,420 320,330" fill="url(#roboGrad)"/>
                <circle cx="400" cy="380" r="45" fill="#38BDF8"/>
                <line x1="280" y1="380" x2="200" y2="380" stroke="#06B6D4" stroke-width="6"/>
                <line x1="520" y1="380" x2="600" y2="380" stroke="#06B6D4" stroke-width="6"/>
                <line x1="400" y1="260" x2="400" y2="180" stroke="#06B6D4" stroke-width="6"/>
                <text x="400" y="580" font-family="'Space Grotesk', sans-serif" font-size="34" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">NUB ROBOTICS</text>
                <text x="400" y="620" font-family="'Space Grotesk', sans-serif" font-size="18" font-weight="700" fill="#38BDF8" text-anchor="middle" letter-spacing="6">INNOVATION • AUTOMATION • DHAKA</text>
            </svg>
        `)}`
    },
    nub_varsity: {
        id: 'nub_varsity',
        name: 'NUB Official Varsity 2002',
        subtitle: 'Northern University Bangladesh // Crest',
        color: '#1E1B4B',
        textColor: '#FBBF24',
        fontFamily: "'Times New Roman', serif",
        fontSize: 72,
        textPosition: 'below',
        defaultText: 'NORTHERN UNIVERSITY BANGLADESH',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubGold" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FDE047"/>
                        <stop offset="100%" stop-color="#D97706"/>
                    </linearGradient>
                </defs>
                <circle cx="400" cy="400" r="350" fill="#0C152E" stroke="url(#nubGold)" stroke-width="12"/>
                <circle cx="400" cy="400" r="320" fill="none" stroke="#FFFFFF" stroke-width="3"/>
                <polygon points="400,160 490,260 490,480 400,560 310,480 310,260" fill="none" stroke="url(#nubGold)" stroke-width="8"/>
                <path d="M400,210 C410,230 425,245 425,270 C425,295 400,310 400,310 C400,310 375,295 375,270 C375,245 390,230 400,210 Z" fill="url(#nubGold)"/>
                <text x="400" y="400" font-family="'Times New Roman', serif" font-size="80" font-weight="bold" fill="#FFFFFF" text-anchor="middle" letter-spacing="10">NUB</text>
                <text x="400" y="445" font-family="'Times New Roman', serif" font-size="22" font-weight="bold" fill="url(#nubGold)" text-anchor="middle" letter-spacing="5">ESTABLISHED 2002</text>
                <rect x="200" y="600" width="400" height="40" rx="8" fill="#D97706"/>
                <text x="400" y="626" font-family="'Times New Roman', serif" font-size="20" font-weight="bold" fill="#0C152E" text-anchor="middle" letter-spacing="4">KNOWLEDGE • LEADERSHIP • EXCELLENCE</text>
            </svg>
        `)}`
    },
    nub_wildcats: {
        id: 'nub_wildcats',
        name: 'NUB Wildcats Athletics Jersey',
        subtitle: 'Sports & Esports Division // 26',
        color: '#0F172A',
        textColor: '#38BDF8',
        fontFamily: "'Impact', sans-serif",
        fontSize: 74,
        textPosition: 'below',
        defaultText: 'NUB WILDCATS // ATHLETICS 26',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-indigo-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="catGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#38BDF8"/>
                        <stop offset="100%" stop-color="#4F46E5"/>
                    </linearGradient>
                </defs>
                <!-- Athletic Shield -->
                <polygon points="400,80 680,180 620,560 400,720 180,560 120,180" fill="#090E1A" stroke="url(#catGrad)" stroke-width="12"/>
                <!-- Panther / Beast Silhouette -->
                <polygon points="400,240 520,320 560,420 480,420 400,480 320,420 240,420 280,320" fill="url(#catGrad)"/>
                <polygon points="360,330 380,350 350,370" fill="#FFFFFF"/>
                <polygon points="440,330 420,350 450,370" fill="#FFFFFF"/>
                <!-- Bold Varsity 26 -->
                <text x="400" y="580" font-family="'Impact', sans-serif" font-size="110" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">26</text>
                <text x="400" y="650" font-family="'Space Grotesk', sans-serif" font-size="28" font-weight="900" fill="#38BDF8" text-anchor="middle" letter-spacing="8">NUB WILDCATS</text>
            </svg>
        `)}`
    },
    nub_acm: {
        id: 'nub_acm',
        name: 'NUB ACM Coding Guild',
        subtitle: 'Northern Competitive Programming // ACM-ICPC',
        color: '#022C22',
        textColor: '#34D399',
        fontFamily: "'Space Grotesk', monospace",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'NUB ACM-ICPC // ALGORITHM GUILD',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="acmGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#10B981"/>
                        <stop offset="50%" stop-color="#06B6D4"/>
                        <stop offset="100%" stop-color="#3B82F6"/>
                    </linearGradient>
                </defs>
                <polygon points="400,60 700,220 700,580 400,740 100,580 100,220" fill="#061A14" stroke="url(#acmGrad)" stroke-width="10"/>
                <polygon points="400,100 660,240 660,560 400,700 140,560 140,240" fill="none" stroke="#10B981" stroke-width="3" stroke-dasharray="16 8"/>
                <text x="400" y="290" font-family="'Space Grotesk', monospace" font-size="28" font-weight="bold" fill="#34D399" text-anchor="middle" letter-spacing="6">&lt; NORTHERN UNIVERSITY &gt;</text>
                <path d="M260,370 L190,440 L260,510" fill="none" stroke="url(#acmGrad)" stroke-width="22" stroke-linecap="round" stroke-linejoin="round"/>
                <path d="M540,370 L610,440 L540,510" fill="none" stroke="url(#acmGrad)" stroke-width="22" stroke-linecap="round" stroke-linejoin="round"/>
                <line x1="440" y1="360" x2="360" y2="520" stroke="#38BDF8" stroke-width="16" stroke-linecap="round"/>
                <circle cx="400" cy="440" r="16" fill="#10B981"/>
                <text x="400" y="600" font-family="'Impact', sans-serif" font-size="46" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="4">ACM-ICPC BATCH</text>
                <text x="400" y="650" font-family="'Courier New', monospace" font-size="22" font-weight="bold" fill="#34D399" text-anchor="middle" letter-spacing="4">ACCEPTED // 0.00s // NUB CSE</text>
            </svg>
        `)}`
    },
    nub_esports: {
        id: 'nub_esports',
        name: 'NUB Apex Champions',
        subtitle: 'Northern Inter-University Esports League',
        color: '#1E1B4B',
        textColor: '#FBBF24',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 72,
        textPosition: 'below',
        defaultText: 'NORTHERN ESPORTS // CHAMPIONS 2026',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="goldTrophy" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FDE047"/>
                        <stop offset="50%" stop-color="#EAB308"/>
                        <stop offset="100%" stop-color="#CA8A04"/>
                    </linearGradient>
                    <linearGradient id="purpleNeon" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#818CF8"/>
                        <stop offset="100%" stop-color="#C084FC"/>
                    </linearGradient>
                </defs>
                <circle cx="400" cy="400" r="330" fill="#0C0A26" stroke="url(#purpleNeon)" stroke-width="10"/>
                <polygon points="400,90 480,180 620,180 520,260 560,400 400,320 240,400 280,260 180,180 320,180" fill="none" stroke="url(#goldTrophy)" stroke-width="5" opacity="0.4"/>
                <path d="M290,260 L510,260 L480,410 C480,470 430,510 400,510 C370,510 320,470 320,410 Z" fill="url(#goldTrophy)" stroke="#FFFFFF" stroke-width="4"/>
                <path d="M290,280 C230,280 230,370 290,380" fill="none" stroke="url(#goldTrophy)" stroke-width="14" stroke-linecap="round"/>
                <path d="M510,280 C570,280 570,370 510,380" fill="none" stroke="url(#goldTrophy)" stroke-width="14" stroke-linecap="round"/>
                <rect x="360" y="510" width="80" height="40" fill="#CA8A04"/>
                <polygon points="320,550 480,550 510,610 290,610" fill="#1E1B4B" stroke="url(#goldTrophy)" stroke-width="4"/>
                <text x="400" y="590" font-family="'Impact', sans-serif" font-size="28" font-weight="900" fill="#FDE047" text-anchor="middle" letter-spacing="4">#1 CHAMPION</text>
                <text x="400" y="660" font-family="'Space Grotesk', sans-serif" font-size="30" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="6">NUB ESPORTS 2026</text>
            </svg>
        `)}`
    },
    nub_textile: {
        id: 'nub_textile',
        name: 'NUB Textile & Fashion',
        subtitle: 'Department of Textile Engineering // Sustainable',
        color: '#1C1917',
        textColor: '#F59E0B',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'NUB TEXTILE // SUSTAINABLE FASHION 2026',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4V5a2 2 0 012-2h4a2 2 0 012 2v12a4 4 0 01-4 4zm0 0h12a2 2 0 002-2v-4a2 2 0 00-2-2h-2.343M11 7.343l1.657-1.657a2 2 0 012.828 0l2.829 2.829a2 2 0 010 2.828l-8.486 8.485M7 17h.01"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <circle cx="400" cy="400" r="330" fill="#0C0A09" stroke="#F59E0B" stroke-width="8"/>
                <circle cx="400" cy="400" r="300" fill="none" stroke="#78716C" stroke-width="2" stroke-dasharray="10 6"/>
                <g stroke="#D97706" stroke-width="8" stroke-linecap="round" fill="none">
                    <line x1="260" y1="280" x2="540" y2="280"/>
                    <line x1="240" y1="360" x2="560" y2="360"/>
                    <line x1="240" y1="440" x2="560" y2="440"/>
                    <line x1="260" y1="520" x2="540" y2="520"/>
                    <line x1="300" y1="240" x2="300" y2="560"/>
                    <line x1="380" y1="220" x2="380" y2="580"/>
                    <line x1="460" y1="240" x2="460" y2="560"/>
                </g>
                <circle cx="380" cy="400" r="35" fill="#F59E0B"/>
                <text x="400" y="630" font-family="'Space Grotesk', sans-serif" font-size="34" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="6">NUB TEXTILE ENG.</text>
                <text x="400" y="670" font-family="'Courier New', monospace" font-size="20" fill="#F59E0B" text-anchor="middle" letter-spacing="4">WEAVING THE FUTURE // 2026</text>
            </svg>
        `)}`
    },
    nub_pharmacy: {
        id: 'nub_pharmacy',
        name: 'NUB Pharmacy Guild',
        subtitle: 'Faculty of Life Sciences & Pharmacy',
        color: '#0F172A',
        textColor: '#38BDF8',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'NUB PHARMACY // PRECISION HEALTH',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <circle cx="400" cy="400" r="330" fill="#090E1A" stroke="#0EA5E9" stroke-width="10"/>
                <!-- Benzene Hexagon Rings -->
                <polygon points="400,170 470,210 470,290 400,330 330,290 330,210" fill="none" stroke="#38BDF8" stroke-width="6"/>
                <polygon points="400,200 450,230 450,280 400,310 350,280 350,230" fill="none" stroke="#0284C7" stroke-width="3"/>
                <!-- DNA Helix Strands -->
                <path d="M330,330 C370,410 430,410 470,490 C430,570 370,570 330,650" fill="none" stroke="#38BDF8" stroke-width="8" stroke-linecap="round"/>
                <path d="M470,330 C430,410 370,410 330,490 C370,570 430,570 470,650" fill="none" stroke="#10B981" stroke-width="8" stroke-linecap="round"/>
                <line x1="365" y1="380" x2="435" y2="380" stroke="#FFFFFF" stroke-width="4"/>
                <line x1="375" y1="440" x2="425" y2="440" stroke="#FFFFFF" stroke-width="4"/>
                <line x1="365" y1="520" x2="435" y2="520" stroke="#FFFFFF" stroke-width="4"/>
                <line x1="375" y1="580" x2="425" y2="580" stroke="#FFFFFF" stroke-width="4"/>
                <text x="400" y="670" font-family="'Space Grotesk', sans-serif" font-size="30" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="6">NUB PHARMACY 2026</text>
            </svg>
        `)}`
    },
    nub_debate: {
        id: 'nub_debate',
        name: 'NUB Debating Club',
        subtitle: 'NUDC Champions // Parliamentary',
        color: '#2E1065',
        textColor: '#FDE047',
        fontFamily: "'Times New Roman', serif",
        fontSize: 72,
        textPosition: 'below',
        defaultText: 'NUB DEBATING CLUB // VOX VERITAS',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-purple-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 100-6 3 3 0 000 6z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <circle cx="400" cy="400" r="330" fill="#1E0A3C" stroke="#A855F7" stroke-width="10"/>
                <circle cx="400" cy="400" r="300" fill="none" stroke="#FDE047" stroke-width="3"/>
                <!-- Laurel Wreath -->
                <path d="M220,440 C190,320 260,190 380,150" fill="none" stroke="#FDE047" stroke-width="12" stroke-linecap="round"/>
                <path d="M580,440 C610,320 540,190 420,150" fill="none" stroke="#FDE047" stroke-width="12" stroke-linecap="round"/>
                <!-- Microphone / Podium -->
                <rect x="360" y="220" width="80" height="130" rx="40" fill="#FDE047" stroke="#FFFFFF" stroke-width="4"/>
                <path d="M330,310 C330,400 470,400 470,310" fill="none" stroke="#FFFFFF" stroke-width="10" stroke-linecap="round"/>
                <line x1="400" y1="400" x2="400" y2="480" stroke="#FFFFFF" stroke-width="12"/>
                <rect x="330" y="480" width="140" height="30" rx="6" fill="#FDE047"/>
                <text x="400" y="580" font-family="'Times New Roman', serif" font-size="44" font-weight="bold" fill="#FDE047" text-anchor="middle" letter-spacing="6">NUDC CHAMPIONS</text>
                <text x="400" y="630" font-family="'Space Grotesk', sans-serif" font-size="24" font-weight="bold" fill="#E9D5FF" text-anchor="middle" letter-spacing="6">NORTHERN UNIVERSITY BANGLADESH</text>
            </svg>
        `)}`
    },
    cyber_mecha: {
        id: 'cyber_mecha',
        name: 'Cyber Mecha 2026',
        subtitle: 'BUET Robotics // Mecha Spec',
        color: '#0F172A',
        textColor: '#38BDF8',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'BUET ROBOTICS // MECHA 2026',
        scale: 0.68,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="cyberGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#06B6D4" />
                        <stop offset="50%" stop-color="#7C3AED" />
                        <stop offset="100%" stop-color="#3B82F6" />
                    </linearGradient>
                    <radialGradient id="cyberGlow" cx="50%" cy="50%" r="50%">
                        <stop offset="0%" stop-color="#06B6D4" stop-opacity="0.35"/>
                        <stop offset="100%" stop-color="#06B6D4" stop-opacity="0"/>
                    </radialGradient>
                </defs>
                <circle cx="400" cy="400" r="340" fill="url(#cyberGlow)"/>
                <!-- Outer Tech Octagon -->
                <polygon points="400,80 680,180 720,480 580,700 220,700 80,480 120,180" fill="none" stroke="url(#cyberGrad)" stroke-width="8" stroke-dasharray="24 12" />
                <polygon points="400,110 650,200 680,470 560,670 240,670 120,470 150,200" fill="rgba(15,23,42,0.85)" stroke="#38BDF8" stroke-width="4" />
                <!-- Core Hex Shield -->
                <polygon points="400,170 580,270 580,490 400,590 220,490 220,270" fill="none" stroke="#7C3AED" stroke-width="6"/>
                <!-- Mecha Face Emblem -->
                <path d="M280,310 L520,310 L480,430 L400,510 L320,430 Z" fill="url(#cyberGrad)"/>
                <polygon points="340,350 380,380 340,410" fill="#0F172A"/>
                <polygon points="460,350 420,380 460,410" fill="#0F172A"/>
                <circle cx="400" cy="380" r="14" fill="#38BDF8"/>
                <!-- Tech Accents -->
                <line x1="160" y1="400" x2="220" y2="400" stroke="#06B6D4" stroke-width="5"/>
                <line x1="580" y1="400" x2="640" y2="400" stroke="#06B6D4" stroke-width="5"/>
                <rect x="370" y="550" width="60" height="12" rx="6" fill="#38BDF8"/>
                <text x="400" y="640" font-family="'Courier New', monospace" font-size="28" font-weight="900" fill="#38BDF8" text-anchor="middle" letter-spacing="6">// UNIT-01 // SPEC-X</text>
            </svg>
        `)}`
    },
    du_varsity: {
        id: 'du_varsity',
        name: 'DU 1921 Heritage',
        subtitle: 'Dhaka University // Collegiate',
        color: '#881337',
        textColor: '#FFFFFF',
        fontFamily: "'Times New Roman', serif",
        fontSize: 72,
        textPosition: 'below',
        defaultText: 'DHAKA UNIVERSITY // 1921',
        scale: 0.70,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FDE047"/>
                        <stop offset="100%" stop-color="#CA8A04"/>
                    </linearGradient>
                </defs>
                <!-- Double Varsity Circle -->
                <circle cx="400" cy="400" r="330" fill="none" stroke="url(#goldGrad)" stroke-width="12"/>
                <circle cx="400" cy="400" r="300" fill="#4C0519" stroke="#FFFFFF" stroke-width="4"/>
                <!-- Laurel Wreath Leaves -->
                <path d="M220,460 C200,340 260,220 380,180" fill="none" stroke="url(#goldGrad)" stroke-width="10" stroke-linecap="round"/>
                <path d="M580,460 C600,340 540,220 420,180" fill="none" stroke="url(#goldGrad)" stroke-width="10" stroke-linecap="round"/>
                <!-- Torch & Open Book -->
                <path d="M340,380 L400,350 L460,380 L460,470 L400,440 L340,470 Z" fill="#FFFFFF" stroke="url(#goldGrad)" stroke-width="6"/>
                <polygon points="400,220 375,320 425,320" fill="url(#goldGrad)"/>
                <circle cx="400" cy="205" r="24" fill="#F97316"/>
                <!-- Stars -->
                <polygon points="400,530 408,552 430,552 412,566 418,588 400,574 382,588 388,566 370,552 392,552" fill="url(#goldGrad)"/>
                <polygon points="340,545 346,561 364,561 349,572 354,588 340,578 326,588 331,572 316,561 334,561" fill="url(#goldGrad)"/>
                <polygon points="460,545 466,561 484,561 469,572 474,588 460,578 446,588 451,572 436,561 454,561" fill="url(#goldGrad)"/>
                <text x="400" y="630" font-family="'Times New Roman', serif" font-size="34" font-weight="bold" fill="url(#goldGrad)" text-anchor="middle" letter-spacing="8">EST. 1921 • VERITAS</text>
            </svg>
        `)}`
    },
    nsu_cyberfest: {
        id: 'nsu_cyberfest',
        name: 'NSU CyberFest Streetwear',
        subtitle: 'North South ACM // Cyberpunk',
        color: '#1E1B4B',
        textColor: '#C084FC',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'NSU ACM // CYBERFEST 2026',
        scale: 0.68,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="neonViolet" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#E879F9"/>
                        <stop offset="100%" stop-color="#8B5CF6"/>
                    </linearGradient>
                </defs>
                <!-- Cyberpunk Diamond Frame -->
                <polygon points="400,60 720,400 400,740 80,400" fill="rgba(30,27,75,0.9)" stroke="url(#neonViolet)" stroke-width="10"/>
                <polygon points="400,100 680,400 400,700 120,400" fill="none" stroke="#06B6D4" stroke-width="4" stroke-dasharray="16 8"/>
                <!-- Crossed Neon Lightning Bolts -->
                <path d="M350,220 L300,380 L380,380 L320,560 L480,390 L400,390 L460,220 Z" fill="url(#neonViolet)" stroke="#FFFFFF" stroke-width="3"/>
                <!-- Binary Circuit Grid -->
                <circle cx="400" cy="400" r="140" fill="none" stroke="#E879F9" stroke-width="4"/>
                <line x1="260" y1="400" x2="150" y2="400" stroke="#06B6D4" stroke-width="6"/>
                <line x1="540" y1="400" x2="650" y2="400" stroke="#06B6D4" stroke-width="6"/>
                <text x="400" y="620" font-family="'Space Grotesk', sans-serif" font-size="28" font-weight="900" fill="#E879F9" text-anchor="middle" letter-spacing="6">HACK // BUILD // OVERRIDE</text>
            </svg>
        `)}`
    },
    apex_esports: {
        id: 'apex_esports',
        name: 'Apex Esports Pro',
        subtitle: 'Gaming Crest // Falcon Apex',
        color: '#172033',
        textColor: '#F59E0B',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 72,
        textPosition: 'below',
        defaultText: 'APEX LEGENDS // ESPORTS BD',
        scale: 0.68,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5M14 4l-2-1-2 1M4 7l2-1M4 7l2 1M4 7v2.5M12 21l-2-1m2 1l2-1m-2 1v-2.5M6 18l-2-1v-2.5M18 18l2-1v-2.5"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="amberGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FBBF24"/>
                        <stop offset="100%" stop-color="#EA580C"/>
                    </linearGradient>
                </defs>
                <!-- Shield Base -->
                <path d="M400,90 L680,180 L630,520 L400,720 L170,520 L120,180 Z" fill="#0B132B" stroke="url(#amberGrad)" stroke-width="12"/>
                <!-- Falcon / Beast Wings -->
                <polygon points="400,240 540,320 600,440 500,420 400,490 300,420 200,440 260,320" fill="url(#amberGrad)"/>
                <!-- Eye & Crown Peak -->
                <polygon points="400,160 430,220 400,260 370,220" fill="#FFFFFF"/>
                <circle cx="400" cy="220" r="10" fill="#DC2626"/>
                <!-- Accent Stars -->
                <polygon points="340,600 345,612 358,612 347,620 351,632 340,624 329,632 333,620 322,612 335,612" fill="#FBBF24"/>
                <polygon points="400,610 406,624 421,624 409,634 414,648 400,638 386,648 391,634 379,624 394,624" fill="#FBBF24"/>
                <polygon points="460,600 465,612 478,612 467,620 471,632 460,624 449,632 453,620 442,612 455,612" fill="#FBBF24"/>
            </svg>
        `)}`
    },
    urban_minimal: {
        id: 'urban_minimal',
        name: 'AeroDrop Urban Studio',
        subtitle: 'Swiss Minimalist // Coordinates',
        color: '#F8FAFC',
        textColor: '#0F172A',
        fontFamily: "'Plus Jakarta Sans', sans-serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'CAMPUSDROP // URBAN EDITION',
        scale: 0.65,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2V6zM14 6a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2V6zM4 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2H6a2 2 0 01-2-2v-2zM14 16a2 2 0 012-2h2a2 2 0 012 2v2a2 2 0 01-2 2h-2a2 2 0 01-2-2v-2z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <!-- Clean Minimalist Box & Crosshairs -->
                <rect x="120" y="120" width="560" height="560" fill="none" stroke="#0F172A" stroke-width="10"/>
                <line x1="400" y1="80" x2="400" y2="160" stroke="#0F172A" stroke-width="8"/>
                <line x1="400" y1="640" x2="400" y2="720" stroke="#0F172A" stroke-width="8"/>
                <line x1="80" y1="400" x2="160" y2="400" stroke="#0F172A" stroke-width="8"/>
                <line x1="640" y1="400" x2="720" y2="400" stroke="#0F172A" stroke-width="8"/>
                <!-- Central Typography & Barcode -->
                <text x="400" y="320" font-family="'Space Grotesk', sans-serif" font-size="64" font-weight="900" fill="#0F172A" text-anchor="middle" letter-spacing="12">CAMPUS</text>
                <text x="400" y="380" font-family="'Space Grotesk', sans-serif" font-size="36" font-weight="700" fill="#7C3AED" text-anchor="middle" letter-spacing="16">STUDIO</text>
                <!-- Barcode Lines -->
                <g fill="#0F172A" transform="translate(190, 440)">
                    <rect x="0" y="0" width="8" height="60"/>
                    <rect x="14" y="0" width="16" height="60"/>
                    <rect x="36" y="0" width="6" height="60"/>
                    <rect x="48" y="0" width="22" height="60"/>
                    <rect x="76" y="0" width="10" height="60"/>
                    <rect x="94" y="0" width="18" height="60"/>
                    <rect x="120" y="0" width="6" height="60"/>
                    <rect x="134" y="0" width="26" height="60"/>
                    <rect x="168" y="0" width="8" height="60"/>
                    <rect x="184" y="0" width="16" height="60"/>
                    <rect x="208" y="0" width="22" height="60"/>
                    <rect x="238" y="0" width="10" height="60"/>
                    <rect x="256" y="0" width="30" height="60"/>
                    <rect x="294" y="0" width="8" height="60"/>
                    <rect x="310" y="0" width="16" height="60"/>
                    <rect x="334" y="0" width="24" height="60"/>
                    <rect x="366" y="0" width="12" height="60"/>
                    <rect x="386" y="0" width="20" height="60"/>
                </g>
                <text x="400" y="560" font-family="'Courier New', monospace" font-size="22" font-weight="bold" fill="#0F172A" text-anchor="middle" letter-spacing="4">23.7260 N / 90.3976 E // AUTHENTIC</text>
            </svg>
        `)}`
    },
    cse_matrix: {
        id: 'cse_matrix',
        name: 'CSE Neural Matrix Drop',
        subtitle: 'Computer Science // Silicon Chip',
        color: '#064E3B',
        textColor: '#34D399',
        fontFamily: "'Courier New', monospace",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'DEPT OF CSE // HACKATHON',
        scale: 0.68,
        y: 0.05,
        iconSvg: '<svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="emeraldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="100%" stop-color="#059669"/>
                    </linearGradient>
                </defs>
                <!-- CPU Silicon Square -->
                <rect x="240" y="240" width="320" height="320" rx="30" fill="#022C22" stroke="url(#emeraldGrad)" stroke-width="12"/>
                <!-- Pin Bus Traces -->
                <g stroke="#34D399" stroke-width="6" stroke-linecap="round">
                    <line x1="300" y1="140" x2="300" y2="240"/><line x1="360" y1="110" x2="360" y2="240"/>
                    <line x1="440" y1="110" x2="440" y2="240"/><line x1="500" y1="140" x2="500" y2="240"/>
                    <line x1="300" y1="560" x2="300" y2="660"/><line x1="360" y1="560" x2="360" y2="690"/>
                    <line x1="440" y1="560" x2="440" y2="690"/><line x1="500" y1="560" x2="500" y2="660"/>
                    <line x1="140" y1="300" x2="240" y2="300"/><line x1="110" y1="360" x2="240" y2="360"/>
                    <line x1="110" y1="440" x2="240" y2="440"/><line x1="140" y1="500" x2="240" y2="500"/>
                    <line x1="560" y1="300" x2="660" y2="300"/><line x1="560" y1="360" x2="690" y2="360"/>
                    <line x1="560" y1="440" x2="690" y2="440"/><line x1="560" y1="500" x2="660" y2="500"/>
                </g>
                <!-- Terminal Prompt in CPU -->
                <text x="400" y="380" font-family="'Courier New', monospace" font-size="48" font-weight="bold" fill="#34D399" text-anchor="middle">&gt; RUN_</text>
                <text x="400" y="440" font-family="'Courier New', monospace" font-size="24" font-weight="bold" fill="#A7F3D0" text-anchor="middle">01000011 01010011 01000101</text>
            </svg>
        `)}`
    }
};

export class Customizer3D {
    constructor(containerId, options = {}) {
        this.container = document.getElementById(containerId);
        if (!this.container) return;

        this.options = Object.assign({
            productType: 'hoodie',
            defaultColor: '#0F172A',
            onColorChange: null,
            onSnapshotReady: null,
        }, options);

        this.currentView = 'front';
        this.currentSide = 'front'; // 'front' or 'back'
        this.layers = {
            front: {
                image: null,
                text: '',
                textColor: '#FFFFFF',
                fontFamily: "'Space Grotesk', sans-serif",
                fontSize: 72,
                textPosition: 'below', // 'below', 'above', 'center'
                scale: 1.0,
                x: 0,
                y: 0,
                rotation: 0,
            },
            back: {
                image: null,
                text: '',
                textColor: '#38BDF8',
                fontFamily: "'Space Grotesk', sans-serif",
                fontSize: 72,
                textPosition: 'below',
                scale: 1.0,
                x: 0,
                y: 0,
                rotation: 0,
            }
        };

        this.history = [];
        this.historyIndex = -1;

        this.init();
    }

    init() {
        // Scene, Camera, Renderer (Guarded against 0x0 container size during modal transitions)
        const width = (this.container.clientWidth && this.container.clientWidth > 50) ? this.container.clientWidth : 800;
        const height = (this.container.clientHeight && this.container.clientHeight > 50) ? this.container.clientHeight : 520;

        this.scene = new THREE.Scene();
        this.camera = new THREE.PerspectiveCamera(40, width / height, 0.1, 1000);
        this.camera.position.set(0, 0, 4.2);

        this.renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            preserveDrawingBuffer: true,
        });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.15;
        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // Studio Lighting Setup - Commercial 3D Apparel Showcase
        const ambient = new THREE.AmbientLight(0xffffff, 1.4);
        this.scene.add(ambient);

        // Key light: direct front-top-right (illuminates front decal brilliantly)
        const keyLight = new THREE.DirectionalLight(0xffffff, 2.2);
        keyLight.position.set(2.5, 4.0, 3.5);
        this.scene.add(keyLight);

        // Fill light: front-left (softens deep shadows on dark fabrics)
        const fillLight = new THREE.DirectionalLight(0xf1f5f9, 1.5);
        fillLight.position.set(-3.0, 1.5, 3.0);
        this.scene.add(fillLight);

        // Top / Shoulder light: gives crisp highlights along collar, hood, and shoulders
        const topLight = new THREE.DirectionalLight(0xffffff, 1.2);
        topLight.position.set(0, 5.0, 1.0);
        this.scene.add(topLight);

        // Back Key Rim Light (Violet glow) - separates garment silhouette from dark background
        const rimLightViolet = new THREE.DirectionalLight(0x818CF8, 2.4);
        rimLightViolet.position.set(-4.0, 2.5, -3.5);
        this.scene.add(rimLightViolet);

        // Back Fill Rim Light (Cyan glow)
        const rimLightCyan = new THREE.DirectionalLight(0x38BDF8, 2.4);
        rimLightCyan.position.set(4.0, 2.5, -3.5);
        this.scene.add(rimLightCyan);

        // Studio Floor Soft Contact Shadow
        try {
            const shadowCanvas = document.createElement('canvas');
            shadowCanvas.width = 256;
            shadowCanvas.height = 256;
            const sCtx = shadowCanvas.getContext('2d');
            const radGrad = sCtx.createRadialGradient(128, 128, 10, 128, 128, 120);
            radGrad.addColorStop(0, 'rgba(0, 0, 0, 0.6)');
            radGrad.addColorStop(0.5, 'rgba(0, 0, 0, 0.25)');
            radGrad.addColorStop(1, 'rgba(0, 0, 0, 0)');
            sCtx.fillStyle = radGrad;
            sCtx.fillRect(0, 0, 256, 256);
            const shadowTexture = new THREE.CanvasTexture(shadowCanvas);
            const shadowGeo = new THREE.PlaneGeometry(3.6, 3.6);
            const shadowMat = new THREE.MeshBasicMaterial({
                map: shadowTexture,
                transparent: true,
                opacity: 0.7,
                depthWrite: false
            });
            const shadowMesh = new THREE.Mesh(shadowGeo, shadowMat);
            shadowMesh.rotation.x = -Math.PI / 2;
            shadowMesh.position.y = -1.35;
            this.scene.add(shadowMesh);
        } catch (e) {}

        // Garment Group
        this.garmentGroup = new THREE.Group();
        this.scene.add(this.garmentGroup);

        // Garment Material - High Definition Fabric Specular
        this.garmentMaterial = new THREE.MeshStandardMaterial({
            color: new THREE.Color(this.options.defaultColor),
            roughness: 0.55,
            metalness: 0.10,
        });

        // Accent Material for Athletic Trims, Collar, Stripes
        this.accentMaterial = new THREE.MeshStandardMaterial({
            color: new THREE.Color(this.options.accentColor || '#06B6D4'),
            roughness: 0.40,
            metalness: 0.18,
        });

        // Ribbing Material
        this.ribbingMaterial = new THREE.MeshStandardMaterial({
            color: new THREE.Color(this.options.defaultColor),
            roughness: 0.85,
            metalness: 0.05,
        });

        // Decal Canvas & Textures (Front & Back)
        this.frontCanvas = document.createElement('canvas');
        this.frontCanvas.width = 1024;
        this.frontCanvas.height = 1024;
        this.frontCtx = this.frontCanvas.getContext('2d');
        this.frontTexture = new THREE.CanvasTexture(this.frontCanvas);
        this.frontTexture.generateMipmaps = true;
        this.frontTexture.minFilter = THREE.LinearMipmapLinearFilter;
        this.frontTexture.magFilter = THREE.LinearFilter;

        this.backCanvas = document.createElement('canvas');
        this.backCanvas.width = 1024;
        this.backCanvas.height = 1024;
        this.backCtx = this.backCanvas.getContext('2d');
        this.backTexture = new THREE.CanvasTexture(this.backCanvas);
        this.backTexture.generateMipmaps = true;
        this.backTexture.minFilter = THREE.LinearMipmapLinearFilter;
        this.backTexture.magFilter = THREE.LinearFilter;

        // Build 3D Garment Geometry
        this.buildModel(this.options.productType);

        // Interactive Orbit Controls
        this.setupControls();

        // Save initial state
        this.pushHistory();

        // Render Loop
        this.animate = this.animate.bind(this);
        this.animate();

        // Window resize & Container resize observer
        this.onWindowResize = this.onWindowResize.bind(this);
        window.addEventListener('resize', this.onWindowResize);

        if (window.ResizeObserver && this.container) {
            this.resizeObserver = new ResizeObserver(() => {
                this.onWindowResize();
            });
            this.resizeObserver.observe(this.container);
        }
    }

    onWindowResize() {
        if (!this.container || !this.renderer || !this.camera) return;
        const width = this.container.clientWidth > 50 ? this.container.clientWidth : (this.container.parentElement?.clientWidth || 800);
        const height = this.container.clientHeight > 50 ? this.container.clientHeight : 520;
        if (width > 0 && height > 0) {
            this.camera.aspect = width / height;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(width, height);
        }
    }

    buildModel(type) {
        // Clear existing mesh children
        while (this.garmentGroup.children.length > 0) {
            this.garmentGroup.remove(this.garmentGroup.children[0]);
        }

        const mat = this.garmentMaterial;
        const ribMat = this.ribbingMaterial || mat;
        const accentMat = this.accentMaterial || mat;

        // Shared decal material options to eliminate z-fighting and occlusion
        const decalMatOptions = {
            transparent: true,
            roughness: 0.50,
            metalness: 0.05,
            depthTest: true,
            depthWrite: false,
            polygonOffset: true,
            polygonOffsetFactor: -4,
            polygonOffsetUnits: -4,
            side: THREE.DoubleSide
        };

        if (type === 'hoodie') {
            // ==================== 1. AERODROP HOODIE ====================
            // Main Torso
            const torsoGeo = new THREE.CylinderGeometry(0.82, 0.74, 1.55, 32);
            torsoGeo.scale(1.15, 1.0, 0.70);
            const torso = new THREE.Mesh(torsoGeo, mat);
            torso.position.y = -0.12;
            this.garmentGroup.add(torso);

            // Natural Sloped Shoulders / Yoke
            const yokeGeo = new THREE.CylinderGeometry(0.68, 0.82, 0.32, 32);
            yokeGeo.scale(1.20, 1.0, 0.72);
            const yoke = new THREE.Mesh(yokeGeo, mat);
            yoke.position.y = 0.76;
            this.garmentGroup.add(yoke);

            // Waist Ribbing Hem
            const waistGeo = new THREE.CylinderGeometry(0.72, 0.72, 0.16, 32);
            waistGeo.scale(1.16, 1.0, 0.70);
            const waist = new THREE.Mesh(waistGeo, ribMat);
            waist.position.y = -0.94;
            this.garmentGroup.add(waist);

            // Sculpted 3D Hood
            const hoodGeo = new THREE.SphereGeometry(0.60, 32, 24, 0, Math.PI * 2, 0, Math.PI * 0.72);
            const hood = new THREE.Mesh(hoodGeo, mat);
            hood.position.set(0, 0.94, -0.16);
            hood.rotation.x = 0.22;
            this.garmentGroup.add(hood);

            // Folded Neck Collar Band
            const neckCollarGeo = new THREE.TorusGeometry(0.38, 0.10, 16, 32);
            neckCollarGeo.rotateX(Math.PI / 2.2);
            const neckCollar = new THREE.Mesh(neckCollarGeo, ribMat);
            neckCollar.position.set(0, 0.86, -0.04);
            this.garmentGroup.add(neckCollar);

            // Drawstrings with Chrome Aglets
            const drawstringMat = new THREE.MeshStandardMaterial({ color: 0xF8FAFC, roughness: 0.8 });
            const agletMat = new THREE.MeshStandardMaterial({ color: 0xCBD5E1, metalness: 0.85, roughness: 0.2 });

            const stringGeo = new THREE.CylinderGeometry(0.012, 0.012, 0.55, 12);
            const agletGeo = new THREE.CylinderGeometry(0.018, 0.018, 0.08, 12);

            const leftString = new THREE.Mesh(stringGeo, drawstringMat);
            leftString.position.set(-0.12, 0.52, 0.56);
            leftString.rotation.z = -0.05;
            this.garmentGroup.add(leftString);

            const leftAglet = new THREE.Mesh(agletGeo, agletMat);
            leftAglet.position.set(-0.13, 0.22, 0.56);
            this.garmentGroup.add(leftAglet);

            const rightString = new THREE.Mesh(stringGeo, drawstringMat);
            rightString.position.set(0.12, 0.52, 0.56);
            rightString.rotation.z = 0.05;
            this.garmentGroup.add(rightString);

            const rightAglet = new THREE.Mesh(agletGeo, agletMat);
            rightAglet.position.set(0.13, 0.22, 0.56);
            this.garmentGroup.add(rightAglet);

            // Natural Relaxed Sleeves & Cuffs
            const sleeveGeo = new THREE.CylinderGeometry(0.26, 0.21, 1.35, 24);
            const cuffGeo = new THREE.CylinderGeometry(0.21, 0.21, 0.14, 24);

            const leftSleeve = new THREE.Mesh(sleeveGeo, mat);
            leftSleeve.position.set(-0.96, 0.20, 0);
            leftSleeve.rotation.z = 0.42;
            this.garmentGroup.add(leftSleeve);

            const leftCuff = new THREE.Mesh(cuffGeo, ribMat);
            leftCuff.position.set(-1.26, -0.42, 0);
            leftCuff.rotation.z = 0.42;
            this.garmentGroup.add(leftCuff);

            const rightSleeve = new THREE.Mesh(sleeveGeo, mat);
            rightSleeve.position.set(0.96, 0.20, 0);
            rightSleeve.rotation.z = -0.42;
            this.garmentGroup.add(rightSleeve);

            const rightCuff = new THREE.Mesh(cuffGeo, ribMat);
            rightCuff.position.set(1.26, -0.42, 0);
            rightCuff.rotation.z = -0.42;
            this.garmentGroup.add(rightCuff);

            // Kangaroo Pocket on Belly
            const pocketGeo = new THREE.BoxGeometry(0.74, 0.38, 0.12);
            const pocket = new THREE.Mesh(pocketGeo, mat);
            pocket.position.set(0, -0.44, 0.48);
            this.garmentGroup.add(pocket);

            // Front Chest Decal Mesh (10" x 10" print area)
            const frontDecalGeo = new THREE.PlaneGeometry(0.92, 0.92);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, 0.16, 0.54);
            this.garmentGroup.add(this.frontDecalMesh);

            // Back Decal Mesh (12" x 16" back area)
            const backDecalGeo = new THREE.PlaneGeometry(0.95, 1.25);
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, new THREE.MeshStandardMaterial({
                map: this.backTexture,
                ...decalMatOptions
            }));
            this.backDecalMesh.position.set(0, 0.12, -0.54);
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'jersey') {
            // ==================== 2. APEX ESPORTS ATHLETIC JERSEY ====================
            // Athletic Torso
            const torsoGeo = new THREE.CylinderGeometry(0.78, 0.70, 1.62, 32);
            torsoGeo.scale(1.14, 1.0, 0.66);
            const torso = new THREE.Mesh(torsoGeo, mat);
            torso.position.y = -0.14;
            this.garmentGroup.add(torso);

            // Athletic Shoulder Yoke
            const yokeGeo = new THREE.CylinderGeometry(0.66, 0.78, 0.32, 32);
            yokeGeo.scale(1.20, 1.0, 0.68);
            const yoke = new THREE.Mesh(yokeGeo, mat);
            yoke.position.y = 0.74;
            this.garmentGroup.add(yoke);

            // Athletic Hem
            const hemGeo = new THREE.CylinderGeometry(0.70, 0.70, 0.08, 32);
            hemGeo.scale(1.15, 1.0, 0.66);
            const hem = new THREE.Mesh(hemGeo, accentMat);
            hem.position.y = -0.98;
            this.garmentGroup.add(hem);

            // Athletic V-Neck Collar with Contrast Accent Trim
            const vLeftGeo = new THREE.BoxGeometry(0.05, 0.36, 0.04);
            const vLeft = new THREE.Mesh(vLeftGeo, accentMat);
            vLeft.position.set(-0.11, 0.76, 0.44);
            vLeft.rotation.z = -0.42;
            vLeft.rotation.x = 0.28;
            this.garmentGroup.add(vLeft);

            const vRight = new THREE.Mesh(vLeftGeo, accentMat);
            vRight.position.set(0.11, 0.76, 0.44);
            vRight.rotation.z = 0.42;
            vRight.rotation.x = 0.28;
            this.garmentGroup.add(vRight);

            // Rear Collar Arch
            const rearCollarGeo = new THREE.TorusGeometry(0.30, 0.04, 16, 32, Math.PI);
            rearCollarGeo.rotateX(Math.PI / 2.2);
            const rearCollar = new THREE.Mesh(rearCollarGeo, accentMat);
            rearCollar.position.set(0, 0.82, -0.12);
            rearCollar.rotation.y = Math.PI;
            this.garmentGroup.add(rearCollar);

            // V-Neck Triangle Throat Guard Accent
            const throatGeo = new THREE.BufferGeometry();
            const vertices = new Float32Array([
                -0.08, 0.78, 0.43,
                 0.08, 0.78, 0.43,
                 0.00, 0.64, 0.45
            ]);
            throatGeo.setAttribute('position', new THREE.BufferAttribute(vertices, 3));
            throatGeo.computeVertexNormals();
            const throat = new THREE.Mesh(throatGeo, accentMat);
            this.garmentGroup.add(throat);

            // Raglan Athletic Sleeves
            const sleeveGeo = new THREE.CylinderGeometry(0.24, 0.21, 0.70, 24);
            const sleeveCuffGeo = new THREE.CylinderGeometry(0.215, 0.215, 0.08, 24);

            const leftSleeve = new THREE.Mesh(sleeveGeo, mat);
            leftSleeve.position.set(-0.86, 0.48, 0);
            leftSleeve.rotation.z = 0.62;
            this.garmentGroup.add(leftSleeve);

            const leftCuff = new THREE.Mesh(sleeveCuffGeo, accentMat);
            leftCuff.position.set(-1.14, 0.22, 0);
            leftCuff.rotation.z = 0.62;
            this.garmentGroup.add(leftCuff);

            const rightSleeve = new THREE.Mesh(sleeveGeo, mat);
            rightSleeve.position.set(0.86, 0.48, 0);
            rightSleeve.rotation.z = -0.62;
            this.garmentGroup.add(rightSleeve);

            const rightCuff = new THREE.Mesh(sleeveCuffGeo, accentMat);
            rightCuff.position.set(1.14, 0.22, 0);
            rightCuff.rotation.z = -0.62;
            this.garmentGroup.add(rightCuff);

            // Side Flank Ventilation Stripes
            const flankGeo = new THREE.BoxGeometry(0.04, 1.45, 0.26);
            const leftFlank = new THREE.Mesh(flankGeo, accentMat);
            leftFlank.position.set(-0.86, -0.16, 0);
            this.garmentGroup.add(leftFlank);

            const rightFlank = new THREE.Mesh(flankGeo, accentMat);
            rightFlank.position.set(0.86, -0.16, 0);
            this.garmentGroup.add(rightFlank);

            // Front Torso Decal (11" x 15")
            const frontDecalGeo = new THREE.PlaneGeometry(0.92, 1.25);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, 0.06, 0.50);
            this.garmentGroup.add(this.frontDecalMesh);

            // Back Torso Decal (Name & Number: 12" x 16")
            const backDecalGeo = new THREE.PlaneGeometry(0.95, 1.30);
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, new THREE.MeshStandardMaterial({
                map: this.backTexture,
                ...decalMatOptions
            }));
            this.backDecalMesh.position.set(0, 0.08, -0.50);
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'tshirt') {
            // ==================== 3. QUANTUM COTTON TEE ====================
            // Torso
            const torsoGeo = new THREE.CylinderGeometry(0.76, 0.70, 1.60, 32);
            torsoGeo.scale(1.14, 1.0, 0.66);
            const torso = new THREE.Mesh(torsoGeo, mat);
            torso.position.y = -0.14;
            this.garmentGroup.add(torso);

            // Shoulders
            const yokeGeo = new THREE.CylinderGeometry(0.66, 0.76, 0.32, 32);
            yokeGeo.scale(1.20, 1.0, 0.68);
            const yoke = new THREE.Mesh(yokeGeo, mat);
            yoke.position.y = 0.73;
            this.garmentGroup.add(yoke);

            // Ribbed Crewneck Collar
            const collarGeo = new THREE.TorusGeometry(0.32, 0.045, 16, 32);
            collarGeo.rotateX(Math.PI / 2.1);
            const collar = new THREE.Mesh(collarGeo, ribMat);
            collar.position.set(0, 0.76, 0.02);
            this.garmentGroup.add(collar);

            // Drop-shoulder Sleeves
            const sleeveGeo = new THREE.CylinderGeometry(0.25, 0.22, 0.68, 24);
            const leftSleeve = new THREE.Mesh(sleeveGeo, mat);
            leftSleeve.position.set(-0.86, 0.46, 0);
            leftSleeve.rotation.z = 0.62;
            this.garmentGroup.add(leftSleeve);

            const rightSleeve = new THREE.Mesh(sleeveGeo, mat);
            rightSleeve.position.set(0.86, 0.46, 0);
            rightSleeve.rotation.z = -0.62;
            this.garmentGroup.add(rightSleeve);

            // Front Chest Decal (12" x 16")
            const frontDecalGeo = new THREE.PlaneGeometry(0.92, 1.25);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, 0.06, 0.49);
            this.garmentGroup.add(this.frontDecalMesh);

            // Back Decal
            const backDecalGeo = new THREE.PlaneGeometry(0.92, 1.25);
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, new THREE.MeshStandardMaterial({
                map: this.backTexture,
                ...decalMatOptions
            }));
            this.backDecalMesh.position.set(0, 0.06, -0.49);
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'bag' || type === 'tote') {
            // ==================== 4. CAMPUS CANVAS TOTE BAG ====================
            // Main Canvas Tote Body
            const bagGeo = new THREE.BoxGeometry(1.24, 1.45, 0.30);
            const bag = new THREE.Mesh(bagGeo, mat);
            bag.position.y = -0.22;
            this.garmentGroup.add(bag);

            // Reinforced Top Opening Hem (folded canvas lip)
            const topHemGeo = new THREE.BoxGeometry(1.28, 0.12, 0.34);
            const topHem = new THREE.Mesh(topHemGeo, mat);
            topHem.position.y = 0.50;
            this.garmentGroup.add(topHem);

            // Inner dark recess opening
            const recessGeo = new THREE.PlaneGeometry(1.15, 0.22);
            const recessMat = new THREE.MeshBasicMaterial({ color: 0x05070B });
            const recess = new THREE.Mesh(recessGeo, recessMat);
            recess.rotation.x = -Math.PI / 2;
            recess.position.y = 0.55;
            this.garmentGroup.add(recess);

            // Webbing Shoulder Straps (Natural arched loop handles)
            const strapGeo = new THREE.TorusGeometry(0.40, 0.038, 16, 32, Math.PI);
            strapGeo.rotateZ(Math.PI);

            const frontStrap = new THREE.Mesh(strapGeo, mat);
            frontStrap.position.set(0, 0.70, 0.165);
            this.garmentGroup.add(frontStrap);

            const backStrap = new THREE.Mesh(strapGeo, mat);
            backStrap.position.set(0, 0.70, -0.165);
            this.garmentGroup.add(backStrap);

            // Reinforced Strap Anchors
            const anchorGeo = new THREE.BoxGeometry(0.08, 0.32, 0.025);
            const anchorFL = new THREE.Mesh(anchorGeo, mat);
            anchorFL.position.set(-0.40, 0.44, 0.165);
            this.garmentGroup.add(anchorFL);

            const anchorFR = new THREE.Mesh(anchorGeo, mat);
            anchorFR.position.set(0.40, 0.44, 0.165);
            this.garmentGroup.add(anchorFR);

            const anchorBL = new THREE.Mesh(anchorGeo, mat);
            anchorBL.position.set(-0.40, 0.44, -0.165);
            this.garmentGroup.add(anchorBL);

            const anchorBR = new THREE.Mesh(anchorGeo, mat);
            anchorBR.position.set(0.40, 0.44, -0.165);
            this.garmentGroup.add(anchorBR);

            // Front Canvas Print Decal (10" x 12" print area)
            const frontDecalGeo = new THREE.PlaneGeometry(0.96, 1.15);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, -0.16, 0.168);
            this.garmentGroup.add(this.frontDecalMesh);

            // Back Canvas Print Decal (10" x 12" print area)
            const backDecalGeo = new THREE.PlaneGeometry(0.96, 1.15);
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, new THREE.MeshStandardMaterial({
                map: this.backTexture,
                ...decalMatOptions
            }));
            this.backDecalMesh.position.set(0, -0.16, -0.168);
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'cap') {
            // ==================== 5. HERITAGE SNAPBACK CAP ====================
            // 6-Panel Structured Crown
            const crownGeo = new THREE.SphereGeometry(0.70, 32, 24, 0, Math.PI * 2, 0, Math.PI * 0.52);
            const crown = new THREE.Mesh(crownGeo, mat);
            crown.position.set(0, 0.05, 0);
            this.garmentGroup.add(crown);

            // Top Squatchee Button
            const buttonGeo = new THREE.SphereGeometry(0.065, 16, 16);
            const topButton = new THREE.Mesh(buttonGeo, accentMat);
            topButton.position.set(0, 0.74, 0);
            this.garmentGroup.add(topButton);

            // Curved Visor / Brim
            const visorGeo = new THREE.CylinderGeometry(0.82, 0.82, 0.045, 32, 1, false, 0, Math.PI * 0.65);
            visorGeo.rotateX(0.18);
            const visor = new THREE.Mesh(visorGeo, mat);
            visor.position.set(0, 0.04, 0.46);
            this.garmentGroup.add(visor);

            // Sweatband Lower Rim
            const rimGeo = new THREE.TorusGeometry(0.68, 0.035, 16, 32);
            rimGeo.rotateX(Math.PI / 2);
            const rim = new THREE.Mesh(rimGeo, accentMat);
            rim.position.set(0, 0.04, 0);
            this.garmentGroup.add(rim);

            // Rear Arch Cutout Plastic Snapback Closure
            const snapStrapGeo = new THREE.BoxGeometry(0.42, 0.06, 0.03);
            const snapMat = new THREE.MeshStandardMaterial({ color: 0x1E293B, roughness: 0.3 });
            const snapStrap = new THREE.Mesh(snapStrapGeo, snapMat);
            snapStrap.position.set(0, 0.06, -0.68);
            this.garmentGroup.add(snapStrap);

            // Front Forehead Crown Decal (Tilted flush with forehead curve)
            const frontDecalGeo = new THREE.PlaneGeometry(0.62, 0.42);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, 0.32, 0.58);
            this.frontDecalMesh.rotation.x = -0.24;
            this.garmentGroup.add(this.frontDecalMesh);

            // Rear Arch Embroidery Decal
            const backDecalGeo = new THREE.PlaneGeometry(0.48, 0.28);
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, new THREE.MeshStandardMaterial({
                map: this.backTexture,
                ...decalMatOptions
            }));
            this.backDecalMesh.position.set(0, 0.22, -0.60);
            this.backDecalMesh.rotation.x = 0.22;
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);
        }

        this.renderCanvases();
    }

    setupControls() {
        let isDragging = false;
        let prevX = 0;
        let prevY = 0;

        this.targetRotY = 0;
        this.targetRotX = 0;

        this.container.addEventListener('mousedown', (e) => {
            isDragging = true;
            prevX = e.clientX;
            prevY = e.clientY;
        });

        window.addEventListener('mouseup', () => { isDragging = false; });

        window.addEventListener('mousemove', (e) => {
            if (!isDragging) return;
            const deltaX = e.clientX - prevX;
            const deltaY = e.clientY - prevY;
            this.targetRotY += deltaX * 0.009;
            this.targetRotX += deltaY * 0.006;
            this.targetRotX = Math.max(-0.6, Math.min(0.6, this.targetRotX));
            prevX = e.clientX;
            prevY = e.clientY;
        });

        // Touch handling
        this.container.addEventListener('touchstart', (e) => {
            if (e.touches.length === 1) {
                isDragging = true;
                prevX = e.touches[0].clientX;
                prevY = e.touches[0].clientY;
            }
        }, { passive: true });

        window.addEventListener('touchmove', (e) => {
            if (isDragging && e.touches.length === 1) {
                const deltaX = e.touches[0].clientX - prevX;
                const deltaY = e.touches[0].clientY - prevY;
                this.targetRotY += deltaX * 0.009;
                this.targetRotX += deltaY * 0.006;
                this.targetRotX = Math.max(-0.6, Math.min(0.6, this.targetRotX));
                prevX = e.touches[0].clientX;
                prevY = e.touches[0].clientY;
            }
        }, { passive: true });

        window.addEventListener('touchend', () => { isDragging = false; });

        // Scroll zoom
        this.container.addEventListener('wheel', (e) => {
            e.preventDefault();
            this.camera.position.z += e.deltaY * 0.002;
            this.camera.position.z = Math.max(2.5, Math.min(6.5, this.camera.position.z));
        }, { passive: false });
    }

    setProductColor(hex) {
        if (!hex) return;
        if (this.garmentMaterial.map) {
            this.garmentMaterial.map = null;
            this.garmentMaterial.needsUpdate = true;
        }
        this.garmentMaterial.color.set(hex);
        if (this.ribbingMaterial) {
            this.ribbingMaterial.color.set(hex);
        }
        this.pushHistory();
    }

    setProductGradient(c1, c2, angle = 'vertical') {
        if (!c1 || !c2) return;
        const canvas = document.createElement('canvas');
        canvas.width = 512;
        canvas.height = 512;
        const ctx = canvas.getContext('2d');
        let grad;
        if (angle === 'horizontal') {
            grad = ctx.createLinearGradient(0, 0, 512, 0);
        } else if (angle === 'diagonal') {
            grad = ctx.createLinearGradient(0, 0, 512, 512);
        } else if (angle === 'radial') {
            grad = ctx.createRadialGradient(256, 220, 30, 256, 256, 340);
        } else {
            grad = ctx.createLinearGradient(0, 0, 0, 512);
        }
        grad.addColorStop(0, c1);
        grad.addColorStop(1, c2);
        ctx.fillStyle = grad;
        ctx.fillRect(0, 0, 512, 512);

        const tex = new THREE.CanvasTexture(canvas);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.needsUpdate = true;

        this.garmentMaterial.color.set('#FFFFFF');
        this.garmentMaterial.map = tex;
        this.garmentMaterial.needsUpdate = true;
        if (this.ribbingMaterial) {
            this.ribbingMaterial.color.set(c2);
        }
    }

    setAccentColor(hex) {
        if (!hex) return;
        if (this.accentMaterial) {
            this.accentMaterial.color.set(hex);
        }
    }

    setProductType(type) {
        this.options.productType = type;
        this.buildModel(type);
        if (type === 'cap') {
            this.targetCameraZ = 2.8;
            this.targetCameraY = 0.15;
        } else if (type === 'bag' || type === 'tote') {
            this.targetCameraZ = 3.8;
            this.targetCameraY = -0.15;
        } else {
            this.targetCameraZ = 4.2;
            this.targetCameraY = 0.0;
        }
        if (this.camera) {
            this.camera.position.z = this.targetCameraZ;
            this.camera.position.y = this.targetCameraY;
        }
    }

    spinTo(side = 'front') {
        if (side === 'front') {
            this.targetRotY = 0;
            this.targetRotX = 0;
            this.currentSide = 'front';
        } else {
            this.targetRotY = Math.PI;
            this.targetRotX = 0;
            this.currentSide = 'back';
        }
    }

    resetAngle() {
        this.targetRotY = 0;
        this.targetRotX = 0;
    }

    setMaterialFinish(finish) {
        if (finish === 'fleece') {
            this.garmentMaterial.roughness = 0.85;
            this.garmentMaterial.metalness = 0.05;
        } else if (finish === 'dryfit') {
            this.garmentMaterial.roughness = 0.45;
            this.garmentMaterial.metalness = 0.22;
        } else {
            this.garmentMaterial.roughness = 0.65;
            this.garmentMaterial.metalness = 0.08;
        }
    }

    setView(view) {
        this.currentView = view;
        if (view === 'front') {
            this.targetRotY = 0;
            this.targetRotX = 0;
            this.currentSide = 'front';
        } else if (view === 'back') {
            this.targetRotY = Math.PI;
            this.targetRotX = 0;
            this.currentSide = 'back';
        } else if (view === 'left') {
            this.targetRotY = Math.PI / 2;
            this.targetRotX = 0;
        } else if (view === 'right') {
            this.targetRotY = -Math.PI / 2;
            this.targetRotX = 0;
        }
    }

    setArtwork(imageSrc, side = 'front') {
        if (!imageSrc) {
            this.layers[side].image = null;
            this.renderCanvases();
            this.pushHistory();
            return;
        }

        // When imported from 2D editor, ensure full crisp scale is applied
        this.layers[side].scale = 1.0;
        this.layers[side].y = 0;
        this.layers[side].x = 0;

        const img = new Image();
        if (!imageSrc.startsWith('data:') && !imageSrc.startsWith('blob:')) {
            img.crossOrigin = 'anonymous';
        }

        img.onload = () => {
            this.layers[side].image = img;
            this.renderCanvases();
            this.pushHistory();
        };

        img.onerror = (err) => {
            console.error('Failed to load artwork image into customizer:', err);
        };

        img.src = imageSrc;
    }

    clearArtwork(side = 'front') {
        this.layers[side].image = null;
        this.renderCanvases();
        this.pushHistory();
    }

    setText(text, side = 'front') {
        this.layers[side].text = text || '';
        this.renderCanvases();
        this.pushHistory();
    }

    clearText(side = 'front') {
        this.layers[side].text = '';
        this.renderCanvases();
        this.pushHistory();
    }

    setTextColor(color, side = 'front') {
        this.layers[side].textColor = color;
        this.renderCanvases();
    }

    setFontFamily(font, side = 'front') {
        this.layers[side].fontFamily = font;
        this.renderCanvases();
    }

    setFontSize(size, side = 'front') {
        this.layers[side].fontSize = parseInt(size, 10) || 72;
        this.renderCanvases();
    }

    setTextPosition(position, side = 'front') {
        this.layers[side].textPosition = position;
        this.renderCanvases();
    }

    setArtworkScale(scale, side = 'front') {
        this.layers[side].scale = parseFloat(scale);
        this.renderCanvases();
    }

    setArtworkY(yOffset, side = 'front') {
        this.layers[side].y = parseFloat(yOffset);
        this.renderCanvases();
    }

    setArtworkX(xOffset, side = 'front') {
        this.layers[side].x = parseFloat(xOffset);
        this.renderCanvases();
    }

    renderCanvases() {
        this.renderSideCanvas('front', this.frontCtx, this.frontTexture);
        this.renderSideCanvas('back', this.backCtx, this.backTexture);
    }

    renderSideCanvas(side, ctx, texture) {
        ctx.clearRect(0, 0, 1024, 1024);
        const layer = this.layers[side];

        const centerY = 512 - (layer.y * 350);
        const centerX = 512 + (layer.x * 350);

        // 1. Draw Image Artwork
        if (layer.image && layer.image.complete && layer.image.naturalWidth !== 0) {
            const scale = (layer.scale !== undefined && layer.scale !== null) ? layer.scale : 1.0;
            const maxDimension = 960 * scale;
            const aspect = layer.image.naturalWidth / layer.image.naturalHeight;
            let drawW = maxDimension;
            let drawH = maxDimension;
            if (aspect > 1) {
                drawH = maxDimension / aspect;
            } else {
                drawW = maxDimension * aspect;
            }

            ctx.save();
            ctx.translate(centerX, centerY);
            if (layer.rotation) {
                ctx.rotate((layer.rotation * Math.PI) / 180);
            }
            ctx.drawImage(layer.image, -drawW / 2, -drawH / 2, drawW, drawH);
            ctx.restore();
        }

        // 2. Draw Text Typography
        if (layer.text && layer.text.trim().length > 0) {
            ctx.save();
            const fontSize = layer.fontSize || 72;
            ctx.font = `900 ${fontSize}px ${layer.fontFamily || "'Space Grotesk', sans-serif"}`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            let textY = centerY;
            if (layer.image) {
                const offset = (320 * layer.scale) + (fontSize * 0.65);
                if (layer.textPosition === 'above') {
                    textY = centerY - offset;
                } else if (layer.textPosition === 'center') {
                    textY = centerY;
                } else {
                    // default 'below'
                    textY = centerY + offset;
                }
            }

            // Ensure text does not get clipped off canvas edges
            textY = Math.max(70, Math.min(950, textY));

            // High-contrast stroke outline so text is 100% visible on ANY garment color
            ctx.lineJoin = 'round';
            ctx.lineWidth = Math.max(5, fontSize * 0.12);
            ctx.strokeStyle = 'rgba(0, 0, 0, 0.88)';
            ctx.strokeText(layer.text.toUpperCase(), centerX, textY);

            // Inner crisp text fill
            ctx.fillStyle = layer.textColor || '#FFFFFF';
            ctx.shadowColor = 'rgba(0, 0, 0, 0.6)';
            ctx.shadowBlur = 12;
            ctx.shadowOffsetY = 4;
            ctx.fillText(layer.text.toUpperCase(), centerX, textY);
            ctx.restore();
        }

        texture.needsUpdate = true;
    }

    applyTheme(themeKey, side = 'front') {
        const theme = READY_THEMES[themeKey];
        if (!theme) return;

        // Set garment color
        if (theme.color) {
            this.setProductColor(theme.color);
        }

        // Apply layer configuration
        const layer = this.layers[side];
        layer.text = theme.defaultText;
        layer.textColor = theme.textColor;
        layer.fontFamily = theme.fontFamily;
        layer.fontSize = theme.fontSize;
        layer.textPosition = theme.textPosition;
        layer.scale = theme.scale;
        layer.y = theme.y;

        // Load theme SVG graphic
        this.setArtwork(theme.graphicSvg, side);
    }

    pushHistory() {
        const state = JSON.stringify({
            color: this.garmentMaterial.color.getHexString(),
            layers: {
                front: { ...this.layers.front, imageSrc: this.layers.front.image?.src },
                back: { ...this.layers.back, imageSrc: this.layers.back.image?.src }
            }
        });

        // Trim any future redo states
        this.history = this.history.slice(0, this.historyIndex + 1);
        this.history.push(state);
        this.historyIndex++;
    }

    undo() {
        if (this.historyIndex > 0) {
            this.historyIndex--;
            this.applyState(JSON.parse(this.history[this.historyIndex]));
        }
    }

    redo() {
        if (this.historyIndex < this.history.length - 1) {
            this.historyIndex++;
            this.applyState(JSON.parse(this.history[this.historyIndex]));
        }
    }

    applyState(state) {
        if (state.color) {
            this.garmentMaterial.color.set('#' + state.color);
        }
        if (state.layers?.front) {
            Object.assign(this.layers.front, state.layers.front);
            if (state.layers.front.imageSrc) {
                const img = new Image();
                img.onload = () => { this.layers.front.image = img; this.renderCanvases(); };
                img.src = state.layers.front.imageSrc;
            } else {
                this.layers.front.image = null;
            }
        }
        if (state.layers?.back) {
            Object.assign(this.layers.back, state.layers.back);
            if (state.layers.back.imageSrc) {
                const img = new Image();
                img.onload = () => { this.layers.back.image = img; this.renderCanvases(); };
                img.src = state.layers.back.imageSrc;
            } else {
                this.layers.back.image = null;
            }
        }
        this.renderCanvases();
    }

    getExportData() {
        return {
            productType: this.options.productType,
            garmentColor: '#' + this.garmentMaterial.color.getHexString(),
            layers: {
                front: {
                    text: this.layers.front.text,
                    textColor: this.layers.front.textColor,
                    fontFamily: this.layers.front.fontFamily,
                    fontSize: this.layers.front.fontSize,
                    textPosition: this.layers.front.textPosition,
                    scale: this.layers.front.scale,
                    y: this.layers.front.y,
                    image_url: this.layers.front.image?.src || null,
                },
                back: {
                    text: this.layers.back.text,
                    textColor: this.layers.back.textColor,
                    fontFamily: this.layers.back.fontFamily,
                    fontSize: this.layers.back.fontSize,
                    textPosition: this.layers.back.textPosition,
                    scale: this.layers.back.scale,
                    y: this.layers.back.y,
                    image_url: this.layers.back.image?.src || null,
                }
            },
            snapshot: this.getSnapshotDataUrl()
        };
    }

    getSnapshotDataUrl() {
        this.renderer.render(this.scene, this.camera);
        return this.renderer.domElement.toDataURL('image/png');
    }

    animate() {
        if (this.disposed) return;
        this.animationFrameId = requestAnimationFrame(this.animate);

        // Smooth rotation damping
        if (this.garmentGroup) {
            this.garmentGroup.rotation.y += (this.targetRotY - this.garmentGroup.rotation.y) * 0.08;
            this.garmentGroup.rotation.x += (this.targetRotX - this.garmentGroup.rotation.x) * 0.08;
        }

        if (this.renderer && this.scene && this.camera) {
            this.renderer.render(this.scene, this.camera);
        }
    }

    destroy() {
        this.disposed = true;
        if (this.animationFrameId) {
            cancelAnimationFrame(this.animationFrameId);
        }
        if (this.resizeObserver) {
            this.resizeObserver.disconnect();
        }
        window.removeEventListener('resize', this.onWindowResize);
    }
}
