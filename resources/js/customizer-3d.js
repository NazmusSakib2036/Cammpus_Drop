import * as THREE from 'three';
import { OrbitControls } from 'three/examples/jsm/controls/OrbitControls.js';

// Curated Campus & NUB (Northern University Bangladesh) Ready Theme Designs with High-Res Vector SVG Graphics
export const READY_THEMES = {
    nub_cseday: {
        id: 'nub_cseday',
        name: 'NUB CSE Day 2026',
        subtitle: 'Batch 64 Sec 9B // Official Varsity Badge',
        color: '#0F172A',
        secondaryColor: '#1D4ED8',
        accentColor: '#38BDF8',
        pattern: 'circuit',
        textColor: '#38BDF8',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 72,
        textPosition: 'below',
        defaultText: 'NORTHERN UNIVERSITY BANGLADESH // CSE DAY',
        scale: 0.72,
        y: 0.04,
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
                    <path id="nubTopArch" d="M 170 380 A 240 240 0 0 1 630 380" fill="none" />
                </defs>
                <circle cx="400" cy="400" r="355" fill="#070D1E" stroke="url(#nubBlueGrad)" stroke-width="12"/>
                <circle cx="400" cy="400" r="332" fill="none" stroke="#38BDF8" stroke-width="3" stroke-dasharray="14 7"/>
                <text font-family="'Space Grotesk', Arial, sans-serif" font-size="28" font-weight="900" fill="#E0F2FE" letter-spacing="8">
                    <textPath href="#nubTopArch" startOffset="50%" text-anchor="middle">★ NORTHERN UNIVERSITY BANGLADESH ★</textPath>
                </text>
                <circle cx="400" cy="225" r="54" fill="#0C1938" stroke="url(#nubNeonCyan)" stroke-width="4"/>
                <path d="M400,185 C392,198 408,206 400,222 C395,206 385,204 400,185 Z" fill="#38BDF8"/>
                <path d="M375,235 C388,230 400,234 400,234 C400,234 412,230 425,235 L420,248 C410,244 400,246 400,246 C400,246 390,244 380,248 Z" fill="#67E8F9"/>
                <text x="400" y="375" font-family="'Space Grotesk', Impact, sans-serif" font-size="130" font-weight="900" fill="url(#nubNeonCyan)" text-anchor="middle" letter-spacing="14">CSE</text>
                <text x="400" y="410" font-family="'Space Grotesk', sans-serif" font-size="17" font-weight="900" fill="#F0F9FF" text-anchor="middle" letter-spacing="5">COMPUTER SCIENCE AND ENGINEERING</text>
                <polygon points="290,510 510,510 490,542 310,542" fill="#0C1D42" stroke="#38BDF8" stroke-width="3"/>
                <text x="400" y="534" font-family="'Space Grotesk', sans-serif" font-size="20" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="6">BATCH - 64</text>
                <polygon points="230,552 570,552 540,608 260,608" fill="url(#nubBlueGrad)" stroke="#E0F2FE" stroke-width="4"/>
                <text x="400" y="592" font-family="'Space Grotesk', sans-serif" font-size="34" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">SECTION 9B</text>
                <path d="M250,620 L550,620 L520,665 L280,665 Z" fill="#070D1E" stroke="#38BDF8" stroke-width="3"/>
                <text x="400" y="652" font-family="'Space Grotesk', sans-serif" font-size="22" font-weight="900" fill="#38BDF8" text-anchor="middle" letter-spacing="6">★ NUB CSE DAY ★</text>
            </svg>
        `)}`
    },
    nub_robotics: {
        id: 'nub_robotics',
        name: 'NUB Robotics Society',
        subtitle: 'Automation // Mechatronics',
        color: '#0B132B',
        secondaryColor: '#1E3A8A',
        accentColor: '#22D3EE',
        pattern: 'circuit',
        textColor: '#22D3EE',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 68,
        textPosition: 'below',
        defaultText: 'NUB ROBOTICS SOCIETY',
        scale: 0.72,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 3v2m6-2v2M9 19v2m6-2v2M5 9H3m2 6H3m18-6h-2m2 6h-2M7 19h10a2 2 0 002-2V7a2 2 0 00-2-2H7a2 2 0 00-2 2v10a2 2 0 002 2zM9 9h6v6H9V9z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubRoboGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#22D3EE"/>
                        <stop offset="100%" stop-color="#2563EB"/>
                    </linearGradient>
                </defs>
                <polygon points="400,70 690,235 690,565 400,730 110,565 110,235" fill="#070E24" stroke="url(#nubRoboGrad)" stroke-width="14"/>
                <polygon points="400,115 650,258 650,542 400,685 150,542 150,258" fill="none" stroke="#38BDF8" stroke-width="3" stroke-dasharray="16 8"/>
                <rect x="260" y="255" width="280" height="200" rx="44" fill="#0F172A" stroke="url(#nubRoboGrad)" stroke-width="10"/>
                <line x1="400" y1="185" x2="400" y2="255" stroke="#22D3EE" stroke-width="10" stroke-linecap="round"/>
                <circle cx="400" cy="175" r="22" fill="#22D3EE"/>
                <rect x="295" y="310" width="210" height="70" rx="22" fill="#020617" stroke="#38BDF8" stroke-width="4"/>
                <circle cx="350" cy="345" r="18" fill="#22D3EE"/>
                <circle cx="450" cy="345" r="18" fill="#22D3EE"/>
                <path d="M335,415 L465,415" stroke="#38BDF8" stroke-width="8" stroke-linecap="round" stroke-dasharray="16 12"/>
                <text x="400" y="545" font-family="'Space Grotesk', sans-serif" font-size="68" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">ROBOTICS</text>
                <text x="400" y="600" font-family="'Courier New', monospace" font-size="24" font-weight="bold" fill="#22D3EE" text-anchor="middle" letter-spacing="6">NUB // AUTOMATION LAB</text>
            </svg>
        `)}`
    },
    nub_varsity: {
        id: 'nub_varsity',
        name: 'Northern Varsity 2002',
        subtitle: 'Founders Heritage // Collegiate',
        color: '#4C0519',
        secondaryColor: '#881337',
        accentColor: '#FBBF24',
        pattern: 'minimal_crest',
        textColor: '#FDE047',
        fontFamily: "'Times New Roman', serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'NORTHERN UNIVERSITY // EST. 2002',
        scale: 0.72,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 14l9-5-9-5-9 5 9 5z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubVarsityGold" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FDE047"/>
                        <stop offset="100%" stop-color="#D97706"/>
                    </linearGradient>
                </defs>
                <path d="M160,130 L640,130 L620,460 C600,600 400,720 400,720 C400,720 200,600 180,460 Z" fill="#3B0718" stroke="url(#nubVarsityGold)" stroke-width="14"/>
                <path d="M195,165 L605,165 L588,450 C570,565 400,670 400,670 C400,670 230,565 212,450 Z" fill="none" stroke="#FDE68A" stroke-width="3" stroke-dasharray="10 6"/>
                <text x="400" y="265" font-family="'Times New Roman', serif" font-size="34" font-weight="bold" fill="#FDE047" text-anchor="middle" letter-spacing="8">NORTHERN</text>
                <text x="400" y="405" font-family="'Times New Roman', serif" font-size="145" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="10">NUB</text>
                <rect x="255" y="455" width="290" height="58" rx="10" fill="url(#nubVarsityGold)"/>
                <text x="400" y="496" font-family="'Space Grotesk', sans-serif" font-size="32" font-weight="900" fill="#3B0718" text-anchor="middle" letter-spacing="8">EST. 2002</text>
                <text x="400" y="575" font-family="'Times New Roman', serif" font-size="22" font-weight="bold" fill="#FDE68A" text-anchor="middle" letter-spacing="6">KNOWLEDGE • EXCELLENCE</text>
            </svg>
        `)}`
    },
    nub_wildcats: {
        id: 'nub_wildcats',
        name: 'NUB Wildcats Athletics',
        subtitle: 'Varsity Sports // Track & Field',
        color: '#064E3B',
        secondaryColor: '#022C22',
        accentColor: '#F59E0B',
        pattern: 'diagonal_slash',
        textColor: '#FBBF24',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'NUB WILDCATS // ATHLETICS',
        scale: 0.72,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubWildcatGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#34D399"/>
                        <stop offset="100%" stop-color="#F59E0B"/>
                    </linearGradient>
                </defs>
                <polygon points="400,75 680,200 620,560 400,725 180,560 120,200" fill="#022C22" stroke="url(#nubWildcatGrad)" stroke-width="14"/>
                <polygon points="240,210 310,305 260,340" fill="#F59E0B"/>
                <polygon points="560,210 490,305 540,340" fill="#F59E0B"/>
                <polygon points="400,250 530,350 480,515 400,560 320,515 270,350" fill="#065F46" stroke="#34D399" stroke-width="8"/>
                <polygon points="325,355 375,380 335,405" fill="#FDE047"/>
                <polygon points="475,355 425,380 465,405" fill="#FDE047"/>
                <polygon points="380,445 420,445 400,480" fill="#F59E0B"/>
                <text x="400" y="635" font-family="'Space Grotesk', sans-serif" font-size="42" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">WILDCATS</text>
            </svg>
        `)}`
    },
    nub_acm: {
        id: 'nub_acm',
        name: 'NUB ACM Coding Guild',
        subtitle: 'Competitive Programming // ICPC',
        color: '#1E1B4B',
        secondaryColor: '#312E81',
        accentColor: '#A855F7',
        pattern: 'polygonal_web',
        textColor: '#C084FC',
        fontFamily: "'Courier New', monospace",
        fontSize: 66,
        textPosition: 'below',
        defaultText: 'NUB ACM // CODING GUILD',
        scale: 0.72,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-violet-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 9l3 3-3 3m5 0h3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubAcmGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#A855F7"/>
                        <stop offset="100%" stop-color="#38BDF8"/>
                    </linearGradient>
                </defs>
                <rect x="135" y="135" width="530" height="530" rx="46" transform="rotate(45 400 400)" fill="#13103A" stroke="url(#nubAcmGrad)" stroke-width="14"/>
                <rect x="175" y="175" width="450" height="450" rx="34" transform="rotate(45 400 400)" fill="none" stroke="#818CF8" stroke-width="3" stroke-dasharray="14 8"/>
                <text x="400" y="340" font-family="'Courier New', monospace" font-size="88" font-weight="900" fill="#38BDF8" text-anchor="middle">&lt;ACM/&gt;</text>
                <text x="400" y="435" font-family="'Space Grotesk', sans-serif" font-size="56" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">NUB ICPC</text>
                <text x="400" y="510" font-family="'Courier New', monospace" font-size="24" font-weight="bold" fill="#C084FC" text-anchor="middle" letter-spacing="4">O(N LOG N) // SOLVE</text>
            </svg>
        `)}`
    },
    nub_esports: {
        id: 'nub_esports',
        name: 'NUB Apex Champions',
        subtitle: 'Esports Arena // Pro League',
        color: '#0F172A',
        secondaryColor: '#1F2937',
        accentColor: '#F97316',
        pattern: 'cyber_stripes',
        textColor: '#FB923C',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'NUB ESPORTS // CHAMPIONS',
        scale: 0.72,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-orange-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 3v4M3 5h4M6 17v4m-2-2h4m5-16l2.286 6.857L21 12l-5.714 2.143L13 21l-2.286-6.857L5 12l5.714-2.143L13 3z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubEsportsGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FACC15"/>
                        <stop offset="100%" stop-color="#EA580C"/>
                    </linearGradient>
                </defs>
                <polygon points="400,70 700,190 645,540 400,730 155,540 100,190" fill="#090D16" stroke="url(#nubEsportsGrad)" stroke-width="14"/>
                <polygon points="235,390 270,225 350,310 400,180 450,310 530,225 565,390" fill="url(#nubEsportsGrad)" stroke="#FFFFFF" stroke-width="6"/>
                <rect x="235" y="410" width="330" height="36" rx="8" fill="#F97316"/>
                <text x="400" y="520" font-family="'Space Grotesk', sans-serif" font-size="68" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="10">APEX</text>
                <text x="400" y="578" font-family="'Space Grotesk', sans-serif" font-size="24" font-weight="800" fill="#FACC15" text-anchor="middle" letter-spacing="6">NUB PRO GAMING</text>
            </svg>
        `)}`
    },
    nub_textile: {
        id: 'nub_textile',
        name: 'NUB Textile & Fashion',
        subtitle: 'Dept. of Textile // Couture Lab',
        color: '#500724',
        secondaryColor: '#831843',
        accentColor: '#F472B6',
        pattern: 'hex_mesh',
        textColor: '#F9A8D4',
        fontFamily: "'Plus Jakarta Sans', sans-serif",
        fontSize: 68,
        textPosition: 'below',
        defaultText: 'NUB TEXTILE & FASHION',
        scale: 0.72,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-pink-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 21a4 4 0 01-4-4 4 4 0 014-4c1.1 0 2.1.4 2.8 1.2l6.4-6.4a2 2 0 112.8 2.8l-6.4 6.4c.8.7 1.2 1.7 1.2 2.8a4 4 0 01-4 4z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubTextileGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#F472B6"/>
                        <stop offset="100%" stop-color="#A855F7"/>
                    </linearGradient>
                </defs>
                <circle cx="400" cy="400" r="340" fill="#2A0818" stroke="url(#nubTextileGrad)" stroke-width="14"/>
                <circle cx="400" cy="400" r="306" fill="none" stroke="#F9A8D4" stroke-width="3" stroke-dasharray="12 8"/>
                <path d="M240,360 C310,230 490,230 560,360 C490,490 310,490 240,360 Z" fill="none" stroke="url(#nubTextileGrad)" stroke-width="12"/>
                <path d="M295,360 C345,280 455,280 505,360 C455,440 345,440 295,360 Z" fill="#831843" stroke="#FDE047" stroke-width="5"/>
                <circle cx="400" cy="360" r="24" fill="#F472B6"/>
                <text x="400" y="555" font-family="'Space Grotesk', sans-serif" font-size="48" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">TEXTILE</text>
                <text x="400" y="605" font-family="'Space Grotesk', sans-serif" font-size="22" font-weight="800" fill="#F9A8D4" text-anchor="middle" letter-spacing="5">NUB WEAVE &amp; COUTURE</text>
            </svg>
        `)}`
    },
    nub_pharmacy: {
        id: 'nub_pharmacy',
        name: 'NUB Pharmacy Guild',
        subtitle: 'Pharma Science // BioHealth',
        color: '#042F2E',
        secondaryColor: '#115E59',
        accentColor: '#2DD4BF',
        pattern: 'hex_mesh',
        textColor: '#5EEAD4',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 68,
        textPosition: 'below',
        defaultText: 'NUB PHARMACY GUILD',
        scale: 0.72,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-teal-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19.428 15.428a2 2 0 00-1.022-.547l-2.387-.477a6 6 0 00-3.86.517l-.318.158a6 6 0 01-3.86.517L6.05 15.21a2 2 0 00-1.806.547M8 4h8l-1 1v5.172a2 2 0 00.586 1.414l5 5c1.26 1.26.367 3.414-1.415 3.414H4.828c-1.782 0-2.674-2.154-1.414-3.414l5-5A2 2 0 009 10.172V5L8 4z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubPharmGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#5EEAD4"/>
                        <stop offset="100%" stop-color="#0D9488"/>
                    </linearGradient>
                </defs>
                <circle cx="400" cy="400" r="340" fill="#042F2E" stroke="url(#nubPharmGrad)" stroke-width="14"/>
                <rect x="372" y="185" width="56" height="250" rx="12" fill="url(#nubPharmGrad)"/>
                <rect x="275" y="282" width="250" height="56" rx="12" fill="url(#nubPharmGrad)"/>
                <circle cx="400" cy="310" r="145" fill="none" stroke="#99F6E4" stroke-width="5" stroke-dasharray="14 8"/>
                <text x="400" y="545" font-family="'Space Grotesk', sans-serif" font-size="48" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">PHARMACY</text>
                <text x="400" y="598" font-family="'Space Grotesk', sans-serif" font-size="22" font-weight="800" fill="#5EEAD4" text-anchor="middle" letter-spacing="5">NUB BIO-HEALTH GUILD</text>
            </svg>
        `)}`
    },
    nub_debate: {
        id: 'nub_debate',
        name: 'NUB Debating Club',
        subtitle: 'Orators Forum // Parliamentary',
        color: '#0F172A',
        secondaryColor: '#1E3A8A',
        accentColor: '#F59E0B',
        pattern: 'minimal_crest',
        textColor: '#FBBF24',
        fontFamily: "'Times New Roman', serif",
        fontSize: 68,
        textPosition: 'below',
        defaultText: 'NUB DEBATING CLUB // ORATORS',
        scale: 0.72,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 11a7 7 0 01-7 7m0 0a7 7 0 01-7-7m7 7v4m0 0H8m4 0h4m-4-8a3 3 0 01-3-3V5a3 3 0 116 0v6a3 3 0 01-3 3z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="nubDebateGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FDE047"/>
                        <stop offset="100%" stop-color="#F59E0B"/>
                    </linearGradient>
                </defs>
                <circle cx="400" cy="400" r="340" fill="#0B142B" stroke="url(#nubDebateGrad)" stroke-width="14"/>
                <path d="M210,490 C185,355 245,220 355,170" fill="none" stroke="url(#nubDebateGrad)" stroke-width="10" stroke-linecap="round"/>
                <path d="M590,490 C615,355 555,220 445,170" fill="none" stroke="url(#nubDebateGrad)" stroke-width="10" stroke-linecap="round"/>
                <rect x="358" y="210" width="84" height="150" rx="42" fill="#FFFFFF" stroke="url(#nubDebateGrad)" stroke-width="8"/>
                <path d="M315,330 C315,395 485,395 485,330" fill="none" stroke="url(#nubDebateGrad)" stroke-width="10" stroke-linecap="round"/>
                <line x1="400" y1="382" x2="400" y2="455" stroke="url(#nubDebateGrad)" stroke-width="10"/>
                <line x1="335" y1="455" x2="465" y2="455" stroke="url(#nubDebateGrad)" stroke-width="10" stroke-linecap="round"/>
                <text x="400" y="545" font-family="'Times New Roman', serif" font-size="52" font-weight="900" fill="#FFFFFF" text-anchor="middle" letter-spacing="8">DEBATE</text>
                <text x="400" y="600" font-family="'Space Grotesk', sans-serif" font-size="22" font-weight="800" fill="#FDE047" text-anchor="middle" letter-spacing="6">NUB ORATORS FORUM</text>
            </svg>
        `)}`
    },
    cyber_mecha: {
        id: 'cyber_mecha',
        name: 'Cyber Mecha 2026',
        subtitle: 'BUET Robotics // Mecha Spec',
        color: '#0F172A',
        secondaryColor: '#312E81',
        accentColor: '#06B6D4',
        pattern: 'polygonal_web',
        textColor: '#38BDF8',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 68,
        textPosition: 'below',
        defaultText: 'BUET ROBOTICS // MECHA 2026',
        scale: 0.70,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-cyan-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="cyberGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#06B6D4" />
                        <stop offset="50%" stop-color="#7C3AED" />
                        <stop offset="100%" stop-color="#3B82F6" />
                    </linearGradient>
                </defs>
                <polygon points="400,80 680,180 720,480 580,700 220,700 80,480 120,180" fill="none" stroke="url(#cyberGrad)" stroke-width="8" stroke-dasharray="24 12" />
                <polygon points="400,110 650,200 680,470 560,670 240,670 120,470 150,200" fill="rgba(15,23,42,0.88)" stroke="#38BDF8" stroke-width="4" />
                <polygon points="400,170 580,270 580,490 400,590 220,490 220,270" fill="none" stroke="#7C3AED" stroke-width="6"/>
                <path d="M280,310 L520,310 L480,430 L400,510 L320,430 Z" fill="url(#cyberGrad)"/>
                <polygon points="340,350 380,380 340,410" fill="#0F172A"/>
                <polygon points="460,350 420,380 460,410" fill="#0F172A"/>
                <circle cx="400" cy="380" r="14" fill="#38BDF8"/>
                <text x="400" y="640" font-family="'Courier New', monospace" font-size="28" font-weight="900" fill="#38BDF8" text-anchor="middle" letter-spacing="6">// UNIT-01 // SPEC-X</text>
            </svg>
        `)}`
    },
    du_varsity: {
        id: 'du_varsity',
        name: 'DU 1921 Heritage',
        subtitle: 'Dhaka University // Collegiate',
        color: '#881337',
        secondaryColor: '#4C0519',
        accentColor: '#F59E0B',
        pattern: 'minimal_crest',
        textColor: '#FFFFFF',
        fontFamily: "'Times New Roman', serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'DHAKA UNIVERSITY // 1921',
        scale: 0.70,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-rose-300" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="goldGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FDE047"/>
                        <stop offset="100%" stop-color="#CA8A04"/>
                    </linearGradient>
                </defs>
                <circle cx="400" cy="400" r="330" fill="none" stroke="url(#goldGrad)" stroke-width="12"/>
                <circle cx="400" cy="400" r="300" fill="#4C0519" stroke="#FFFFFF" stroke-width="4"/>
                <path d="M220,460 C200,340 260,220 380,180" fill="none" stroke="url(#goldGrad)" stroke-width="10" stroke-linecap="round"/>
                <path d="M580,460 C600,340 540,220 420,180" fill="none" stroke="url(#goldGrad)" stroke-width="10" stroke-linecap="round"/>
                <path d="M340,380 L400,350 L460,380 L460,470 L400,440 L340,470 Z" fill="#FFFFFF" stroke="url(#goldGrad)" stroke-width="6"/>
                <polygon points="400,220 375,320 425,320" fill="url(#goldGrad)"/>
                <circle cx="400" cy="205" r="24" fill="#F97316"/>
                <text x="400" y="630" font-family="'Times New Roman', serif" font-size="34" font-weight="bold" fill="url(#goldGrad)" text-anchor="middle" letter-spacing="8">EST. 1921 • VERITAS</text>
            </svg>
        `)}`
    },
    nsu_cyberfest: {
        id: 'nsu_cyberfest',
        name: 'NSU CyberFest',
        subtitle: 'North South ACM // Cyberpunk',
        color: '#1E1B4B',
        secondaryColor: '#581C87',
        accentColor: '#E879F9',
        pattern: 'cyber_stripes',
        textColor: '#E879F9',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 68,
        textPosition: 'below',
        defaultText: 'NSU ACM // CYBERFEST 2026',
        scale: 0.70,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-purple-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="neonViolet" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#E879F9"/>
                        <stop offset="100%" stop-color="#8B5CF6"/>
                    </linearGradient>
                </defs>
                <polygon points="400,60 720,400 400,740 80,400" fill="rgba(30,27,75,0.9)" stroke="url(#neonViolet)" stroke-width="10"/>
                <polygon points="400,100 680,400 400,700 120,400" fill="none" stroke="#06B6D4" stroke-width="4" stroke-dasharray="16 8"/>
                <path d="M350,220 L300,380 L380,380 L320,560 L480,390 L400,390 L460,220 Z" fill="url(#neonViolet)" stroke="#FFFFFF" stroke-width="3"/>
                <circle cx="400" cy="400" r="140" fill="none" stroke="#E879F9" stroke-width="4"/>
                <text x="400" y="620" font-family="'Space Grotesk', sans-serif" font-size="28" font-weight="900" fill="#E879F9" text-anchor="middle" letter-spacing="6">HACK // BUILD // OVERRIDE</text>
            </svg>
        `)}`
    },
    apex_esports: {
        id: 'apex_esports',
        name: 'Apex Esports Pro',
        subtitle: 'Gaming Crest // Falcon Apex',
        color: '#172033',
        secondaryColor: '#0B132B',
        accentColor: '#F59E0B',
        pattern: 'diagonal_slash',
        textColor: '#F59E0B',
        fontFamily: "'Space Grotesk', sans-serif",
        fontSize: 70,
        textPosition: 'below',
        defaultText: 'APEX LEGENDS // ESPORTS BD',
        scale: 0.70,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-amber-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M14 10l-2 1m0 0l-2-1m2 1v2.5M20 7l-2 1m2-1l-2-1m2 1v2.5"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <defs>
                    <linearGradient id="amberGrad" x1="0%" y1="0%" x2="100%" y2="100%">
                        <stop offset="0%" stop-color="#FBBF24"/>
                        <stop offset="100%" stop-color="#EA580C"/>
                    </linearGradient>
                </defs>
                <path d="M400,90 L680,180 L630,520 L400,720 L170,520 L120,180 Z" fill="#0B132B" stroke="url(#amberGrad)" stroke-width="12"/>
                <polygon points="400,240 540,320 600,440 500,420 400,490 300,420 200,440 260,320" fill="url(#amberGrad)"/>
                <polygon points="400,160 430,220 400,260 370,220" fill="#FFFFFF"/>
                <circle cx="400" cy="220" r="10" fill="#DC2626"/>
            </svg>
        `)}`
    },
    urban_minimal: {
        id: 'urban_minimal',
        name: 'AeroDrop Studio',
        subtitle: 'Swiss Minimalist // Coordinates',
        color: '#F8FAFC',
        secondaryColor: '#CBD5E1',
        accentColor: '#7C3AED',
        pattern: 'solid',
        textColor: '#0F172A',
        fontFamily: "'Plus Jakarta Sans', sans-serif",
        fontSize: 68,
        textPosition: 'below',
        defaultText: 'CAMPUSDROP // URBAN EDITION',
        scale: 0.66,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-slate-700" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 6h16M4 12h16M4 18h16"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <rect x="120" y="120" width="560" height="560" fill="none" stroke="#0F172A" stroke-width="10"/>
                <text x="400" y="320" font-family="'Space Grotesk', sans-serif" font-size="64" font-weight="900" fill="#0F172A" text-anchor="middle" letter-spacing="12">CAMPUS</text>
                <text x="400" y="385" font-family="'Space Grotesk', sans-serif" font-size="36" font-weight="700" fill="#7C3AED" text-anchor="middle" letter-spacing="16">STUDIO</text>
                <g fill="#0F172A" transform="translate(215, 440)">
                    <rect x="0" y="0" width="10" height="60"/><rect x="20" y="0" width="18" height="60"/><rect x="46" y="0" width="8" height="60"/>
                    <rect x="64" y="0" width="24" height="60"/><rect x="98" y="0" width="12" height="60"/><rect x="120" y="0" width="20" height="60"/>
                    <rect x="150" y="0" width="8" height="60"/><rect x="168" y="0" width="26" height="60"/><rect x="204" y="0" width="10" height="60"/>
                    <rect x="224" y="0" width="18" height="60"/><rect x="252" y="0" width="24" height="60"/><rect x="286" y="0" width="12" height="60"/>
                    <rect x="308" y="0" width="28" height="60"/><rect x="346" y="0" width="12" height="60"/>
                </g>
                <text x="400" y="560" font-family="'Courier New', monospace" font-size="22" font-weight="bold" fill="#0F172A" text-anchor="middle" letter-spacing="4">23.7260 N / 90.3976 E</text>
            </svg>
        `)}`
    },
    cse_matrix: {
        id: 'cse_matrix',
        name: 'CSE Neural Matrix',
        subtitle: 'Computer Science // Silicon Chip',
        color: '#064E3B',
        secondaryColor: '#0F172A',
        accentColor: '#34D399',
        pattern: 'hex_mesh',
        textColor: '#34D399',
        fontFamily: "'Courier New', monospace",
        fontSize: 66,
        textPosition: 'below',
        defaultText: 'DEPT OF CSE // HACKATHON',
        scale: 0.70,
        y: 0.04,
        iconSvg: '<svg class="w-5 h-5 text-emerald-400" fill="none" viewBox="0 0 24 24" stroke="currentColor"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 20l4-16m4 4l4 4-4 4M6 16l-4-4 4-4"/></svg>',
        graphicSvg: `data:image/svg+xml;utf8,${encodeURIComponent(`
            <svg xmlns="http://www.w3.org/2000/svg" viewBox="0 0 800 800" width="800" height="800">
                <rect x="240" y="240" width="320" height="320" rx="30" fill="#022C22" stroke="#34D399" stroke-width="12"/>
                <g stroke="#34D399" stroke-width="6" stroke-linecap="round">
                    <line x1="300" y1="140" x2="300" y2="240"/><line x1="360" y1="110" x2="360" y2="240"/>
                    <line x1="440" y1="110" x2="440" y2="240"/><line x1="500" y1="140" x2="500" y2="240"/>
                    <line x1="300" y1="560" x2="300" y2="660"/><line x1="360" y1="560" x2="360" y2="690"/>
                    <line x1="440" y1="560" x2="440" y2="690"/><line x1="500" y1="560" x2="500" y2="660"/>
                </g>
                <text x="400" y="385" font-family="'Courier New', monospace" font-size="48" font-weight="bold" fill="#34D399" text-anchor="middle">&gt; RUN_</text>
                <text x="400" y="445" font-family="'Courier New', monospace" font-size="22" font-weight="bold" fill="#A7F3D0" text-anchor="middle">01000011 01010011 01000101</text>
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
            secondaryColor: '#1D4ED8',
            colorMode: 'gradient',
            gradientAngle: 'diagonal',
            pattern: 'solid',
            accentColor: '#06B6D4',
            fabricFinish: 'standard',
            onColorChange: null,
            onStateChange: null,
        }, options);

        this.surfaceState = {
            colorMode: this.options.colorMode,
            primaryColor: this.options.defaultColor,
            secondaryColor: this.options.secondaryColor,
            gradientAngle: this.options.gradientAngle,
            pattern: this.options.pattern,
            accentColor: this.options.accentColor,
            cuffColor: this.options.accentColor,
            collarColor: '#0B132B',
            collarStyle: 'vneck',
        };

        this.currentView = 'front';
        this.currentSide = 'front';
        this.autoRotate = false;
        this.disposed = false;
        this.cameraTransition = null;

        const defaultLayer = (color = '#FFFFFF') => ({
            image: null,
            text: '',
            textColor: color,
            fontFamily: "'Space Grotesk', sans-serif",
            fontSize: 72,
            textPosition: 'below',
            scale: 0.72,
            x: 0,
            y: 0.04,
            rotation: 0,
        });

        this.layers = {
            front: defaultLayer('#FFFFFF'),
            back: defaultLayer('#38BDF8'),
            left_sleeve: { ...defaultLayer('#FFFFFF'), scale: 0.82, y: 0, text: '' },
            right_sleeve: { ...defaultLayer('#FFFFFF'), scale: 0.82, y: 0, text: '' },
        };

        this.history = [];
        this.historyIndex = -1;

        this.init();
    }

    init() {
        const width = (this.container.clientWidth && this.container.clientWidth > 50) ? this.container.clientWidth : 800;
        const height = (this.container.clientHeight && this.container.clientHeight > 50) ? this.container.clientHeight : 540;

        this.scene = new THREE.Scene();
        this.camera = new THREE.PerspectiveCamera(36, width / height, 0.1, 100);
        this.camera.position.set(0.35, 0.15, 4.15);

        this.renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            preserveDrawingBuffer: true,
        });
        this.renderer.setSize(width, height);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.18;
        this.renderer.shadowMap.enabled = true;
        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // Studio Lights
        this.lights = {};
        this.lights.ambient = new THREE.AmbientLight(0xffffff, 1.35);
        this.scene.add(this.lights.ambient);

        this.lights.hemi = new THREE.HemisphereLight(0xf8fafc, 0x0f172a, 0.9);
        this.scene.add(this.lights.hemi);

        this.lights.key = new THREE.DirectionalLight(0xffffff, 2.25);
        this.lights.key.position.set(2.8, 4.2, 3.8);
        this.scene.add(this.lights.key);

        this.lights.fill = new THREE.DirectionalLight(0xe2e8f0, 1.45);
        this.lights.fill.position.set(-3.2, 1.6, 3.2);
        this.scene.add(this.lights.fill);

        this.lights.rimLeft = new THREE.DirectionalLight(0x818cf8, 2.2);
        this.lights.rimLeft.position.set(-4.0, 2.5, -3.5);
        this.scene.add(this.lights.rimLeft);

        this.lights.rimRight = new THREE.DirectionalLight(0x38bdf8, 2.2);
        this.lights.rimRight.position.set(4.0, 2.5, -3.5);
        this.scene.add(this.lights.rimRight);

        // Studio Contact Shadow Disc + Subtle Showcase Pedestal Ring
        try {
            const shadowCanvas = document.createElement('canvas');
            shadowCanvas.width = 256;
            shadowCanvas.height = 256;
            const sCtx = shadowCanvas.getContext('2d');
            const radGrad = sCtx.createRadialGradient(128, 128, 12, 128, 128, 122);
            radGrad.addColorStop(0, 'rgba(0, 0, 0, 0.58)');
            radGrad.addColorStop(0.55, 'rgba(15, 23, 42, 0.22)');
            radGrad.addColorStop(1, 'rgba(0, 0, 0, 0)');
            sCtx.fillStyle = radGrad;
            sCtx.fillRect(0, 0, 256, 256);

            const shadowMesh = new THREE.Mesh(
                new THREE.PlaneGeometry(3.4, 3.4),
                new THREE.MeshBasicMaterial({ map: new THREE.CanvasTexture(shadowCanvas), transparent: true, opacity: 0.78, depthWrite: false })
            );
            shadowMesh.rotation.x = -Math.PI / 2;
            shadowMesh.position.y = -1.28;
            this.scene.add(shadowMesh);

            const ringMesh = new THREE.Mesh(
                new THREE.RingGeometry(1.18, 1.21, 64),
                new THREE.MeshBasicMaterial({ color: 0x38bdf8, transparent: true, opacity: 0.22, side: THREE.DoubleSide })
            );
            ringMesh.rotation.x = -Math.PI / 2;
            ringMesh.position.y = -1.275;
            this.scene.add(ringMesh);
            this.pedestalRing = ringMesh;
        } catch (e) {}

        this.garmentGroup = new THREE.Group();
        this.scene.add(this.garmentGroup);

        // Materials
        this.garmentMaterial = new THREE.MeshStandardMaterial({
            color: new THREE.Color('#FFFFFF'),
            roughness: 0.62,
            metalness: 0.06,
            bumpScale: 0.014,
            side: THREE.DoubleSide,
        });

        this.accentMaterial = new THREE.MeshStandardMaterial({
            color: new THREE.Color(this.surfaceState.accentColor),
            roughness: 0.42,
            metalness: 0.16,
        });

        this.collarMaterial = new THREE.MeshStandardMaterial({
            color: new THREE.Color(this.surfaceState.collarColor),
            roughness: 0.78,
            metalness: 0.05,
        });

        this.ribbingMaterial = new THREE.MeshStandardMaterial({
            color: new THREE.Color(this.surfaceState.primaryColor),
            roughness: 0.84,
            metalness: 0.04,
            bumpScale: 0.02,
        });

        // Create 4 Decal Textures
        this.decalCanvases = {};
        this.decalContexts = {};
        this.decalTextures = {};
        for (const side of ['front', 'back', 'left_sleeve', 'right_sleeve']) {
            const size = (side === 'left_sleeve' || side === 'right_sleeve') ? 512 : 1024;
            const c = document.createElement('canvas');
            c.width = size;
            c.height = size;
            const tex = new THREE.CanvasTexture(c);
            tex.colorSpace = THREE.SRGBColorSpace;
            tex.generateMipmaps = true;
            tex.minFilter = THREE.LinearMipmapLinearFilter;
            tex.magFilter = THREE.LinearFilter;
            this.decalCanvases[side] = c;
            this.decalContexts[side] = c.getContext('2d');
            this.decalTextures[side] = tex;
        }
        // Aliases for compatibility
        this.frontCanvas = this.decalCanvases.front;
        this.frontCtx = this.decalContexts.front;
        this.frontTexture = this.decalTextures.front;
        this.backCanvas = this.decalCanvases.back;
        this.backCtx = this.decalContexts.back;
        this.backTexture = this.decalTextures.back;

        this.setMaterialFinish(this.options.fabricFinish);
        this.updateSurfaceTexture();
        this.buildModel(this.options.productType);
        this.setupOrbitControls();
        this.pushHistory();

        this.animate = this.animate.bind(this);
        this.animate();

        this.onWindowResize = this.onWindowResize.bind(this);
        window.addEventListener('resize', this.onWindowResize);

        if (window.ResizeObserver && this.container) {
            this.resizeObserver = new ResizeObserver(() => this.onWindowResize());
            this.resizeObserver.observe(this.container);
        }
    }

    setupOrbitControls() {
        this.controls = new OrbitControls(this.camera, this.renderer.domElement);
        this.controls.enableDamping = true;
        this.controls.dampingFactor = 0.07;
        this.controls.enablePan = false;
        this.controls.minDistance = 2.0;
        this.controls.maxDistance = 6.2;
        this.controls.minPolarAngle = 0.35;
        this.controls.maxPolarAngle = Math.PI - 0.35;
        this.controls.autoRotate = false;
        this.controls.autoRotateSpeed = 1.8;
        this.controls.target.set(0, 0, 0);

        this.controls.addEventListener('start', () => {
            this.cameraTransition = null;
        });
    }

    onWindowResize() {
        if (!this.container || !this.renderer || !this.camera) return;
        const width = this.container.clientWidth > 50 ? this.container.clientWidth : (this.container.parentElement?.clientWidth || 800);
        const height = this.container.clientHeight > 50 ? this.container.clientHeight : 540;
        if (width > 0 && height > 0) {
            this.camera.aspect = width / height;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(width, height);
        }
    }

    /**
     * Build smooth contoured cylindrical chest/back decal patch that hugs the elliptical torso.
     */
    createCurvedDecalGeometry(rx, rz, height, centerY, isBack = false, thetaSpan = 1.08) {
        const segX = 28;
        const segY = 16;
        const geo = new THREE.BufferGeometry();
        const positions = [];
        const uvs = [];
        const indices = [];

        for (let iy = 0; iy <= segY; iy++) {
            const v = iy / segY;
            const y = centerY + (v - 0.5) * height;
            // Subtle chest taper along height so decal matches sculpted Lathe torso
            const taper = 1.0 - (v - 0.5) * 0.05;
            for (let ix = 0; ix <= segX; ix++) {
                const u = ix / segX;
                const theta = (u - 0.5) * thetaSpan;
                const x = Math.sin(theta) * rx * taper * (isBack ? -1 : 1);
                const z = Math.cos(theta) * rz * taper * (isBack ? -1 : 1);
                positions.push(x, y, z);
                uvs.push(u, v);
            }
        }

        for (let iy = 0; iy < segY; iy++) {
            for (let ix = 0; ix < segX; ix++) {
                const a = iy * (segX + 1) + ix;
                const b = a + 1;
                const c = a + (segX + 1);
                const d = c + 1;
                indices.push(a, b, d, a, d, c);
            }
        }

        geo.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
        geo.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
        geo.setIndex(indices);
        geo.computeVertexNormals();
        return geo;
    }

    /**
     * Build organic anatomical torso using LatheGeometry + chest/shoulder elliptic shaping & planar chest UVs.
     */
    createContouredTorsoGeometry(profile, scaleX = 1.08, scaleZ = 0.64, radialSegs = 56) {
        const pts = profile.map(([r, y]) => new THREE.Vector2(r, y));
        const geo = new THREE.LatheGeometry(pts, radialSegs);
        geo.scale(scaleX, 1.0, scaleZ);

        const pos = geo.attributes.position;
        const uv = geo.attributes.uv;
        let minY = Infinity, maxY = -Infinity;
        for (let i = 0; i < pos.count; i++) {
            const y = pos.getY(i);
            if (y < minY) minY = y;
            if (y > maxY) maxY = y;
        }

        for (let i = 0; i < pos.count; i++) {
            const x = pos.getX(i);
            let y = pos.getY(i);
            const z = pos.getZ(i);
            // Smooth front neck drop near top collar
            if (y > 0.72 && z > 0.05 && Math.abs(x) < 0.36) {
                const centerWeight = 1 - Math.abs(x) / 0.36;
                y -= centerWeight * 0.08 * Math.min(1, z / 0.28);
                pos.setY(i, y);
            }
            // Planar-projected front/back UVs so patterns & gradients never spiral or pinch
            const u = Math.max(0, Math.min(1, (x / (scaleX * 0.88)) * 0.5 + 0.5));
            const v = Math.max(0, Math.min(1, (y - minY) / Math.max(0.01, maxY - minY)));
            uv.setXY(i, u, v);
        }

        geo.computeVertexNormals();
        return geo;
    }

    createContouredSleeve(side, isLong, mat, cuffMat) {
        const s = side === 'left' ? -1 : 1;
        const group = new THREE.Group();

        // Rounded shoulder cap seamlessly bridging torso shoulder & sleeve tube
        const capGeo = new THREE.SphereGeometry(isLong ? 0.255 : 0.245, 24, 18);
        capGeo.scale(1.02, 1.02, 0.88);
        const cap = new THREE.Mesh(capGeo, mat);
        cap.position.set(s * 0.73, 0.62, 0.0);
        group.add(cap);

        // Smooth naturally-draped curved arm geometry
        const len = isLong ? 1.24 : 0.62;
        const endX = s * (isLong ? 1.28 : 1.14);
        const endY = isLong ? -0.46 : 0.18;
        const rTop = isLong ? 0.245 : 0.235;
        const rBot = isLong ? 0.155 : 0.205;

        const curve = new THREE.CatmullRomCurve3([
            new THREE.Vector3(s * 0.72, 0.61, 0),
            new THREE.Vector3(s * (isLong ? 1.04 : 0.94), isLong ? 0.24 : 0.40, 0.02),
            new THREE.Vector3(endX, endY, 0.03),
        ]);

        const segs = 22;
        const frames = curve.computeFrenetFrames(segs, false);
        const radialSegs = 24;
        const positions = [];
        const uvs = [];
        const indices = [];

        for (let i = 0; i <= segs; i++) {
            const t = i / segs;
            const pt = curve.getPointAt(t);
            const r = rTop + (rBot - rTop) * t;
            const N = frames.normals[i];
            const B = frames.binormals[i];
            for (let j = 0; j <= radialSegs; j++) {
                const a = (j / radialSegs) * Math.PI * 2;
                const sin = Math.sin(a);
                const cos = Math.cos(a);
                const vx = pt.x + r * (cos * N.x + sin * B.x);
                const vy = pt.y + r * (cos * N.y + sin * B.y);
                const vz = pt.z + r * 0.90 * (cos * N.z + sin * B.z);
                positions.push(vx, vy, vz);
                uvs.push(j / radialSegs, t);
            }
        }
        for (let i = 0; i < segs; i++) {
            for (let j = 0; j < radialSegs; j++) {
                const a = i * (radialSegs + 1) + j;
                const b = a + 1;
                const c = a + (radialSegs + 1);
                const d = c + 1;
                indices.push(a, b, d, a, d, c);
            }
        }
        const sleeveGeo = new THREE.BufferGeometry();
        sleeveGeo.setAttribute('position', new THREE.Float32BufferAttribute(positions, 3));
        sleeveGeo.setAttribute('uv', new THREE.Float32BufferAttribute(uvs, 2));
        sleeveGeo.setIndex(indices);
        sleeveGeo.computeVertexNormals();
        group.add(new THREE.Mesh(sleeveGeo, mat));

        // Ribbed / Contrast Cuff Ring
        const tangentEnd = curve.getTangentAt(1);
        const cuffGeo = new THREE.CylinderGeometry(rBot * 1.03, rBot * 0.97, isLong ? 0.12 : 0.075, 24);
        const cuff = new THREE.Mesh(cuffGeo, cuffMat);
        cuff.position.set(endX, endY, 0.03);
        cuff.quaternion.setFromUnitVectors(new THREE.Vector3(0, -1, 0), tangentEnd.clone().normalize());
        group.add(cuff);

        // Mounted Sleeve Artwork Decal sitting neatly along upper-outer sleeve
        const midPt = curve.getPointAt(isLong ? 0.36 : 0.52);
        const midTan = curve.getTangentAt(isLong ? 0.36 : 0.52);
        const slDecalGeo = new THREE.CylinderGeometry(rTop * 0.96, rTop * 0.92, 0.34, 20, 4, true, -0.75, 1.5);
        const slDecalMat = new THREE.MeshStandardMaterial({
            map: this.decalTextures[side === 'left' ? 'left_sleeve' : 'right_sleeve'],
            transparent: true,
            roughness: 0.48,
            depthWrite: false,
            polygonOffset: true,
            polygonOffsetFactor: -4,
            side: THREE.DoubleSide,
        });
        const slDecal = new THREE.Mesh(slDecalGeo, slDecalMat);
        slDecal.position.copy(midPt).add(new THREE.Vector3(s * 0.025, 0.015, 0.035));
        slDecal.quaternion.setFromUnitVectors(new THREE.Vector3(0, -1, 0), midTan.clone().normalize());
        slDecal.rotateY(s * Math.PI * 0.5);
        group.add(slDecal);

        return group;
    }

    buildModel(type) {
        this.options.productType = type;
        while (this.garmentGroup.children.length > 0) {
            this.garmentGroup.remove(this.garmentGroup.children[0]);
        }

        const mat = this.garmentMaterial;
        const ribMat = this.ribbingMaterial || mat;
        const accentMat = this.accentMaterial || mat;
        const collarMat = this.collarMaterial || accentMat;

        const decalMatOptions = {
            transparent: true,
            roughness: 0.48,
            metalness: 0.04,
            depthTest: true,
            depthWrite: false,
            polygonOffset: true,
            polygonOffsetFactor: -4,
            polygonOffsetUnits: -4,
            side: THREE.DoubleSide,
        };

        if (type === 'hoodie') {
            const torso = new THREE.Mesh(
                this.createContouredTorsoGeometry([
                    [0.0, -0.88], [0.68, -0.88], [0.65, -0.45], [0.71, 0.05], [0.75, 0.45], [0.71, 0.72], [0.46, 0.84], [0.30, 0.87], [0.24, 0.78]
                ], 1.12, 0.68),
                mat
            );
            this.garmentGroup.add(torso);

            // Soft Ribbed Waistband
            const waistGeo = new THREE.CylinderGeometry(0.75, 0.74, 0.14, 48);
            waistGeo.scale(1.12, 1.0, 0.68);
            const waist = new THREE.Mesh(waistGeo, ribMat);
            waist.position.y = -0.88;
            this.garmentGroup.add(waist);

            // Draped 3D Double-Layered Hood
            const hoodGeo = new THREE.SphereGeometry(0.49, 36, 28, 0, Math.PI * 2, 0, Math.PI * 0.68);
            hoodGeo.scale(0.98, 1.12, 1.06);
            const hood = new THREE.Mesh(hoodGeo, mat);
            hood.position.set(0, 0.90, -0.18);
            hood.rotation.x = 0.34;
            this.garmentGroup.add(hood);

            // Sculpted Hood Collar Roll
            const collarRoll = new THREE.Mesh(new THREE.TorusGeometry(0.32, 0.075, 18, 36), mat);
            collarRoll.rotation.x = Math.PI / 2.25;
            collarRoll.position.set(0, 0.84, 0.01);
            this.garmentGroup.add(collarRoll);

            // Sleek Drawstrings & Metal Tips
            const strMat = new THREE.MeshStandardMaterial({ color: 0xf8fafc, roughness: 0.7 });
            const tipMat = new THREE.MeshStandardMaterial({ color: 0xe2e8f0, metalness: 0.88, roughness: 0.18 });
            for (const s of [-1, 1]) {
                const strCurve = new THREE.CatmullRomCurve3([
                    new THREE.Vector3(s * 0.10, 0.78, 0.28),
                    new THREE.Vector3(s * 0.12, 0.56, 0.45),
                    new THREE.Vector3(s * 0.13, 0.30, 0.48),
                ]);
                this.garmentGroup.add(new THREE.Mesh(new THREE.TubeGeometry(strCurve, 12, 0.012, 8, false), strMat));
                const tip = new THREE.Mesh(new THREE.CylinderGeometry(0.016, 0.016, 0.06, 10), tipMat);
                tip.position.set(s * 0.13, 0.27, 0.48);
                this.garmentGroup.add(tip);
            }

            // Contoured Kangaroo Pocket positioned cleanly BELOW chest print
            const pocketShape = new THREE.Shape();
            pocketShape.moveTo(-0.34, -0.15);
            pocketShape.lineTo(0.34, -0.15);
            pocketShape.lineTo(0.26, 0.14);
            pocketShape.lineTo(-0.26, 0.14);
            pocketShape.closePath();
            const pocketGeo = new THREE.ExtrudeGeometry(pocketShape, { depth: 0.04, bevelEnabled: true, bevelThickness: 0.02, bevelSize: 0.02, bevelSegments: 4 });
            const pPos = pocketGeo.attributes.position;
            for (let i = 0; i < pPos.count; i++) {
                const x = pPos.getX(i);
                const bend = Math.cos(x * 1.45) * 0.075;
                pPos.setZ(i, pPos.getZ(i) + bend);
            }
            pocketGeo.computeVertexNormals();
            const pocket = new THREE.Mesh(pocketGeo, mat);
            pocket.position.set(0, -0.56, 0.385);
            this.garmentGroup.add(pocket);

            this.garmentGroup.add(this.createContouredSleeve('left', true, mat, ribMat));
            this.garmentGroup.add(this.createContouredSleeve('right', true, mat, ribMat));

            this.frontDecalMesh = new THREE.Mesh(
                this.createCurvedDecalGeometry(0.79, 0.495, 0.86, 0.16, false, 1.05),
                new THREE.MeshStandardMaterial({ map: this.frontTexture, ...decalMatOptions })
            );
            this.garmentGroup.add(this.frontDecalMesh);

            this.backDecalMesh = new THREE.Mesh(
                this.createCurvedDecalGeometry(0.79, 0.495, 1.08, 0.06, true, 1.08),
                new THREE.MeshStandardMaterial({ map: this.backTexture, ...decalMatOptions })
            );
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'jersey' || type === 'tshirt') {
            const isJersey = type === 'jersey';
            const torso = new THREE.Mesh(
                this.createContouredTorsoGeometry([
                    [0.0, -0.92], [0.68, -0.92], [0.66, -0.40], [0.71, 0.10], [0.74, 0.48], [0.70, 0.74], [0.42, 0.85], [0.28, 0.86], [0.24, 0.78]
                ], 1.10, 0.65),
                mat
            );
            this.garmentGroup.add(torso);

            // Collar Trim
            if (isJersey && this.surfaceState.collarStyle === 'vneck') {
                const vCollar = new THREE.Mesh(new THREE.TorusGeometry(0.28, 0.036, 14, 32, Math.PI * 1.1), collarMat);
                vCollar.rotation.x = Math.PI / 2.2;
                vCollar.rotation.z = Math.PI * 0.95;
                vCollar.position.set(0, 0.82, -0.02);
                this.garmentGroup.add(vCollar);

                const vTrimGeo = new THREE.BufferGeometry();
                vTrimGeo.setAttribute('position', new THREE.Float32BufferAttribute([
                    -0.14, 0.80, 0.25, 0.14, 0.80, 0.25, 0.0, 0.62, 0.41
                ], 3));
                vTrimGeo.computeVertexNormals();
                this.garmentGroup.add(new THREE.Mesh(vTrimGeo, collarMat));
            } else {
                const crew = new THREE.Mesh(new THREE.TorusGeometry(0.30, 0.042, 16, 40), collarMat);
                crew.rotation.x = Math.PI / 2.15;
                crew.position.set(0, 0.81, 0.01);
                this.garmentGroup.add(crew);
            }

            if (isJersey) {
                const hem = new THREE.Mesh(
                    (() => { const g = new THREE.CylinderGeometry(0.74, 0.74, 0.055, 48); g.scale(1.10, 1, 0.65); return g; })(),
                    accentMat
                );
                hem.position.y = -0.91;
                this.garmentGroup.add(hem);
            }

            const sleeveCuffMat = isJersey ? accentMat : mat;
            this.garmentGroup.add(this.createContouredSleeve('left', false, mat, sleeveCuffMat));
            this.garmentGroup.add(this.createContouredSleeve('right', false, mat, sleeveCuffMat));

            this.frontDecalMesh = new THREE.Mesh(
                this.createCurvedDecalGeometry(0.77, 0.47, 1.12, 0.02, false, 1.06),
                new THREE.MeshStandardMaterial({ map: this.frontTexture, ...decalMatOptions })
            );
            this.garmentGroup.add(this.frontDecalMesh);

            this.backDecalMesh = new THREE.Mesh(
                this.createCurvedDecalGeometry(0.77, 0.47, 1.14, 0.02, true, 1.08),
                new THREE.MeshStandardMaterial({ map: this.backTexture, ...decalMatOptions })
            );
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'bag' || type === 'tote') {
            // Beveled Gusset Canvas Tote Body
            const bagShape = new THREE.Shape();
            const w = 0.60, h = 0.72, r = 0.08;
            bagShape.moveTo(-w + r, -h);
            bagShape.lineTo(w - r, -h);
            bagShape.quadraticCurveTo(w, -h, w, -h + r);
            bagShape.lineTo(w * 1.04, h);
            bagShape.lineTo(-w * 1.04, h);
            bagShape.lineTo(-w, -h + r);
            bagShape.quadraticCurveTo(-w, -h, -w + r, -h);
            const bagGeo = new THREE.ExtrudeGeometry(bagShape, {
                depth: 0.24,
                bevelEnabled: true,
                bevelThickness: 0.04,
                bevelSize: 0.04,
                bevelSegments: 5,
            });
            bagGeo.center();
            const bagMesh = new THREE.Mesh(bagGeo, mat);
            bagMesh.position.y = -0.22;
            this.garmentGroup.add(bagMesh);

            // Top Folded Cuff & Inner Recess
            const lip = new THREE.Mesh(new THREE.BoxGeometry(1.32, 0.10, 0.32), mat);
            lip.position.set(0, 0.52, 0);
            this.garmentGroup.add(lip);

            const recess = new THREE.Mesh(
                new THREE.PlaneGeometry(1.18, 0.20),
                new THREE.MeshBasicMaterial({ color: 0x05070b })
            );
            recess.rotation.x = -Math.PI / 2;
            recess.position.set(0, 0.575, 0);
            this.garmentGroup.add(recess);

            // Curved Arched Cotton Webbing Shoulder Straps
            for (const zOff of [-0.14, 0.14]) {
                const strapCurve = new THREE.CatmullRomCurve3([
                    new THREE.Vector3(-0.34, 0.44, zOff),
                    new THREE.Vector3(-0.32, 0.88, zOff),
                    new THREE.Vector3(0.0, 1.12, zOff),
                    new THREE.Vector3(0.32, 0.88, zOff),
                    new THREE.Vector3(0.34, 0.44, zOff),
                ]);
                this.garmentGroup.add(new THREE.Mesh(new THREE.TubeGeometry(strapCurve, 32, 0.032, 10, false), ribMat));
            }

            this.frontDecalMesh = new THREE.Mesh(
                new THREE.PlaneGeometry(0.96, 1.12),
                new THREE.MeshStandardMaterial({ map: this.frontTexture, ...decalMatOptions })
            );
            this.frontDecalMesh.position.set(0, -0.20, 0.175);
            this.garmentGroup.add(this.frontDecalMesh);

            this.backDecalMesh = new THREE.Mesh(
                new THREE.PlaneGeometry(0.96, 1.12),
                new THREE.MeshStandardMaterial({ map: this.backTexture, ...decalMatOptions })
            );
            this.backDecalMesh.position.set(0, -0.20, -0.175);
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'cap') {
            // 6-Panel Structured Crown
            const crownGeo = new THREE.SphereGeometry(0.72, 42, 28, 0, Math.PI * 2, 0, Math.PI * 0.52);
            crownGeo.scale(1.0, 0.96, 1.06);
            const crown = new THREE.Mesh(crownGeo, mat);
            crown.position.set(0, -0.04, 0);
            this.garmentGroup.add(crown);

            // Top Button
            const btn = new THREE.Mesh(new THREE.SphereGeometry(0.065, 16, 16), accentMat);
            btn.scale.y = 0.55;
            btn.position.set(0, 0.65, 0);
            this.garmentGroup.add(btn);

            // Extruded Curved Baseball Visor
            const brimShape = new THREE.Shape();
            brimShape.moveTo(-0.56, 0.12);
            brimShape.quadraticCurveTo(0, 0.28, 0.56, 0.12);
            brimShape.quadraticCurveTo(0.64, 0.88, 0, 1.02);
            brimShape.quadraticCurveTo(-0.64, 0.88, -0.56, 0.12);
            const brimGeo = new THREE.ExtrudeGeometry(brimShape, { depth: 0.032, bevelEnabled: true, bevelThickness: 0.012, bevelSize: 0.012, bevelSegments: 3 });
            brimGeo.rotateX(Math.PI / 2);
            const bPos = brimGeo.attributes.position;
            for (let i = 0; i < bPos.count; i++) {
                const bx = bPos.getX(i);
                const bz = bPos.getZ(i);
                // Natural curved athletic visor droop at edges and downward front pitch
                const droop = -(bx * bx) * 0.22 - Math.max(0, bz - 0.15) * 0.14;
                bPos.setY(i, bPos.getY(i) + droop);
            }
            brimGeo.computeVertexNormals();
            const visor = new THREE.Mesh(brimGeo, mat);
            visor.position.set(0, -0.01, 0.22);
            this.garmentGroup.add(visor);

            // Sweatband Accent & Rear Strap
            const rim = new THREE.Mesh(new THREE.TorusGeometry(0.71, 0.028, 16, 40), accentMat);
            rim.rotation.x = Math.PI / 2;
            rim.scale.y = 1.06;
            rim.position.set(0, -0.04, 0);
            this.garmentGroup.add(rim);

            const snapStrap = new THREE.Mesh(
                new THREE.BoxGeometry(0.42, 0.06, 0.03),
                new THREE.MeshStandardMaterial({ color: 0x1e293b, roughness: 0.3 })
            );
            snapStrap.position.set(0, 0.02, -0.74);
            this.garmentGroup.add(snapStrap);

            // Curved Forehead Decal
            const capFrontGeo = this.createCurvedDecalGeometry(0.66, 0.70, 0.42, 0.26, false, 0.92);
            const cPos = capFrontGeo.attributes.position;
            for (let i = 0; i < cPos.count; i++) {
                const dy = cPos.getY(i) - 0.26;
                cPos.setZ(i, cPos.getZ(i) - dy * 0.36);
            }
            capFrontGeo.computeVertexNormals();
            this.frontDecalMesh = new THREE.Mesh(capFrontGeo, new THREE.MeshStandardMaterial({ map: this.frontTexture, ...decalMatOptions }));
            this.garmentGroup.add(this.frontDecalMesh);

            this.backDecalMesh = new THREE.Mesh(
                this.createCurvedDecalGeometry(0.60, 0.68, 0.26, 0.20, true, 0.72),
                new THREE.MeshStandardMaterial({ map: this.backTexture, ...decalMatOptions })
            );
            this.garmentGroup.add(this.backDecalMesh);
        }

        this.renderCanvases();
    }

    getFabricBumpTexture(finish) {
        const c = document.createElement('canvas');
        c.width = 128;
        c.height = 128;
        const ctx = c.getContext('2d');
        ctx.fillStyle = '#808080';
        ctx.fillRect(0, 0, 128, 128);

        if (finish === 'dryfit' || finish === 'honeycomb') {
            ctx.strokeStyle = '#B8B8B8';
            ctx.lineWidth = 2;
            for (let y = 0; y < 128; y += 12) {
                for (let x = 0; x < 128; x += 14) {
                    const ox = x + ((Math.floor(y / 12) % 2) * 7);
                    ctx.beginPath();
                    ctx.arc(ox, y, 4.5, 0, Math.PI * 2);
                    ctx.stroke();
                }
            }
        } else if (finish === 'fleece') {
            for (let i = 0; i < 1600; i++) {
                const v = 95 + Math.floor(Math.random() * 65);
                ctx.fillStyle = `rgb(${v},${v},${v})`;
                ctx.fillRect(Math.random() * 128, Math.random() * 128, 2, 2);
            }
        } else {
            ctx.fillStyle = '#929292';
            for (let y = 0; y < 128; y += 4) {
                for (let x = 0; x < 128; x += 4) {
                    if ((x + y) % 8 === 0) ctx.fillRect(x, y, 2, 2);
                }
            }
        }

        const tex = new THREE.CanvasTexture(c);
        tex.wrapS = THREE.RepeatWrapping;
        tex.wrapT = THREE.RepeatWrapping;
        tex.repeat.set(8, 8);
        return tex;
    }

    updateSurfaceTexture() {
        if (!this.garmentMaterial) return;
        const { colorMode, primaryColor, secondaryColor, gradientAngle, pattern, accentColor } = this.surfaceState;
        const canvas = document.createElement('canvas');
        canvas.width = 1024;
        canvas.height = 1024;
        const ctx = canvas.getContext('2d');

        if (colorMode === 'gradient' && secondaryColor) {
            let grad;
            if (gradientAngle === 'horizontal') grad = ctx.createLinearGradient(0, 0, 1024, 0);
            else if (gradientAngle === 'vertical') grad = ctx.createLinearGradient(0, 1024, 0, 0);
            else if (gradientAngle === 'radial') grad = ctx.createRadialGradient(512, 540, 60, 512, 512, 680);
            else grad = ctx.createLinearGradient(0, 1024, 1024, 0);
            grad.addColorStop(0, primaryColor);
            grad.addColorStop(1, secondaryColor);
            ctx.fillStyle = grad;
        } else {
            ctx.fillStyle = primaryColor;
        }
        ctx.fillRect(0, 0, 1024, 1024);

        this.drawSurfacePattern(ctx, pattern, accentColor);

        const tex = new THREE.CanvasTexture(canvas);
        tex.colorSpace = THREE.SRGBColorSpace;
        tex.needsUpdate = true;

        this.garmentMaterial.color.set('#FFFFFF');
        this.garmentMaterial.map = tex;
        this.garmentMaterial.needsUpdate = true;

        if (this.ribbingMaterial) {
            this.ribbingMaterial.color.set(colorMode === 'gradient' ? secondaryColor : primaryColor);
        }
        if (this.accentMaterial) {
            this.accentMaterial.color.set(accentColor);
        }
        if (this.collarMaterial) {
            this.collarMaterial.color.set(this.surfaceState.collarColor || accentColor);
        }
    }

    drawSurfacePattern(ctx, pat, acc) {
        if (!pat || pat === 'solid') return;
        ctx.save();
        if (pat === 'diagonal_slash') {
            ctx.strokeStyle = acc;
            ctx.lineWidth = 44;
            ctx.globalAlpha = 0.88;
            ctx.beginPath(); ctx.moveTo(120, 220); ctx.lineTo(900, 820); ctx.stroke();
            ctx.lineWidth = 18;
            ctx.globalAlpha = 0.65;
            ctx.beginPath(); ctx.moveTo(150, 110); ctx.lineTo(910, 690); ctx.stroke();
        } else if (pat === 'cyber_stripes') {
            ctx.strokeStyle = acc;
            ctx.lineWidth = 64;
            ctx.globalAlpha = 0.55;
            ctx.beginPath(); ctx.moveTo(140, 960); ctx.lineTo(740, 40); ctx.stroke();
            ctx.lineWidth = 24;
            ctx.beginPath(); ctx.moveTo(260, 990); ctx.lineTo(860, 60); ctx.stroke();
        } else if (pat === 'polygonal_web') {
            const tile = 130;
            ctx.strokeStyle = acc;
            ctx.lineWidth = 2.6;
            for (let y = 0; y < 1024; y += tile) {
                for (let x = 0; x < 1024; x += tile) {
                    const u = tile / 90;
                    ctx.globalAlpha = 0.42;
                    ctx.beginPath();
                    ctx.moveTo(x, y + 20 * u); ctx.lineTo(x + 35 * u, y + 5 * u); ctx.lineTo(x + 70 * u, y + 30 * u); ctx.lineTo(x + 90 * u, y + 15 * u);
                    ctx.moveTo(x + 15 * u, y); ctx.lineTo(x + 40 * u, y + 45 * u); ctx.lineTo(x + 10 * u, y + 85 * u);
                    ctx.moveTo(x + 40 * u, y + 45 * u); ctx.lineTo(x + 85 * u, y + 60 * u); ctx.lineTo(x + 60 * u, y + 90 * u);
                    ctx.stroke();
                }
            }
        } else if (pat === 'geometric_shards') {
            const tile = 128;
            for (let y = 0; y < 1024; y += tile) {
                for (let x = 0; x < 1024; x += tile) {
                    ctx.fillStyle = acc; ctx.globalAlpha = 0.18;
                    ctx.beginPath(); ctx.moveTo(x, y); ctx.lineTo(x + 64, y + 32); ctx.lineTo(x + 32, y + 96); ctx.closePath(); ctx.fill();
                    ctx.fillStyle = '#000000'; ctx.globalAlpha = 0.16;
                    ctx.beginPath(); ctx.moveTo(x + 64, y + 32); ctx.lineTo(x + 128, y); ctx.lineTo(x + 128, y + 72); ctx.closePath(); ctx.fill();
                }
            }
        } else if (pat === 'hex_mesh') {
            ctx.strokeStyle = acc; ctx.lineWidth = 2.2; ctx.globalAlpha = 0.45;
            const sx = 46, sy = 40;
            for (let r = 0; r < 28; r++) {
                for (let c = 0; c < 24; c++) {
                    const hx = c * sx + ((r % 2) * (sx / 2));
                    const hy = r * sy;
                    ctx.beginPath();
                    ctx.moveTo(hx, hy - 18); ctx.lineTo(hx + 16, hy - 9); ctx.lineTo(hx + 16, hy + 9);
                    ctx.lineTo(hx, hy + 18); ctx.lineTo(hx - 16, hy + 9); ctx.lineTo(hx - 16, hy - 9);
                    ctx.closePath(); ctx.stroke();
                }
            }
        } else if (pat === 'circuit') {
            const tile = 140;
            ctx.strokeStyle = acc; ctx.lineWidth = 3; ctx.globalAlpha = 0.48;
            for (let y = 0; y < 1024; y += tile) {
                for (let x = 0; x < 1024; x += tile) {
                    ctx.beginPath();
                    ctx.moveTo(x, y + 35); ctx.lineTo(x + 45, y + 35); ctx.lineTo(x + 68, y + 58); ctx.lineTo(x + 115, y + 58);
                    ctx.moveTo(x + 25, y + 110); ctx.lineTo(x + 75, y + 110); ctx.lineTo(x + 98, y + 86); ctx.lineTo(x + 140, y + 86);
                    ctx.stroke();
                }
            }
        } else if (pat === 'camo_splash') {
            const tile = 160;
            for (let y = 0; y < 1024; y += tile) {
                for (let x = 0; x < 1024; x += tile) {
                    ctx.fillStyle = acc; ctx.globalAlpha = 0.28;
                    ctx.beginPath(); ctx.ellipse(x + 48, y + 54, 34, 22, 0.4, 0, Math.PI * 2); ctx.fill();
                    ctx.fillStyle = '#000000'; ctx.globalAlpha = 0.26;
                    ctx.beginPath(); ctx.ellipse(x + 118, y + 110, 38, 24, -0.5, 0, Math.PI * 2); ctx.fill();
                }
            }
        } else if (pat === 'halftone_v') {
            ctx.fillStyle = acc; ctx.globalAlpha = 0.34;
            ctx.beginPath();
            ctx.moveTo(180, 740); ctx.lineTo(512, 460); ctx.lineTo(844, 740);
            ctx.lineTo(844, 620); ctx.lineTo(512, 340); ctx.lineTo(180, 620);
            ctx.closePath(); ctx.fill();
        } else if (pat === 'side_panels') {
            ctx.fillStyle = acc; ctx.globalAlpha = 0.85;
            ctx.fillRect(0, 0, 120, 1024);
            ctx.fillRect(904, 0, 120, 1024);
        } else if (pat === 'varsity_split') {
            ctx.fillStyle = acc; ctx.globalAlpha = 0.55;
            ctx.fillRect(512, 0, 512, 1024);
        } else if (pat === 'chevron_rise') {
            ctx.strokeStyle = acc; ctx.lineWidth = 22; ctx.globalAlpha = 0.78;
            for (const oy of [360, 520, 680]) {
                ctx.beginPath(); ctx.moveTo(220, oy - 70); ctx.lineTo(512, oy + 70); ctx.lineTo(804, oy - 70); ctx.stroke();
            }
        } else if (pat === 'retro_hoops') {
            ctx.fillStyle = acc; ctx.globalAlpha = 0.85;
            ctx.fillRect(0, 460, 1024, 52);
            ctx.globalAlpha = 0.45;
            ctx.fillRect(0, 535, 1024, 20);
        } else if (pat === 'minimal_crest') {
            ctx.strokeStyle = acc; ctx.lineWidth = 5; ctx.globalAlpha = 0.48;
            ctx.setLineDash([18, 12]);
            ctx.strokeRect(180, 160, 664, 704);
        }
        ctx.restore();
    }

    setProductColor(hex) {
        if (!hex) return;
        this.surfaceState.colorMode = 'solid';
        this.surfaceState.primaryColor = hex;
        this.updateSurfaceTexture();
        this.pushHistory();
    }

    setProductGradient(c1, c2, angle = 'diagonal') {
        if (!c1 || !c2) return;
        this.surfaceState.colorMode = 'gradient';
        this.surfaceState.primaryColor = c1;
        this.surfaceState.secondaryColor = c2;
        this.surfaceState.gradientAngle = angle;
        this.updateSurfaceTexture();
    }

    setSurfaceStyle(opts = {}) {
        Object.assign(this.surfaceState, opts);
        this.updateSurfaceTexture();
        this.pushHistory();
    }

    setAccentColor(hex) {
        if (!hex) return;
        this.surfaceState.accentColor = hex;
        this.updateSurfaceTexture();
    }

    setProductType(type) {
        this.buildModel(type);
        if (type === 'cap') {
            this.setView('hero', 2.75);
        } else if (type === 'bag' || type === 'tote') {
            this.setView('hero', 3.55);
        } else {
            this.setView('front', 4.15);
        }
    }

    setMaterialFinish(finish) {
        const bumpTex = this.getFabricBumpTexture(finish);
        this.garmentMaterial.bumpMap = bumpTex;
        this.garmentMaterial.needsUpdate = true;

        if (finish === 'fleece') {
            this.garmentMaterial.roughness = 0.84;
            this.garmentMaterial.metalness = 0.03;
            this.garmentMaterial.bumpScale = 0.022;
        } else if (finish === 'dryfit' || finish === 'honeycomb') {
            this.garmentMaterial.roughness = 0.42;
            this.garmentMaterial.metalness = 0.16;
            this.garmentMaterial.bumpScale = 0.018;
        } else {
            this.garmentMaterial.roughness = 0.62;
            this.garmentMaterial.metalness = 0.06;
            this.garmentMaterial.bumpScale = 0.012;
        }
    }

    setAutoRotate(enabled) {
        this.autoRotate = !!enabled;
        if (this.controls) {
            this.controls.autoRotate = this.autoRotate;
        }
    }

    setLightingMode(mode) {
        if (!this.lights) return;
        if (mode === 'daylight') {
            this.lights.ambient.intensity = 1.6;
            this.lights.key.color.setHex(0xffffff);
            this.lights.key.intensity = 2.3;
            this.lights.rimLeft.color.setHex(0xe2e8f0);
            this.lights.rimLeft.intensity = 1.2;
            this.lights.rimRight.color.setHex(0xf8fafc);
            this.lights.rimRight.intensity = 1.2;
            if (this.pedestalRing) this.pedestalRing.material.color.setHex(0x94a3b8);
        } else if (mode === 'neon') {
            this.lights.ambient.intensity = 1.05;
            this.lights.key.color.setHex(0xf0f9ff);
            this.lights.key.intensity = 1.85;
            this.lights.rimLeft.color.setHex(0xa855f7);
            this.lights.rimLeft.intensity = 3.1;
            this.lights.rimRight.color.setHex(0x06b6d4);
            this.lights.rimRight.intensity = 3.1;
            if (this.pedestalRing) this.pedestalRing.material.color.setHex(0xa855f7);
        } else {
            this.lights.ambient.intensity = 1.35;
            this.lights.key.color.setHex(0xffffff);
            this.lights.key.intensity = 2.25;
            this.lights.rimLeft.color.setHex(0x818cf8);
            this.lights.rimLeft.intensity = 2.2;
            this.lights.rimRight.color.setHex(0x38bdf8);
            this.lights.rimRight.intensity = 2.2;
            if (this.pedestalRing) this.pedestalRing.material.color.setHex(0x38bdf8);
        }
    }

    setView(view, distOverride = null) {
        this.currentView = view;
        const d = distOverride || (this.options.productType === 'cap' ? 2.75 : (this.options.productType === 'bag' || this.options.productType === 'tote' ? 3.55 : 4.15));
        let pos = new THREE.Vector3(0, 0.1, d);
        if (view === 'back') pos = new THREE.Vector3(0, 0.1, -d);
        else if (view === 'left' || view === 'left_sleeve') pos = new THREE.Vector3(-d * 0.92, 0.25, d * 0.25);
        else if (view === 'right' || view === 'right_sleeve') pos = new THREE.Vector3(d * 0.92, 0.25, d * 0.25);
        else if (view === 'hero') pos = new THREE.Vector3(d * 0.32, 0.22, d * 0.94);

        this.cameraTransition = { pos, target: new THREE.Vector3(0, 0, 0) };
        if (view === 'front' || view === 'back' || view === 'left_sleeve' || view === 'right_sleeve') {
            this.currentSide = view;
        }
    }

    spinTo(side = 'front') {
        this.setView(side);
    }

    resetAngle() {
        this.setView('hero');
    }

    setArtwork(imageSrc, side = 'front') {
        if (!this.layers[side]) side = 'front';
        if (!imageSrc) {
            this.layers[side].image = null;
            this.renderCanvases();
            this.pushHistory();
            return;
        }

        const img = new Image();
        if (!imageSrc.startsWith('data:') && !imageSrc.startsWith('blob:') && !imageSrc.startsWith('/')) {
            img.crossOrigin = 'anonymous';
        }
        img.onload = () => {
            this.layers[side].image = img;
            this.renderCanvases();
            this.pushHistory();
        };
        img.onerror = (err) => console.error('Failed to load artwork image into customizer:', err);
        img.src = imageSrc;
    }

    clearArtwork(side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].image = null;
        this.renderCanvases();
        this.pushHistory();
    }

    setText(text, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].text = text || '';
        this.renderCanvases();
        this.pushHistory();
    }

    clearText(side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].text = '';
        this.renderCanvases();
        this.pushHistory();
    }

    setTextColor(color, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].textColor = color;
        this.renderCanvases();
    }

    setFontFamily(font, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].fontFamily = font;
        this.renderCanvases();
    }

    setFontSize(size, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].fontSize = parseInt(size, 10) || 72;
        this.renderCanvases();
    }

    setTextPosition(position, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].textPosition = position;
        this.renderCanvases();
    }

    setArtworkScale(scale, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].scale = parseFloat(scale);
        this.renderCanvases();
    }

    setArtworkY(yOffset, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].y = parseFloat(yOffset);
        this.renderCanvases();
    }

    setArtworkX(xOffset, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].x = parseFloat(xOffset);
        this.renderCanvases();
    }

    setArtworkRotation(deg, side = 'front') {
        if (!this.layers[side]) return;
        this.layers[side].rotation = parseFloat(deg) || 0;
        this.renderCanvases();
    }

    renderCanvases() {
        for (const side of ['front', 'back', 'left_sleeve', 'right_sleeve']) {
            this.renderSideCanvas(side, this.decalContexts[side], this.decalTextures[side], this.decalCanvases[side].width);
        }
    }

    renderSideCanvas(side, ctx, texture, dim = 1024) {
        if (!ctx || !texture) return;
        ctx.clearRect(0, 0, dim, dim);
        const layer = this.layers[side];
        if (!layer) return;

        const ratio = dim / 1024;
        const centerY = (dim / 2) - (layer.y * 340 * ratio);
        const centerX = (dim / 2) + (layer.x * 340 * ratio);

        if (layer.image && layer.image.complete && layer.image.naturalWidth !== 0) {
            const scale = (layer.scale !== undefined && layer.scale !== null) ? layer.scale : 0.72;
            const maxDim = dim * 0.88 * scale;
            const aspect = layer.image.naturalWidth / layer.image.naturalHeight;
            let drawW = maxDim;
            let drawH = maxDim;
            if (aspect > 1) drawH = maxDim / aspect;
            else drawW = maxDim * aspect;

            ctx.save();
            ctx.translate(centerX, centerY);
            if (layer.rotation) ctx.rotate((layer.rotation * Math.PI) / 180);
            ctx.drawImage(layer.image, -drawW / 2, -drawH / 2, drawW, drawH);
            ctx.restore();
        }

        if (layer.text && layer.text.trim().length > 0) {
            ctx.save();
            const fontSize = Math.round((layer.fontSize || 72) * ratio);
            ctx.font = `900 ${fontSize}px ${layer.fontFamily || "'Space Grotesk', sans-serif"}`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';

            let textY = centerY;
            if (layer.image) {
                const offset = (310 * layer.scale * ratio) + (fontSize * 0.65);
                if (layer.textPosition === 'above') textY = centerY - offset;
                else if (layer.textPosition === 'center') textY = centerY;
                else textY = centerY + offset;
            }
            textY = Math.max(60 * ratio, Math.min(dim - 60 * ratio, textY));

            ctx.lineJoin = 'round';
            ctx.lineWidth = Math.max(4, fontSize * 0.12);
            ctx.strokeStyle = 'rgba(0, 0, 0, 0.88)';
            ctx.strokeText(layer.text.toUpperCase(), centerX, textY);

            ctx.fillStyle = layer.textColor || '#FFFFFF';
            ctx.shadowColor = 'rgba(0, 0, 0, 0.6)';
            ctx.shadowBlur = 12 * ratio;
            ctx.fillText(layer.text.toUpperCase(), centerX, textY);
            ctx.restore();
        }

        texture.needsUpdate = true;
    }

    applyTheme(themeKey, side = 'front') {
        const theme = READY_THEMES[themeKey];
        if (!theme) return;

        this.surfaceState.colorMode = theme.secondaryColor ? 'gradient' : 'solid';
        this.surfaceState.primaryColor = theme.color;
        this.surfaceState.secondaryColor = theme.secondaryColor || theme.color;
        this.surfaceState.pattern = theme.pattern || 'solid';
        this.surfaceState.accentColor = theme.accentColor || '#06B6D4';
        this.updateSurfaceTexture();

        const targetSide = (side === 'left_sleeve' || side === 'right_sleeve') ? 'front' : side;
        const layer = this.layers[targetSide];
        layer.text = theme.defaultText;
        layer.textColor = theme.textColor;
        layer.fontFamily = theme.fontFamily;
        layer.fontSize = theme.fontSize;
        layer.textPosition = theme.textPosition;
        layer.scale = theme.scale;
        layer.y = theme.y;

        this.setArtwork(theme.graphicSvg, targetSide);
    }

    pushHistory() {
        const snapLayer = (l) => ({ ...l, image: undefined, imageSrc: l.image?.src || null });
        const state = JSON.stringify({
            surface: { ...this.surfaceState },
            layers: {
                front: snapLayer(this.layers.front),
                back: snapLayer(this.layers.back),
                left_sleeve: snapLayer(this.layers.left_sleeve),
                right_sleeve: snapLayer(this.layers.right_sleeve),
            }
        });
        this.history = this.history.slice(0, this.historyIndex + 1);
        this.history.push(state);
        if (this.history.length > 25) {
            this.history.shift();
        } else {
            this.historyIndex++;
        }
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
        if (state.surface) {
            Object.assign(this.surfaceState, state.surface);
            this.updateSurfaceTexture();
        }
        for (const side of ['front', 'back', 'left_sleeve', 'right_sleeve']) {
            const sLayer = state.layers?.[side];
            if (!sLayer) continue;
            Object.assign(this.layers[side], sLayer);
            if (sLayer.imageSrc) {
                const img = new Image();
                img.onload = () => { this.layers[side].image = img; this.renderCanvases(); };
                img.src = sLayer.imageSrc;
            } else {
                this.layers[side].image = null;
            }
        }
        this.renderCanvases();
        if (typeof this.options.onStateChange === 'function') {
            this.options.onStateChange(this.surfaceState, this.layers);
        }
    }

    getSideDataUrl(side = 'front') {
        const c = this.decalCanvases[side];
        if (!c) return null;
        const l = this.layers[side];
        if (!l?.image && (!l?.text || !l.text.trim())) return null;
        return c.toDataURL('image/png');
    }

    getExportData() {
        const serializeLayer = (side) => ({
            text: this.layers[side].text,
            textColor: this.layers[side].textColor,
            fontFamily: this.layers[side].fontFamily,
            fontSize: this.layers[side].fontSize,
            textPosition: this.layers[side].textPosition,
            scale: this.layers[side].scale,
            x: this.layers[side].x,
            y: this.layers[side].y,
            rotation: this.layers[side].rotation,
            image_url: this.layers[side].image?.src || null,
        });

        return {
            productType: this.options.productType,
            garmentColor: this.surfaceState.primaryColor,
            color_mode: this.surfaceState.colorMode,
            product_color: this.surfaceState.primaryColor,
            product_color_secondary: this.surfaceState.secondaryColor,
            gradient_angle: this.surfaceState.gradientAngle,
            jersey_pattern: this.surfaceState.pattern,
            jersey_accent_color: this.surfaceState.accentColor,
            cuff_color: this.surfaceState.cuffColor,
            collar_color: this.surfaceState.collarColor,
            collar_style: this.surfaceState.collarStyle,
            layers: {
                front: serializeLayer('front'),
                back: serializeLayer('back'),
                left_sleeve: serializeLayer('left_sleeve'),
                right_sleeve: serializeLayer('right_sleeve'),
            },
            preview_front_layer: this.getSideDataUrl('front'),
            preview_back_layer: this.getSideDataUrl('back'),
            preview_left_sleeve_layer: this.getSideDataUrl('left_sleeve'),
            preview_right_sleeve_layer: this.getSideDataUrl('right_sleeve'),
            snapshot: this.getSnapshotDataUrl(),
        };
    }

    getSnapshotDataUrl() {
        this.renderer.render(this.scene, this.camera);
        return this.renderer.domElement.toDataURL('image/png');
    }

    animate() {
        if (this.disposed) return;
        this.animationFrameId = requestAnimationFrame(this.animate);

        if (this.cameraTransition && this.controls) {
            this.camera.position.lerp(this.cameraTransition.pos, 0.11);
            this.controls.target.lerp(this.cameraTransition.target, 0.11);
            if (this.camera.position.distanceTo(this.cameraTransition.pos) < 0.02) {
                this.cameraTransition = null;
            }
        }

        if (this.controls) {
            this.controls.update();
        }
        if (this.renderer && this.scene && this.camera) {
            this.renderer.render(this.scene, this.camera);
        }
    }

    destroy() {
        this.disposed = true;
        if (this.animationFrameId) cancelAnimationFrame(this.animationFrameId);
        if (this.resizeObserver) this.resizeObserver.disconnect();
        if (this.controls) this.controls.dispose();
        window.removeEventListener('resize', this.onWindowResize);
    }
}
