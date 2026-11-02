import * as THREE from 'three';

export function initHero3D(containerId = 'hero-3d-canvas') {
    const container = document.getElementById(containerId);
    if (!container) return;

    // Scene & Camera
    const scene = new THREE.Scene();
    const camera = new THREE.PerspectiveCamera(45, container.clientWidth / container.clientHeight, 0.1, 1000);
    camera.position.set(0, 0, 4.5);

    // Renderer
    const renderer = new THREE.WebGLRenderer({ antialias: true, alpha: true, powerPreference: 'high-performance' });
    renderer.setSize(container.clientWidth, container.clientHeight);
    renderer.setPixelRatio(Math.min(window.devicePixelRatio, 2));
    renderer.toneMapping = THREE.ACESFilmicToneMapping;
    renderer.toneMappingExposure = 1.2;
    renderer.shadowMap.enabled = true;
    container.innerHTML = '';
    container.appendChild(renderer.domElement);

    // Lights
    const ambientLight = new THREE.AmbientLight(0xffffff, 0.9);
    scene.add(ambientLight);

    const dirLight1 = new THREE.DirectionalLight(0xffffff, 1.8);
    dirLight1.position.set(5, 8, 5);
    scene.add(dirLight1);

    const neonVioletLight = new THREE.PointLight(0x7C3AED, 3.5, 12);
    neonVioletLight.position.set(-3.5, 1, 2.5);
    scene.add(neonVioletLight);

    const cyanRimLight = new THREE.PointLight(0x06B6D4, 3.0, 10);
    cyanRimLight.position.set(3, -1, -2.5);
    scene.add(cyanRimLight);

    // Group for the Garment
    const garmentGroup = new THREE.Group();
    scene.add(garmentGroup);

    // Create Procedural High-Fidelity 3D Hoodie
    const garmentMaterial = new THREE.MeshStandardMaterial({
        color: 0x0B0F17,
        roughness: 0.65,
        metalness: 0.1,
    });

    // 1. Torso
    const torsoGeo = new THREE.CylinderGeometry(0.78, 0.72, 1.7, 32);
    torsoGeo.scale(1.15, 1.0, 0.68);
    const torsoMesh = new THREE.Mesh(torsoGeo, garmentMaterial);
    torsoMesh.position.y = -0.15;
    garmentGroup.add(torsoMesh);

    // 2. Hood
    const hoodGeo = new THREE.SphereGeometry(0.55, 32, 24, 0, Math.PI * 2, 0, Math.PI * 0.75);
    const hoodMesh = new THREE.Mesh(hoodGeo, garmentMaterial);
    hoodMesh.position.set(0, 0.85, -0.15);
    hoodMesh.rotation.x = 0.2;
    garmentGroup.add(hoodMesh);

    // 3. Left Sleeve
    const sleeveGeo = new THREE.CylinderGeometry(0.24, 0.19, 1.35, 24);
    const leftSleeve = new THREE.Mesh(sleeveGeo, garmentMaterial);
    leftSleeve.position.set(-0.95, 0.2, 0);
    leftSleeve.rotation.z = 0.42;
    leftSleeve.rotation.x = 0.1;
    garmentGroup.add(leftSleeve);

    // 4. Right Sleeve
    const rightSleeve = new THREE.Mesh(sleeveGeo, garmentMaterial);
    rightSleeve.position.set(0.95, 0.2, 0);
    rightSleeve.rotation.z = -0.42;
    rightSleeve.rotation.x = 0.1;
    garmentGroup.add(rightSleeve);

    // 5. Kangaroo Pocket
    const pocketGeo = new THREE.BoxGeometry(0.75, 0.45, 0.12);
    const pocketMesh = new THREE.Mesh(pocketGeo, garmentMaterial);
    pocketMesh.position.set(0, -0.38, 0.45);
    garmentGroup.add(pocketMesh);

    // 6. Center Emblem (Dynamic Canvas Decal)
    const decalCanvas = document.createElement('canvas');
    decalCanvas.width = 512;
    decalCanvas.height = 512;
    const ctx = decalCanvas.getContext('2d');
    
    // Draw initial decal graphic
    drawDefaultDecal(ctx);

    const decalTexture = new THREE.CanvasTexture(decalCanvas);
    const decalMat = new THREE.MeshBasicMaterial({
        map: decalTexture,
        transparent: true,
        opacity: 0.95,
    });
    const decalGeo = new THREE.PlaneGeometry(0.68, 0.68);
    const decalMesh = new THREE.Mesh(decalGeo, decalMat);
    decalMesh.position.set(0, 0.12, 0.48);
    garmentGroup.add(decalMesh);

    // Floating animation & interaction state
    let targetRotationY = 0;
    let targetRotationX = 0;
    let isDragging = false;
    let prevMouseX = 0;
    let prevMouseY = 0;

    // Mouse / Touch Rotation
    container.addEventListener('mousedown', (e) => {
        isDragging = true;
        prevMouseX = e.clientX;
        prevMouseY = e.clientY;
    });

    window.addEventListener('mouseup', () => { isDragging = false; });

    window.addEventListener('mousemove', (e) => {
        if (isDragging) {
            const deltaX = e.clientX - prevMouseX;
            const deltaY = e.clientY - prevMouseY;
            targetRotationY += deltaX * 0.008;
            targetRotationX += deltaY * 0.005;
            prevMouseX = e.clientX;
            prevMouseY = e.clientY;
        } else {
            // Subtle parallax with cursor
            const rect = container.getBoundingClientRect();
            const relX = (e.clientX - rect.left) / rect.width - 0.5;
            const relY = (e.clientY - rect.top) / rect.height - 0.5;
            targetRotationY = relX * 0.45;
            targetRotationX = relY * 0.25;
        }
    });

    // Touch support for mobile devices
    container.addEventListener('touchstart', (e) => {
        if (e.touches.length === 1) {
            isDragging = true;
            prevMouseX = e.touches[0].clientX;
            prevMouseY = e.touches[0].clientY;
        }
    }, { passive: true });

    window.addEventListener('touchmove', (e) => {
        if (isDragging && e.touches.length === 1) {
            const deltaX = e.touches[0].clientX - prevMouseX;
            const deltaY = e.touches[0].clientY - prevMouseY;
            targetRotationY += deltaX * 0.008;
            targetRotationX += deltaY * 0.005;
            prevMouseX = e.touches[0].clientX;
            prevMouseY = e.touches[0].clientY;
        }
    }, { passive: true });

    window.addEventListener('touchend', () => { isDragging = false; });

    // Expose color switcher globally for hero swatches
    window.setHeroGarmentColor = (hex) => {
        garmentMaterial.color.set(hex);
    };

    // Render loop with smooth floating motion
    let clock = new THREE.Clock();

    function animate() {
        requestAnimationFrame(animate);
        const elapsedTime = clock.getElapsedTime();

        // Elegant floating hover
        garmentGroup.position.y = Math.sin(elapsedTime * 1.5) * 0.08;

        // Smooth rotation damping
        garmentGroup.rotation.y += (targetRotationY - garmentGroup.rotation.y) * 0.06;
        garmentGroup.rotation.x += (targetRotationX - garmentGroup.rotation.x) * 0.06;

        // Continuous subtle 360 drift when idle
        if (!isDragging) {
            targetRotationY += 0.0025;
        }

        renderer.render(scene, camera);
    }

    animate();

    // Responsive Resize Handler
    window.addEventListener('resize', () => {
        if (!container) return;
        camera.aspect = container.clientWidth / container.clientHeight;
        camera.updateProjectionMatrix();
        renderer.setSize(container.clientWidth, container.clientHeight);
    });

    function drawDefaultDecal(context) {
        context.clearRect(0, 0, 512, 512);
        
        // Gradient badge
        const grad = context.createLinearGradient(0, 0, 512, 512);
        grad.addColorStop(0, '#7C3AED');
        grad.addColorStop(1, '#06B6D4');

        context.strokeStyle = grad;
        context.lineWidth = 14;
        context.strokeRect(56, 56, 400, 400);

        context.fillStyle = '#FFFFFF';
        context.font = '900 48px sans-serif';
        context.textAlign = 'center';
        context.fillText('CAMPUSDROP', 256, 230);

        context.font = '700 24px monospace';
        context.fillStyle = '#38BDF8';
        context.fillText('AUTHENTIC EDITION // 2026', 256, 280);

        context.fillStyle = grad;
        context.beginPath();
        context.arc(256, 340, 28, 0, Math.PI * 2);
        context.fill();
    }
}

