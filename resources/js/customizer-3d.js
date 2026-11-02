import * as THREE from 'three';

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
                fontFamily: 'sans-serif',
                scale: 0.65,
                x: 0,
                y: 0.08,
                rotation: 0,
            },
            back: {
                image: null,
                text: '',
                textColor: '#38BDF8',
                fontFamily: 'monospace',
                scale: 0.65,
                x: 0,
                y: 0.15,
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
            preserveDrawingBuffer: true, // Needed for screenshot exports
        });
        this.renderer.setSize(this.container.clientWidth, this.container.clientHeight);
        this.renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
        this.renderer.toneMapping = THREE.ACESFilmicToneMapping;
        this.renderer.toneMappingExposure = 1.15;
        this.container.innerHTML = '';
        this.container.appendChild(this.renderer.domElement);

        // Lighting Setup
        const ambient = new THREE.AmbientLight(0xffffff, 0.85);
        this.scene.add(ambient);

        const keyLight = new THREE.DirectionalLight(0xffffff, 1.6);
        keyLight.position.set(4, 6, 4);
        this.scene.add(keyLight);

        const fillLight = new THREE.DirectionalLight(0xffffff, 0.9);
        fillLight.position.set(-4, -2, -3);
        this.scene.add(fillLight);

        const accentViolet = new THREE.PointLight(0x7C3AED, 2.5, 8);
        accentViolet.position.set(-3, 2, 2);
        this.scene.add(accentViolet);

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

        this.backCanvas = document.createElement('canvas');
        this.backCanvas.width = 1024;
        this.backCanvas.height = 1024;
        this.backCtx = this.backCanvas.getContext('2d');
        this.backTexture = new THREE.CanvasTexture(this.backCanvas);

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

        if (type === 'hoodie') {
            // Torso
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
            const pocketGeo = new THREE.BoxGeometry(0.72, 0.42, 0.1);
            const pocket = new THREE.Mesh(pocketGeo, mat);
            pocket.position.set(0, -0.4, 0.45);
            this.garmentGroup.add(pocket);

            // Front Decal Mesh
            const frontDecalGeo = new THREE.PlaneGeometry(0.72, 0.72);
            const frontDecalMat = new THREE.MeshBasicMaterial({ map: this.frontTexture, transparent: true });
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, frontDecalMat);
            this.frontDecalMesh.position.set(0, 0.12, 0.48);
            this.garmentGroup.add(this.frontDecalMesh);

            // Back Decal Mesh
            const backDecalGeo = new THREE.PlaneGeometry(0.75, 0.75);
            const backDecalMat = new THREE.MeshBasicMaterial({ map: this.backTexture, transparent: true });
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, backDecalMat);
            this.backDecalMesh.position.set(0, 0.15, -0.48);
            this.backDecalMesh.rotation.y = Math.PI;
            this.garmentGroup.add(this.backDecalMesh);

        } else if (type === 'tshirt' || type === 'jersey') {
            // Torso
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
            const frontDecalGeo = new THREE.PlaneGeometry(0.74, 0.74);
            const frontDecalMat = new THREE.MeshBasicMaterial({ map: this.frontTexture, transparent: true });
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, frontDecalMat);
            this.frontDecalMesh.position.set(0, 0.05, 0.45);
            this.garmentGroup.add(this.frontDecalMesh);

            // Back Decal
            const backDecalGeo = new THREE.PlaneGeometry(0.76, 0.76);
            const backDecalMat = new THREE.MeshBasicMaterial({ map: this.backTexture, transparent: true });
            this.backDecalMesh = new THREE.Mesh(backDecalGeo, backDecalMat);
            this.backDecalMesh.position.set(0, 0.1, -0.45);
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
            const frontDecalGeo = new THREE.PlaneGeometry(0.5, 0.35);
            const frontDecalMat = new THREE.MeshBasicMaterial({ map: this.frontTexture, transparent: true });
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, frontDecalMat);
            this.frontDecalMesh.position.set(0, 0.35, 0.62);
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
            const frontDecalGeo = new THREE.PlaneGeometry(0.78, 0.78);
            const frontDecalMat = new THREE.MeshBasicMaterial({ map: this.frontTexture, transparent: true });
            this.frontDecalMesh = new THREE.Mesh(frontDecalGeo, frontDecalMat);
            this.frontDecalMesh.position.set(0, -0.05, 0.15);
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

    setMaterialFinish(finish) {
        if (finish === 'fleece') {
            this.garmentMaterial.roughness = 0.85;
            this.garmentMaterial.metalness = 0.05;
        } else if (finish === 'dryfit') {
            this.garmentMaterial.roughness = 0.45;
            this.garmentMaterial.metalness = 0.22;
        } else {
            // standard cotton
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
        const img = new Image();
        img.crossOrigin = 'anonymous';
        img.onload = () => {
            this.layers[side].image = img;
            this.renderCanvases();
            this.pushHistory();
        };
        img.src = imageSrc;
    }

    setText(text, side = 'front') {
        this.layers[side].text = text;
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

    setArtworkScale(scale, side = 'front') {
        this.layers[side].scale = parseFloat(scale);
        this.renderCanvases();
    }

    setArtworkY(yOffset, side = 'front') {
        this.layers[side].y = parseFloat(yOffset);
        this.renderCanvases();
    }

    renderCanvases() {
        this.renderSideCanvas('front', this.frontCtx, this.frontTexture);
        this.renderSideCanvas('back', this.backCtx, this.backTexture);
    }

    renderSideCanvas(side, ctx, texture) {
        ctx.clearRect(0, 0, 1024, 1024);
        const layer = this.layers[side];

        // Draw image artwork
        if (layer.image) {
            const baseSize = 750 * layer.scale;
            const drawX = 512 - (baseSize / 2) + (layer.x * 200);
            const drawY = 512 - (baseSize / 2) - (layer.y * 300);

            ctx.save();
            ctx.translate(512, 512);
            ctx.rotate((layer.rotation || 0) * Math.PI / 180);
            ctx.drawImage(layer.image, -baseSize / 2, -baseSize / 2 - (layer.y * 250), baseSize, baseSize);
            ctx.restore();
        }

        // Draw text
        if (layer.text && layer.text.trim().length > 0) {
            ctx.save();
            ctx.fillStyle = layer.textColor || '#FFFFFF';
            ctx.font = `900 56px ${layer.fontFamily || 'sans-serif'}`;
            ctx.textAlign = 'center';
            ctx.textBaseline = 'middle';
            
            // Text shadow for crisp legibility
            ctx.shadowColor = 'rgba(0,0,0,0.6)';
            ctx.shadowBlur = 10;
            ctx.shadowOffsetY = 4;

            const textY = layer.image ? 840 : 512;
            ctx.fillText(layer.text.toUpperCase(), 512, textY);
            ctx.restore();
        }

        texture.needsUpdate = true;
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
                    scale: this.layers.front.scale,
                    y: this.layers.front.y,
                    image_url: this.layers.front.image?.src || null,
                },
                back: {
                    text: this.layers.back.text,
                    textColor: this.layers.back.textColor,
                    fontFamily: this.layers.back.fontFamily,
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

