import * as THREE from 'three';

// 6 Curated Campus Ready Theme Designs with High-Res Vector SVG Graphics
export const READY_THEMES = {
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
                <text x="400" y="630" font-family="'Times New Roman', serif" font-size="34" font-weight="bold" fill="url(#goldGrad)" text-anchor="middle" letter-spacing="8">EST. 1921 &bull; VERITAS</text>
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
                scale: 0.65,
                x: 0,
                y: 0.05,
                rotation: 0,
            },
            back: {
                image: null,
                text: '',
                textColor: '#38BDF8',
                fontFamily: "'Space Grotesk', sans-serif",
                fontSize: 72,
                textPosition: 'below',
                scale: 0.65,
                x: 0,
                y: 0.05,
                rotation: 0,
            }
        };

        this.history = [];
        this.historyIndex = -1;

        this.init();
    }

    init() {
        // Scene, Camera, Renderer
        this.scene = new THREE.Scene();
        this.camera = new THREE.PerspectiveCamera(40, this.container.clientWidth / this.container.clientHeight, 0.1, 1000);
        this.camera.position.set(0, 0, 4.2);

        this.renderer = new THREE.WebGLRenderer({
            antialias: true,
            alpha: true,
            preserveDrawingBuffer: true,
        });
        this.renderer.setSize(this.container.clientWidth, this.container.clientHeight);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.15;
        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // Studio Lighting Setup
        const ambient = new THREE.AmbientLight(0xffffff, 0.95);
        this.scene.add(ambient);

        const keyLight = new THREE.DirectionalLight(0xffffff, 1.8);
        keyLight.position.set(4, 6, 4);
        this.scene.add(keyLight);

        const fillLight = new THREE.DirectionalLight(0xffffff, 1.1);
        fillLight.position.set(-4, -2, -3);
        this.scene.add(fillLight);

        const accentViolet = new THREE.PointLight(0x7C3AED, 2.0, 8);
        accentViolet.position.set(-3, 2, 2.5);
        this.scene.add(accentViolet);

        const accentCyan = new THREE.PointLight(0x06B6D4, 1.5, 8);
        accentCyan.position.set(3, -1, 2.5);
        this.scene.add(accentCyan);

        // Garment Group
        this.garmentGroup = new THREE.Group();
        this.scene.add(this.garmentGroup);

        // Garment Material
        this.garmentMaterial = new THREE.MeshStandardMaterial({
            color: new THREE.Color(this.options.defaultColor),
            roughness: 0.68,
            metalness: 0.08,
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

        // Window resize
        window.addEventListener('resize', () => {
            if (!this.container) return;
            this.camera.aspect = this.container.clientWidth / this.container.clientHeight;
            this.camera.updateProjectionMatrix();
            this.renderer.setSize(this.container.clientWidth, this.container.clientHeight);
        });
    }

    buildModel(type) {
        // Clear existing mesh children
        while (this.garmentGroup.children.length > 0) {
            this.garmentGroup.remove(this.garmentGroup.children[0]);
        }

        const mat = this.garmentMaterial;

        // Shared decal material options to eliminate z-fighting and occlusion
        const decalMatOptions = {
            transparent: true,
            roughness: 0.75,
            metalness: 0.05,
            depthTest: true,
            depthWrite: false,
            polygonOffset: true,
            polygonOffsetFactor: -3,
            polygonOffsetUnits: -3,
            side: THREE.DoubleSide
        };

        if (type === 'hoodie') {
            // Torso (Scaled by x: 1.15, z: 0.68)
            const torsoGeo = new THREE.CylinderGeometry(0.78, 0.72, 1.7, 32);
            torsoGeo.scale(1.15, 1.0, 0.68);
            const torso = new THREE.Mesh(torsoGeo, mat);
            torso.position.y = -0.15;
            this.garmentGroup.add(torso);

            // Hood
            const hoodGeo = new THREE.SphereGeometry(0.55, 32, 24, 0, Math.PI * 2, 0, Math.PI * 0.75);
            const hood = new THREE.Mesh(hoodGeo, mat);
            hood.position.set(0, 0.85, -0.15);
            hood.rotation.x = 0.2;
            this.garmentGroup.add(hood);

            // Sleeves
            const sleeveGeo = new THREE.CylinderGeometry(0.24, 0.19, 1.35, 24);
            const leftSleeve = new THREE.Mesh(sleeveGeo, mat);
            leftSleeve.position.set(-0.95, 0.2, 0);
            leftSleeve.rotation.z = 0.42;
            this.garmentGroup.add(leftSleeve);

            const rightSleeve = new THREE.Mesh(sleeveGeo, mat);
            rightSleeve.position.set(0.95, 0.2, 0);
            rightSleeve.rotation.z = -0.42;
            this.garmentGroup.add(rightSleeve);

            // Pocket
            const pocketGeo = new THREE.BoxGeometry(0.72, 0.38, 0.1);
            const pocket = new THREE.Mesh(pocketGeo, mat);
            pocket.position.set(0, -0.45, 0.45);
            this.garmentGroup.add(pocket);

            // Front Decal Mesh - Positioned on chest comfortably in front of torso (z = 0.54 > 0.517)
            const frontDecalGeo = new THREE.PlaneGeometry(0.74, 0.74);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, 0.14, 0.535);
            this.garmentGroup.add(this.frontDecalMesh);

            // Back Decal Mesh - Positioned on back (z = -0.535)
            const backDecalGeo = new THREE.PlaneGeometry(0.76, 0.76);
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, new THREE.MeshStandardMaterial({
                map: this.backTexture,
                ...decalMatOptions
            }));
            this.backDecalMesh.position.set(0, 0.16, -0.535);
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'tshirt' || type === 'jersey') {
            // Torso (Scaled by x: 1.12, z: 0.65)
            const torsoGeo = new THREE.CylinderGeometry(0.72, 0.68, 1.6, 32);
            torsoGeo.scale(1.12, 1.0, 0.65);
            const torso = new THREE.Mesh(torsoGeo, mat);
            torso.position.y = -0.15;
            this.garmentGroup.add(torso);

            // Collar Ribbing
            const collarGeo = new THREE.TorusGeometry(0.32, 0.04, 16, 32);
            collarGeo.rotateX(Math.PI / 2);
            const collar = new THREE.Mesh(collarGeo, mat);
            collar.position.set(0, 0.68, 0);
            this.garmentGroup.add(collar);

            // Short Sleeves
            const sleeveGeo = new THREE.CylinderGeometry(0.24, 0.22, 0.65, 24);
            const leftSleeve = new THREE.Mesh(sleeveGeo, mat);
            leftSleeve.position.set(-0.85, 0.45, 0);
            leftSleeve.rotation.z = 0.65;
            this.garmentGroup.add(leftSleeve);

            const rightSleeve = new THREE.Mesh(sleeveGeo, mat);
            rightSleeve.position.set(0.85, 0.45, 0);
            rightSleeve.rotation.z = -0.65;
            this.garmentGroup.add(rightSleeve);

            // Front Decal
            const frontDecalGeo = new THREE.PlaneGeometry(0.76, 0.76);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, 0.08, 0.48);
            this.garmentGroup.add(this.frontDecalMesh);

            // Back Decal
            const backDecalGeo = new THREE.PlaneGeometry(0.78, 0.78);
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, new THREE.MeshStandardMaterial({
                map: this.backTexture,
                ...decalMatOptions
            }));
            this.backDecalMesh.position.set(0, 0.12, -0.48);
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'cap') {
            // Crown
            const crownGeo = new THREE.SphereGeometry(0.65, 32, 24, 0, Math.PI * 2, 0, Math.PI * 0.5);
            const crown = new THREE.Mesh(crownGeo, mat);
            crown.position.set(0, 0.1, 0);
            this.garmentGroup.add(crown);

            // Visor / Brim
            const visorGeo = new THREE.CylinderGeometry(0.75, 0.75, 0.04, 32, 1, false, 0, Math.PI * 0.65);
            visorGeo.rotateX(0.15);
            const visor = new THREE.Mesh(visorGeo, mat);
            visor.position.set(0, 0.08, 0.42);
            this.garmentGroup.add(visor);

            // Front Logo Decal
            const frontDecalGeo = new THREE.PlaneGeometry(0.52, 0.38);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, 0.32, 0.65);
            this.garmentGroup.add(this.frontDecalMesh);

        } else if (type === 'tote') {
            // Tote Bag Body
            const bagGeo = new THREE.BoxGeometry(1.2, 1.4, 0.28);
            const bag = new THREE.Mesh(bagGeo, mat);
            bag.position.y = -0.1;
            this.garmentGroup.add(bag);

            // Handles
            const handleGeo = new THREE.TorusGeometry(0.38, 0.035, 16, 32, Math.PI);
            const handle1 = new THREE.Mesh(handleGeo, mat);
            handle1.position.set(0, 0.6, 0.12);
            this.garmentGroup.add(handle1);

            const handle2 = new THREE.Mesh(handleGeo, mat);
            handle2.position.set(0, 0.6, -0.12);
            this.garmentGroup.add(handle2);

            // Decal
            const frontDecalGeo = new THREE.PlaneGeometry(0.80, 0.80);
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, new THREE.MeshStandardMaterial({
                map: this.frontTexture,
                ...decalMatOptions
            }));
            this.frontDecalMesh.position.set(0, -0.05, 0.16);
            this.garmentGroup.add(this.frontDecalMesh);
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
        this.garmentMaterial.color.set(hex);
        this.pushHistory();
    }

    setProductType(type) {
        this.options.productType = type;
        this.buildModel(type);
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
            const maxDimension = 680 * layer.scale;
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
            // Drop shadow for natural fabric depth
            ctx.shadowColor = 'rgba(0, 0, 0, 0.45)';
            ctx.shadowBlur = 16;
            ctx.shadowOffsetY = 6;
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
        requestAnimationFrame(this.animate);

        // Smooth rotation damping
        this.garmentGroup.rotation.y += (this.targetRotY - this.garmentGroup.rotation.y) * 0.08;
        this.garmentGroup.rotation.x += (this.targetRotX - this.garmentGroup.rotation.x) * 0.08;

        this.renderer.render(this.scene, this.camera);
    }
}
