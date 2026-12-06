/**
 * CampusDrop — 2D Fabric.js Design Editor Engine
 * Professional T-shirt print mockup & vector canvas studio.
 */

// Universal Bidirectional (2-way) Resize Cursors & Control Angles
const TWO_WAY_RESIZE_CURSORS = [
    'ew-resize',   // 0: East (↔ 0°)
    'nwse-resize', // 1: South-East (↖↘ 45°)
    'ns-resize',   // 2: South (↕ 90°)
    'nesw-resize', // 3: South-West (↗↙ 135°)
    'ew-resize',   // 4: West (↔ 180°)
    'nwse-resize', // 5: North-West (↖↘ 225°)
    'ns-resize',   // 6: North (↕ 270°)
    'nesw-resize', // 7: North-East (↗↙ 315°)
];

const CORNER_BASE_ANGLES = {
    mr: 0,
    br: 45,
    mb: 90,
    bl: 135,
    ml: 180,
    tl: 225,
    mt: 270,
    tr: 315,
};

function computeTwoWayCursor(corner, fabricObject) {
    if (!fabricObject || !corner) return 'default';
    if (corner === 'mtr') return 'grab';
    if (fabricObject.lockScalingX && fabricObject.lockScalingY) return 'not-allowed';
    const baseAngle = CORNER_BASE_ANGLES[corner];
    if (baseAngle === undefined) return 'nwse-resize';
    const objAngle = fabricObject.angle || 0;
    const totalAngle = ((objAngle + baseAngle) % 360 + 360) % 360;
    const quadrant = Math.round(totalAngle / 45) % 8;
    return TWO_WAY_RESIZE_CURSORS[quadrant] || 'nwse-resize';
}

function getTwoWayResizeCursor(eventData, control, fabricObject) {
    if (!control || !fabricObject) return 'default';
    for (const [key, ctrl] of Object.entries(fabricObject.controls || {})) {
        if (ctrl === control) {
            return computeTwoWayCursor(key, fabricObject);
        }
    }
    const angle = (fabricObject.angle || 0) + (Math.atan2(control.y, control.x) * 180 / Math.PI) + 360;
    const quadrant = Math.round((angle % 360) / 45) % 8;
    return TWO_WAY_RESIZE_CURSORS[quadrant] || 'nwse-resize';
}

/**
 * Global Fabric.js Engine Patches
 * 1. Absolute Screen-to-Canvas Pointer translation (immune to parent scale/zoom transforms)
 * 2. High-precision distance-based handle hit detection with generous grab radius
 * 3. Bidirectional 2-way arrow cursors for all 8 handles (corner + middle)
 * 4. Automatic scaleX / scaleY / scale action routing
 */
function installFabricPatches(fabric) {
    if (!fabric || fabric.__campusDropPatched) return;
    fabric.__campusDropPatched = true;

    // 1. Accurate Coordinate Translation regardless of parent CSS transform scale / zoom / high DPI
    fabric.Canvas.prototype.getPointer = function(e, ignoreZoom) {
        if (this._absolutePointer && !ignoreZoom) {
            return this._absolutePointer;
        }
        if (this._pointer && ignoreZoom) {
            return this._pointer;
        }

        const upperEl = this.upperCanvasEl || this.lowerCanvasEl;
        if (!upperEl) return { x: 0, y: 0 };
        const rect = upperEl.getBoundingClientRect();
        const touch = (e && e.touches && e.touches[0]) || (e && e.changedTouches && e.changedTouches[0]) || e || {};
        const clientX = (touch.clientX !== undefined) ? touch.clientX : 0;
        const clientY = (touch.clientY !== undefined) ? touch.clientY : 0;

        let x = (rect.width > 0) ? ((clientX - rect.left) / rect.width) * this.width : 0;
        let y = (rect.height > 0) ? ((clientY - rect.top) / rect.height) * this.height : 0;

        let pointer = { x: x, y: y };
        if (!ignoreZoom && this.viewportTransform) {
            pointer = this.restorePointerVpt(pointer);
        }
        return pointer;
    };

    // 2. High-precision Distance-based Corner Hit Detection (Proxy-safe for Alpine.js & reactive frameworks)
    fabric.Object.prototype._findTargetCorner = function(pointer, forTouch) {
        if (!this.hasControls || this.group || !this.canvas) {
            return false;
        }
        if (!pointer) return false;

        const activeObj = this.canvas._activeObject;
        if (!activeObj) return false;

        const isMatch = (activeObj === this) || 
                        (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.raw === 'function' && (window.Alpine.raw(activeObj) === window.Alpine.raw(this)));
        if (!isMatch) return false;

        if (!this.oCoords) {
            this.setCoords();
        }

        const ex = pointer.x;
        const ey = pointer.y;
        // Generous, comfortable hit radius so handles are effortless to grab with mouse or touch
        const hitRadius = Math.max((this.cornerSize || 18) * 1.5, this.touchCornerSize || 30, 26);
        const hitRadiusSq = hitRadius * hitRadius;

        let bestCorner = null;
        let minDistanceSq = hitRadiusSq;

        for (const corner in this.oCoords) {
            if (!this.isControlVisible(corner)) continue;
            const coord = this.oCoords[corner];
            if (!coord) continue;
            const dx = ex - coord.x;
            const dy = ey - coord.y;
            const distSq = dx * dx + dy * dy;
            if (distSq <= minDistanceSq) {
                minDistanceSq = distSq;
                bestCorner = corner;
            }
        }

        this.__corner = bestCorner || 0;
        return bestCorner || false;
    };

    // Proxy-safe Canvas setActiveObject & _setupCurrentTransform
    const origSetActiveObject = fabric.Canvas.prototype.setActiveObject;
    fabric.Canvas.prototype.setActiveObject = function(object, e) {
        if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.raw === 'function') {
            object = window.Alpine.raw(object);
        }
        return origSetActiveObject.call(this, object, e);
    };

    const origSetupTransform = fabric.Canvas.prototype._setupCurrentTransform;
    fabric.Canvas.prototype._setupCurrentTransform = function(e, target, alreadySelected) {
        if (typeof window !== 'undefined' && window.Alpine && typeof window.Alpine.raw === 'function') {
            target = window.Alpine.raw(target);
            if (!alreadySelected && this._activeObject) {
                alreadySelected = (window.Alpine.raw(this._activeObject) === target);
            }
        }
        return origSetupTransform.call(this, e, target, alreadySelected);
    };

    // 3. Bidirectional 2-way Cursors on all 8 controls
    fabric.Canvas.prototype.getCornerCursor = function(corner, fabricObject, eventData) {
        if (!fabricObject || !corner) return this.defaultCursor || 'default';
        if (corner === 'mtr') {
            return (this._currentTransform && this._currentTransform.action === 'rotate') ? 'grabbing' : 'grab';
        }
        return computeTwoWayCursor(corner, fabricObject);
    };

    // 4. Clean Transform Action mapping
    fabric.Canvas.prototype._getActionFromCorner = function(alreadySelected, corner, e, target) {
        if (!corner || !alreadySelected) {
            return 'drag';
        }
        if (corner === 'mtr') return 'rotate';
        if (corner === 'ml' || corner === 'mr') return 'scaleX';
        if (corner === 'mt' || corner === 'mb') return 'scaleY';
        return 'scale';
    };
}

// Auto-run patches on module load if fabric is present
if (typeof window !== 'undefined' && window.fabric) {
    installFabricPatches(window.fabric);
}

export class CampusDropEditor {
    constructor(canvasId, options = {}) {
        this.canvasId = canvasId;
        this.options = Object.assign({
            width: 360,
            height: 460,
            productColor: '#0F172A',
            garmentSize: 'L',
            onSelectionChange: null,
            onHistoryChange: null,
            onBoundsChange: null,
            onLayersChange: null,
        }, options);

        this.activeView = 'front'; // 'front' | 'back'
        this.productColor = this.options.productColor;
        this.garmentSize = this.options.garmentSize;

        // Front, Back & Left/Right Sleeve Canvas State Cache
        this.viewsData = {
            front: {
                json: null,
                history: [],
                historyIndex: -1,
                width: this.options.width || 300,
                height: this.options.height || 400,
            },
            back: {
                json: null,
                history: [],
                historyIndex: -1,
                width: this.options.width || 300,
                height: this.options.height || 400,
            },
            left_sleeve: {
                json: null,
                history: [],
                historyIndex: -1,
                width: 380,
                height: 210,
            },
            right_sleeve: {
                json: null,
                history: [],
                historyIndex: -1,
                width: 380,
                height: 210,
            },
        };

        this.aspectRatioLocked = true;
        this.isHistoryLocked = false;
        this.isUpdatingProps = false;
        this.isWithinBounds = true;

        this.init();
    }

    init() {
        const fabric = window.fabric;
        if (!fabric) {
            console.error('Fabric.js is not loaded on window.');
            return;
        }

        installFabricPatches(fabric);

        // Initialize Fabric Canvas
        this.canvas = new fabric.Canvas(this.canvasId, {
            width: this.options.width,
            height: this.options.height,
            preserveObjectStacking: true,
            selection: true,
            backgroundColor: 'transparent',
            uniformScaling: this.aspectRatioLocked,
        });

        // Set professional control handles styling on prototype
        fabric.Object.prototype.set({
            transparentCorners: false,
            cornerColor: '#8B5CF6',
            cornerStrokeColor: '#FFFFFF',
            cornerStrokeWidth: 2.5,
            borderColor: '#A78BFA',
            cornerSize: 18,
            touchCornerSize: 36,
            cornerStyle: 'circle',
            borderScaleFactor: 2.5,
            borderDashArray: [4, 4],
            padding: 4,
            rotatingPointOffset: 32,
            hasControls: true,
            hasBorders: true,
            selectable: true,
            lockUniScaling: false,
            lockScalingX: false,
            lockScalingY: false,
        });

        this.bindEvents();
        this.pushHistory();
        this.updateLayers();
    }

    bindEvents() {
        // Selection events
        this.canvas.on('selection:created', (e) => this.handleSelection(e.selected[0]));
        this.canvas.on('selection:updated', (e) => this.handleSelection(e.selected[0]));
        this.canvas.on('selection:cleared', () => this.handleSelection(null));

        // Ensure canvas coordinates are always accurate on mouse interaction
        this.canvas.on('mouse:down', () => {
            this.canvas.calcOffset();
        });
        this.canvas.on('mouse:over', () => {
            this.canvas.calcOffset();
        });
        window.addEventListener('resize', () => {
            this.canvas.calcOffset();
        });

        // Object modification & transform sync
        this.canvas.on('object:modified', (e) => {
            this.handleObjectChange(e.target);
            this.pushHistory();
            this.updateLayers();
            this.checkBounds();
        });

        this.canvas.on('object:moving', (e) => {
            this.handleObjectChange(e.target);
            this.checkBounds();
        });

        this.canvas.on('object:scaling', (e) => {
            this.handleObjectChange(e.target);
            this.checkBounds();
        });

        this.canvas.on('object:rotating', (e) => {
            this.handleObjectChange(e.target);
            this.checkBounds();
        });

        this.canvas.on('object:added', (e) => {
            if (e.target) {
                this.setControlCorners(e.target);
            }
            this.updateLayers();
            this.checkBounds();
        });

        this.canvas.on('object:removed', () => {
            this.updateLayers();
            this.checkBounds();
        });

        // Keyboard Shortcuts (Undo, Redo, Delete, Backspace, Arrow movement)
        window.addEventListener('keydown', (e) => {
            const activeTag = document.activeElement ? document.activeElement.tagName.toLowerCase() : '';
            if (activeTag === 'input' || activeTag === 'textarea' || activeTag === 'select') {
                return;
            }

            // Undo (Ctrl+Z or Cmd+Z)
            if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'z' && !e.shiftKey) {
                e.preventDefault();
                this.undo();
                return;
            }

            // Redo (Ctrl+Y or Ctrl+Shift+Z or Cmd+Shift+Z)
            if (((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'y') || ((e.ctrlKey || e.metaKey) && e.shiftKey && e.key.toLowerCase() === 'z')) {
                e.preventDefault();
                this.redo();
                return;
            }

            const activeObj = this.canvas.getActiveObject();
            if (!activeObj) return;

            if (e.key === 'Delete' || e.key === 'Backspace') {
                // If not currently editing IText
                if (!activeObj.isEditing) {
                    e.preventDefault();
                    this.deleteSelected();
                }
            } else if (e.key === 'ArrowLeft') {
                e.preventDefault();
                activeObj.set('left', activeObj.left - (e.shiftKey ? 10 : 2));
                activeObj.setCoords();
                this.canvas.renderAll();
                this.handleObjectChange(activeObj);
                this.checkBounds();
            } else if (e.key === 'ArrowRight') {
                e.preventDefault();
                activeObj.set('left', activeObj.left + (e.shiftKey ? 10 : 2));
                activeObj.setCoords();
                this.canvas.renderAll();
                this.handleObjectChange(activeObj);
                this.checkBounds();
            } else if (e.key === 'ArrowUp') {
                e.preventDefault();
                activeObj.set('top', activeObj.top - (e.shiftKey ? 10 : 2));
                activeObj.setCoords();
                this.canvas.renderAll();
                this.handleObjectChange(activeObj);
                this.checkBounds();
            } else if (e.key === 'ArrowDown') {
                e.preventDefault();
                activeObj.set('top', activeObj.top + (e.shiftKey ? 10 : 2));
                activeObj.setCoords();
                this.canvas.renderAll();
                this.handleObjectChange(activeObj);
                this.checkBounds();
            }
        });
    }

    setControlCorners(obj) {
        if (!obj) return;
        obj.set({
            transparentCorners: false,
            cornerColor: '#8B5CF6',
            cornerStrokeColor: '#FFFFFF',
            cornerStrokeWidth: 2.5,
            borderColor: '#A78BFA',
            cornerSize: 18,
            touchCornerSize: 36,
            cornerStyle: 'circle',
            borderScaleFactor: 2.5,
            borderDashArray: [4, 4],
            padding: 4,
            rotatingPointOffset: 32,
            hasControls: true,
            hasBorders: true,
            selectable: true,
            lockUniScaling: false,
            lockScalingX: false,
            lockScalingY: false,
            lockRotation: false,
            lockMovementX: false,
            lockMovementY: false,
        });

        // Ensure 2-way arrow cursor handler and accurate scaling actions are bound to each handle
        const fabric = window.fabric;
        if (obj.controls && fabric && fabric.controlsUtils) {
            const bindControl = (key, actionHandler) => {
                if (obj.controls[key]) {
                    if (actionHandler) {
                        obj.controls[key].actionHandler = actionHandler;
                    }
                    obj.controls[key].cursorStyleHandler = (eventData, control, fabricObject) => 
                        computeTwoWayCursor(key, fabricObject);
                }
            };

            // Corner handles (Equally / proportional or freeform depending on canvas uniformScaling)
            bindControl('tl', fabric.controlsUtils.scalingEqually);
            bindControl('tr', fabric.controlsUtils.scalingEqually);
            bindControl('bl', fabric.controlsUtils.scalingEqually);
            bindControl('br', fabric.controlsUtils.scalingEqually);

            // Middle Horizontal handles (Width stretch / compress)
            bindControl('ml', fabric.controlsUtils.scalingXOrSkewingY);
            bindControl('mr', fabric.controlsUtils.scalingXOrSkewingY);

            // Middle Vertical handles (Height stretch / compress)
            bindControl('mt', fabric.controlsUtils.scalingYOrSkewingX);
            bindControl('mb', fabric.controlsUtils.scalingYOrSkewingX);

            // Rotation handle
            if (obj.controls.mtr) {
                obj.controls.mtr.actionHandler = fabric.controlsUtils.rotationWithSnapping;
                obj.controls.mtr.cursorStyleHandler = () => 'grab';
            }
        }

        if (typeof obj.setControlsVisibility === 'function') {
            const isTextbox = (window.fabric && (obj instanceof window.fabric.Textbox || obj instanceof window.fabric.IText));
            obj.setControlsVisibility({
                tl: true,
                tr: true,
                bl: true,
                br: true,
                ml: true,
                mr: true,
                mt: !isTextbox,
                mb: !isTextbox,
                mtr: true,
            });
        }

        obj.setCoords();
    }

    setAspectLocked(locked) {
        this.aspectRatioLocked = !!locked;
        if (this.canvas) {
            this.canvas.uniformScaling = this.aspectRatioLocked;
        }
        if (this.canvas) {
            this.canvas.requestRenderAll();
        }
    }

    setDimensions(width, height) {
        if (!this.canvas) return;
        this.canvas.setWidth(width);
        this.canvas.setHeight(height);
        if (this.viewsData && this.viewsData[this.activeView]) {
            this.viewsData[this.activeView].width = width;
            this.viewsData[this.activeView].height = height;
        }
        this.canvas.calcOffset();
        this.canvas.renderAll();
        this.checkBounds();
    }

    fitWidth() {
        const obj = this.canvas ? this.canvas.getActiveObject() : null;
        if (!obj) return;
        const targetW = this.canvas.width * 0.9;
        if (this.aspectRatioLocked) {
            obj.scaleToWidth(targetW);
        } else {
            obj.set('scaleX', targetW / (obj.width || 1));
        }
        obj.centerH();
        obj.setCoords();
        this.canvas.renderAll();
        this.handleObjectChange(obj);
        this.pushHistory();
        this.checkBounds();
    }

    fitHeight() {
        const obj = this.canvas ? this.canvas.getActiveObject() : null;
        if (!obj) return;
        const targetH = this.canvas.height * 0.9;
        if (this.aspectRatioLocked) {
            obj.scaleToHeight(targetH);
        } else {
            obj.set('scaleY', targetH / (obj.height || 1));
        }
        obj.centerV();
        obj.setCoords();
        this.canvas.renderAll();
        this.handleObjectChange(obj);
        this.pushHistory();
        this.checkBounds();
    }

    resetAspectRatio() {
        const obj = this.canvas ? this.canvas.getActiveObject() : null;
        if (!obj) return;
        const currentWidth = obj.getScaledWidth();
        obj.scaleToWidth(currentWidth);
        obj.set('scaleY', obj.scaleX);
        obj.setCoords();
        this.canvas.renderAll();
        this.handleObjectChange(obj);
        this.pushHistory();
        this.checkBounds();
    }

    fitPrintArea() {
        const obj = this.canvas ? this.canvas.getActiveObject() : null;
        if (!obj) return;
        const targetW = this.canvas.width * 0.85;
        const targetH = this.canvas.height * 0.85;
        obj.scaleToWidth(targetW);
        if (obj.getScaledHeight() > targetH) {
            obj.scaleToHeight(targetH);
        }
        obj.set({
            left: Math.round((this.canvas.width - obj.getScaledWidth()) / 2),
            top: Math.round((this.canvas.height - obj.getScaledHeight()) / 2),
        });
        obj.setCoords();
        this.canvas.renderAll();
        this.handleObjectChange(obj);
        this.pushHistory();
        this.checkBounds();
    }

    scaleStep(factor = 1.1) {
        const obj = this.canvas ? this.canvas.getActiveObject() : null;
        if (!obj) return;
        const nextScaleX = Math.max(0.05, Math.min(5.0, obj.scaleX * factor));
        const nextScaleY = Math.max(0.05, Math.min(5.0, obj.scaleY * factor));
        obj.set({
            scaleX: nextScaleX,
            scaleY: nextScaleY,
        });
        obj.setCoords();
        this.canvas.renderAll();
        this.handleObjectChange(obj);
        this.pushHistory();
        this.checkBounds();
    }

    handleSelection(target) {
        if (target) {
            this.setControlCorners(target);
            if (this.canvas) {
                this.canvas.uniformScaling = this.aspectRatioLocked;
            }
        }
        if (typeof this.options.onSelectionChange === 'function') {
            this.options.onSelectionChange(target ? this.serializeObjectProperties(target) : null);
        }
    }

    handleObjectChange(target) {
        if (!target || this.isUpdatingProps) return;
        if (typeof this.options.onSelectionChange === 'function') {
            this.options.onSelectionChange(this.serializeObjectProperties(target));
        }
    }

    serializeObjectProperties(obj) {
        if (!obj) return null;
        const fabric = window.fabric;
        const isText = obj instanceof fabric.IText || obj instanceof fabric.Textbox;
        const isImage = obj instanceof fabric.Image;

        return {
            type: isText ? 'text' : (isImage ? 'image' : 'shape'),
            left: Math.round(obj.left),
            top: Math.round(obj.top),
            width: Math.round(obj.getScaledWidth()),
            height: Math.round(obj.getScaledHeight()),
            rawWidth: Math.round(obj.width),
            rawHeight: Math.round(obj.height),
            scaleX: parseFloat(obj.scaleX.toFixed(2)),
            scaleY: parseFloat(obj.scaleY.toFixed(2)),
            angle: Math.round(obj.angle % 360),
            opacity: Math.round((obj.opacity ?? 1) * 100),
            fill: typeof obj.fill === 'string' ? obj.fill : '#FFFFFF',
            stroke: obj.stroke || '#FFFFFF',
            strokeWidth: obj.strokeWidth || 0,
            text: isText ? obj.text : '',
            fontFamily: isText ? (obj.fontFamily || 'Space Grotesk') : '',
            fontSize: isText ? obj.fontSize : 48,
            fontWeight: isText ? (obj.fontWeight === 'bold' || obj.fontWeight >= 700 ? 'bold' : 'normal') : 'normal',
            fontStyle: isText ? obj.fontStyle : 'normal',
            underline: isText ? !!obj.underline : false,
            textAlign: isText ? (obj.textAlign || 'center') : 'center',
            charSpacing: isText ? (obj.charSpacing || 0) : 0,
            lineHeight: isText ? (obj.lineHeight || 1.15) : 1.15,
            name: obj.name || (isText ? 'Text Layer' : (isImage ? 'Artwork Image' : 'Geometric Shape')),
            visible: obj.visible !== false,
            locked: !!obj.lockMovementX,
        };
    }

    /* ==========================================
     *  IMAGE UPLOAD & CREATION
     * ========================================== */
    uploadImage(file) {
        return new Promise((resolve, reject) => {
            if (!file) {
                reject(new Error('No file provided'));
                return;
            }

            const validTypes = ['image/png', 'image/jpeg', 'image/jpg', 'image/webp', 'image/svg+xml'];
            const ext = file.name ? file.name.split('.').pop().toLowerCase() : '';
            const validExts = ['png', 'jpg', 'jpeg', 'webp', 'svg'];

            if (!validTypes.includes(file.type) && !validExts.includes(ext)) {
                reject(new Error('Unsupported file format. Please upload PNG, JPG, JPEG, WEBP, or SVG.'));
                return;
            }

            const reader = new FileReader();
            reader.onload = (event) => {
                const dataUrl = event.target.result;
                this.addImageFromUrl(dataUrl)
                    .then((img) => resolve(img))
                    .catch((err) => reject(err));
            };
            reader.onerror = () => reject(new Error('Failed to read file from disk.'));
            reader.readAsDataURL(file);
        });
    }

    addImageFromUrl(url) {
        return new Promise((resolve, reject) => {
            const fabric = window.fabric;
            if (!fabric) {
                reject(new Error('Fabric.js is not loaded on window'));
                return;
            }

            if (!url) {
                reject(new Error('Empty image URL provided'));
                return;
            }

            const isDataOrBlob = typeof url === 'string' && (url.startsWith('data:') || url.startsWith('blob:'));
            const imgOptions = isDataOrBlob ? {} : { crossOrigin: 'anonymous' };

            fabric.Image.fromURL(url, (img) => {
                if (!img || !img.width || !img.height) {
                    reject(new Error('Could not parse image on canvas.'));
                    return;
                }

                // Auto-scale to fit within ~70% of printable canvas width and height
                const targetWidth = this.canvas.width * 0.70;
                const targetHeight = this.canvas.height * 0.70;

                if (img.width > targetWidth) {
                    img.scaleToWidth(targetWidth);
                }
                if (img.getScaledHeight() > targetHeight) {
                    img.scaleToHeight(targetHeight);
                }

                // Center on printable area with standard top-left origin
                img.set({
                    originX: 'left',
                    originY: 'top',
                    left: Math.round((this.canvas.width - img.getScaledWidth()) / 2),
                    top: Math.round((this.canvas.height - img.getScaledHeight()) / 2 - 20),
                    name: 'Artwork Image',
                });

                this.canvas.add(img);
                this.setControlCorners(img);
                img.setCoords();
                this.canvas.setActiveObject(img);
                this.canvas.calcOffset();
                this.canvas.renderAll();
                this.pushHistory();
                this.updateLayers();
                this.checkBounds();
                this.handleSelection(img);
                resolve(img);
            }, imgOptions);
        });
    }

    /* ==========================================
     *  TEXT ENGINE
     * ========================================== */
    addText(type = 'heading') {
        const fabric = window.fabric;
        let defaultText = 'CAMPUS DROP';
        let fontSize = 42;
        let fontWeight = 'bold';
        let fontFamily = "'Space Grotesk', sans-serif";

        if (type === 'subheading') {
            defaultText = 'EST. 2026 // DHAKA';
            fontSize = 26;
            fontWeight = 'bold';
        } else if (type === 'body') {
            defaultText = 'Authentic Streetwear Culture';
            fontSize = 18;
            fontWeight = 'normal';
        }

        const textObj = new fabric.IText(defaultText, {
            left: 30,
            top: 200,
            originX: 'left',
            originY: 'top',
            fontSize: fontSize,
            fontFamily: fontFamily,
            fontWeight: fontWeight,
            fill: '#FFFFFF',
            textAlign: 'center',
            name: type === 'heading' ? 'Heading Text' : 'Subtitle Text',
        });

        this.canvas.add(textObj);
        this.setControlCorners(textObj);
        textObj.setCoords();
        this.canvas.setActiveObject(textObj);
        this.canvas.calcOffset();
        this.canvas.renderAll();
        this.pushHistory();
        this.updateLayers();
        this.checkBounds();
        this.handleSelection(textObj);
    }

    setTextProperty(prop, value) {
        const obj = this.canvas.getActiveObject();
        if (!obj || !(obj instanceof window.fabric.IText || obj instanceof window.fabric.Textbox)) return;

        this.isUpdatingProps = true;
        obj.set(prop, value);
        this.canvas.renderAll();
        this.isUpdatingProps = false;
        this.pushHistory();
    }

    /* ==========================================
     *  SHAPES & STICKERS
     * ========================================== */
    addShape(type) {
        const fabric = window.fabric;
        let shape;

        if (type === 'rect') {
            shape = new fabric.Rect({
                width: 140,
                height: 90,
                fill: '#7C3AED',
                rx: 8,
                ry: 8,
                name: 'Rectangle',
            });
        } else if (type === 'circle') {
            shape = new fabric.Circle({
                radius: 50,
                fill: '#06B6D4',
                name: 'Circle',
            });
        } else if (type === 'triangle') {
            shape = new fabric.Triangle({
                width: 120,
                height: 100,
                fill: '#F59E0B',
                name: 'Triangle',
            });
        } else if (type === 'line') {
            shape = new fabric.Line([0, 0, 200, 0], {
                stroke: '#FFFFFF',
                strokeWidth: 6,
                strokeLineCap: 'round',
                name: 'Divider Line',
            });
        } else if (type === 'star') {
            // 5-Point Star Polygon
            const points = [
                { x: 50, y: 0 }, { x: 65, y: 35 }, { x: 100, y: 35 },
                { x: 72, y: 58 }, { x: 82, y: 92 }, { x: 50, y: 70 },
                { x: 18, y: 92 }, { x: 28, y: 58 }, { x: 0, y: 35 },
                { x: 35, y: 35 }
            ];
            shape = new fabric.Polygon(points, {
                fill: '#FBBF24',
                scaleX: 1.4,
                scaleY: 1.4,
                name: 'Star Badge',
            });
        }

        if (shape) {
            shape.set({
                originX: 'left',
                originY: 'top',
                left: (this.canvas.width - (shape.getScaledWidth())) / 2,
                top: (this.canvas.height - (shape.getScaledHeight())) / 2,
            });
            this.canvas.add(shape);
            this.setControlCorners(shape);
            shape.setCoords();
            this.canvas.setActiveObject(shape);
            this.canvas.calcOffset();
            this.canvas.renderAll();
            this.pushHistory();
            this.updateLayers();
            this.checkBounds();
            this.handleSelection(shape);
        }
    }

    /* ==========================================
     *  TRANSFORMATION & PROPERTY CONTROLS
     * ========================================== */
    setObjectProperty(prop, value) {
        const obj = this.canvas.getActiveObject();
        if (!obj) return;

        this.isUpdatingProps = true;

        if (prop === 'width') {
            const num = Math.max(10, parseFloat(value) || 10);
            if (this.aspectRatioLocked) {
                obj.scaleToWidth(num);
            } else {
                obj.set('scaleX', num / (obj.width || 1));
            }
            obj.setCoords();
        } else if (prop === 'height') {
            const num = Math.max(10, parseFloat(value) || 10);
            if (this.aspectRatioLocked) {
                obj.scaleToHeight(num);
            } else {
                obj.set('scaleY', num / (obj.height || 1));
            }
            obj.setCoords();
        } else if (prop === 'scale') {
            const num = Math.max(0.05, Math.min(5.0, parseFloat(value) || 1));
            obj.scale(num);
            obj.setCoords();
        } else if (prop === 'angle') {
            obj.set('angle', parseFloat(value) || 0);
            obj.setCoords();
        } else if (prop === 'opacity') {
            obj.set('opacity', Math.max(0.05, Math.min(1.0, (parseFloat(value) || 100) / 100)));
        } else if (prop === 'left') {
            obj.set('left', parseFloat(value) || 0);
            obj.setCoords();
        } else if (prop === 'top') {
            obj.set('top', parseFloat(value) || 0);
            obj.setCoords();
        } else if (prop === 'fill') {
            obj.set('fill', value);
        } else if (prop === 'stroke') {
            obj.set('stroke', value);
        } else if (prop === 'strokeWidth') {
            obj.set('strokeWidth', parseFloat(value) || 0);
            obj.setCoords();
        }

        this.canvas.renderAll();
        this.isUpdatingProps = false;
        this.handleObjectChange(obj);
        this.pushHistory();
        this.checkBounds();
    }

    alignObject(mode) {
        const obj = this.canvas.getActiveObject();
        if (!obj) return;

        const cw = this.canvas.width;
        const ch = this.canvas.height;
        const ow = obj.getScaledWidth();
        const oh = obj.getScaledHeight();

        switch (mode) {
            case 'center_h':
                obj.centerH();
                break;
            case 'center_v':
                obj.centerV();
                break;
            case 'left':
                obj.set('left', 8);
                break;
            case 'right':
                obj.set('left', cw - ow - 8);
                break;
            case 'top':
                obj.set('top', 8);
                break;
            case 'bottom':
                obj.set('top', ch - oh - 8);
                break;
        }

        obj.setCoords();
        this.canvas.renderAll();
        this.handleObjectChange(obj);
        this.pushHistory();
        this.checkBounds();
    }

    duplicateSelected() {
        const obj = this.canvas.getActiveObject();
        if (!obj) return;

        obj.clone((cloned) => {
            cloned.set({
                left: obj.left + 24,
                top: obj.top + 24,
                name: (obj.name || 'Object') + ' (Copy)',
            });
            this.canvas.add(cloned);
            this.setControlCorners(cloned);
            cloned.setCoords();
            this.canvas.setActiveObject(cloned);
            this.canvas.calcOffset();
            this.canvas.renderAll();
            this.pushHistory();
            this.updateLayers();
            this.checkBounds();
            this.handleSelection(cloned);
        });
    }

    deleteSelected() {
        const obj = this.canvas.getActiveObject();
        if (!obj) return;

        this.canvas.remove(obj);
        this.canvas.discardActiveObject();
        this.canvas.renderAll();
        this.handleSelection(null);
        this.pushHistory();
        this.updateLayers();
        this.checkBounds();
    }

    /* ==========================================
     *  LAYER ORDER & MANAGEMENT
     * ========================================== */
    bringForward() {
        const obj = this.canvas.getActiveObject();
        if (!obj) return;
        this.canvas.bringForward(obj);
        this.canvas.renderAll();
        this.updateLayers();
        this.pushHistory();
    }

    sendBackward() {
        const obj = this.canvas.getActiveObject();
        if (!obj) return;
        this.canvas.sendBackwards(obj);
        this.canvas.renderAll();
        this.updateLayers();
        this.pushHistory();
    }

    bringToFront() {
        const obj = this.canvas.getActiveObject();
        if (!obj) return;
        this.canvas.bringToFront(obj);
        this.canvas.renderAll();
        this.updateLayers();
        this.pushHistory();
    }

    sendToBack() {
        const obj = this.canvas.getActiveObject();
        if (!obj) return;
        this.canvas.sendToBack(obj);
        this.canvas.renderAll();
        this.updateLayers();
        this.pushHistory();
    }

    updateLayers() {
        const objects = this.canvas.getObjects();
        const layers = objects.map((obj, index) => {
            const isText = obj instanceof window.fabric.IText || obj instanceof window.fabric.Textbox;
            const isImage = obj instanceof window.fabric.Image;
            return {
                index: index,
                name: obj.name || (isText ? 'Text: ' + obj.text.substring(0, 15) : (isImage ? 'Artwork Image' : 'Shape')),
                type: isText ? 'text' : (isImage ? 'image' : 'shape'),
                visible: obj.visible !== false,
                locked: !!obj.lockMovementX,
            };
        }).reverse(); // Front-to-back order

        if (typeof this.options.onLayersChange === 'function') {
            this.options.onLayersChange(layers);
        }
    }

    selectLayerByIndex(reverseIndex) {
        const objects = this.canvas.getObjects();
        const actualIndex = (objects.length - 1) - reverseIndex;
        if (objects[actualIndex]) {
            this.canvas.setActiveObject(objects[actualIndex]);
            this.canvas.renderAll();
            this.handleSelection(objects[actualIndex]);
        }
    }

    toggleLayerVisibility(reverseIndex) {
        const objects = this.canvas.getObjects();
        const actualIndex = (objects.length - 1) - reverseIndex;
        const obj = objects[actualIndex];
        if (obj) {
            obj.set('visible', !obj.visible);
            this.canvas.renderAll();
            this.updateLayers();
            this.pushHistory();
        }
    }

    toggleLayerLock(reverseIndex) {
        const objects = this.canvas.getObjects();
        const actualIndex = (objects.length - 1) - reverseIndex;
        const obj = objects[actualIndex];
        if (obj) {
            const isLocked = !obj.lockMovementX;
            obj.set({
                lockMovementX: isLocked,
                lockMovementY: isLocked,
                lockRotation: isLocked,
                lockScalingX: isLocked,
                lockScalingY: isLocked,
                hasControls: !isLocked,
            });
            this.canvas.renderAll();
            this.updateLayers();
            this.pushHistory();
        }
    }

    deleteLayerByIndex(reverseIndex) {
        const objects = this.canvas.getObjects();
        const actualIndex = (objects.length - 1) - reverseIndex;
        const obj = objects[actualIndex];
        if (obj) {
            this.canvas.remove(obj);
            this.canvas.renderAll();
            this.updateLayers();
            this.pushHistory();
            this.checkBounds();
        }
    }

    /* ==========================================
     *  CONTROLLED UNDO & REDO
     * ========================================== */
    pushHistory() {
        if (this.isHistoryLocked) return;
        const view = this.activeView;
        const json = this.canvas.toJSON(['id', 'name', 'locked', 'lockMovementX', 'lockMovementY', 'lockRotation', 'lockScalingX', 'lockScalingY']);

        const stateData = this.viewsData[view];
        stateData.history = stateData.history.slice(0, stateData.historyIndex + 1);
        stateData.history.push(JSON.stringify(json));
        stateData.historyIndex++;

        // Keep maximum 40 history states to prevent memory bloat
        if (stateData.history.length > 40) {
            stateData.history.shift();
            stateData.historyIndex--;
        }

        this.notifyHistoryState();
    }

    undo() {
        const stateData = this.viewsData[this.activeView];
        if (stateData.historyIndex > 0) {
            stateData.historyIndex--;
            this.loadHistoryState(stateData.history[stateData.historyIndex]);
        }
    }

    redo() {
        const stateData = this.viewsData[this.activeView];
        if (stateData.historyIndex < stateData.history.length - 1) {
            stateData.historyIndex++;
            this.loadHistoryState(stateData.history[stateData.historyIndex]);
        }
    }

    loadHistoryState(jsonStr) {
        this.isHistoryLocked = true;
        this.canvas.loadFromJSON(jsonStr, () => {
            this.canvas.getObjects().forEach(o => this.setControlCorners(o));
            this.canvas.renderAll();
            this.isHistoryLocked = false;
            this.notifyHistoryState();
            this.updateLayers();
            this.checkBounds();
            this.handleSelection(this.canvas.getActiveObject());
        });
    }

    notifyHistoryState() {
        const stateData = this.viewsData[this.activeView];
        if (typeof this.options.onHistoryChange === 'function') {
            this.options.onHistoryChange({
                canUndo: stateData.historyIndex > 0,
                canRedo: stateData.historyIndex < stateData.history.length - 1,
            });
        }
    }

    /* ==========================================
     *  VIEW SWITCHER (FRONT & BACK)
     * ========================================== */
    switchView(newView) {
        if (newView === this.activeView) return;

        // 1. Cache current view canvas
        this.viewsData[this.activeView].json = this.canvas.toJSON(['id', 'name', 'locked', 'lockMovementX', 'lockMovementY', 'lockRotation', 'lockScalingX', 'lockScalingY']);
        this.viewsData[this.activeView].width = this.canvas.width;
        this.viewsData[this.activeView].height = this.canvas.height;

        // 2. Switch active view pointer
        this.activeView = newView;

        // 3. Load or restore target view
        this.isHistoryLocked = true;
        const targetState = this.viewsData[newView];

        if (targetState.json) {
            this.canvas.loadFromJSON(targetState.json, () => {
                this.canvas.getObjects().forEach(o => this.setControlCorners(o));
                this.canvas.renderAll();
                this.isHistoryLocked = false;
                this.notifyHistoryState();
                this.updateLayers();
                this.checkBounds();
                this.handleSelection(null);
            });
        } else {
            // First time switching to this view — start with clean canvas
            this.canvas.clear();
            this.canvas.backgroundColor = 'transparent';
            this.canvas.renderAll();
            this.isHistoryLocked = false;
            this.pushHistory();
            this.updateLayers();
            this.checkBounds();
            this.handleSelection(null);
        }
    }

    /* ==========================================
     *  PRINT AREA BOUNDS VALIDATION
     * ========================================== */
    checkBounds() {
        const objects = this.canvas.getObjects();
        let allWithin = true;
        const cw = this.canvas.width;
        const ch = this.canvas.height;

        for (const obj of objects) {
            if (!obj.visible) continue;
            const bound = obj.getBoundingRect(true, true);
            if (bound.left < -5 || bound.top < -5 || (bound.left + bound.width) > cw + 5 || (bound.top + bound.height) > ch + 5) {
                allWithin = false;
                break;
            }
        }

        this.isWithinBounds = allWithin;
        if (typeof this.options.onBoundsChange === 'function') {
            this.options.onBoundsChange(allWithin);
        }
    }

    /* ==========================================
     *  EXPORT ENGINE
     * ========================================== */
    exportPrintArtwork(format = 'png', multiplier = 3) {
        // High resolution 300 DPI transparent export of artwork within print zone
        return this.canvas.toDataURL({
            format: format === 'jpg' ? 'jpeg' : 'png',
            quality: 1.0,
            multiplier: multiplier,
        });
    }

    /**
     * Export artwork for a specific view ('front' or 'back') asynchronously.
     */
    async getViewArtworkAsync(view = 'front', format = 'png', multiplier = 1, targetW = null, targetH = null) {
        // Sync current active view into viewsData
        this.viewsData[this.activeView].json = this.canvas.toJSON(['id', 'name', 'locked', 'lockMovementX', 'lockMovementY', 'lockRotation', 'lockScalingX', 'lockScalingY']);
        this.viewsData[this.activeView].width = this.canvas.width;
        this.viewsData[this.activeView].height = this.canvas.height;

        const viewW = targetW || this.viewsData[view]?.width || (view === this.activeView ? this.canvas.width : 300);
        const viewH = targetH || this.viewsData[view]?.height || (view === this.activeView ? this.canvas.height : 400);

        if (view === this.activeView) {
            return this.canvas.toDataURL({
                format: format === 'jpg' ? 'jpeg' : 'png',
                quality: 1.0,
                multiplier: multiplier,
            });
        }

        const viewJson = this.viewsData[view]?.json;
        if (!viewJson || !viewJson.objects || viewJson.objects.length === 0) {
            const temp = document.createElement('canvas');
            temp.width = viewW * multiplier;
            temp.height = viewH * multiplier;
            return temp.toDataURL('image/png');
        }

        return new Promise((resolve) => {
            const offscreenCanvasEl = document.createElement('canvas');
            offscreenCanvasEl.width = viewW;
            offscreenCanvasEl.height = viewH;
            
            if (!window.fabric || !window.fabric.StaticCanvas) {
                resolve(offscreenCanvasEl.toDataURL('image/png'));
                return;
            }

            const offscreenFabric = new window.fabric.StaticCanvas(offscreenCanvasEl, {
                backgroundColor: 'transparent',
                width: viewW,
                height: viewH,
            });

            offscreenFabric.loadFromJSON(viewJson, () => {
                offscreenFabric.renderAll();
                const dataUrl = offscreenFabric.toDataURL({
                    format: format === 'jpg' ? 'jpeg' : 'png',
                    quality: 1.0,
                    multiplier: multiplier,
                });
                try {
                    offscreenFabric.dispose();
                } catch (e) {}
                resolve(dataUrl);
            });
        });
    }

    exportDesignJSON() {
        // Save current view first
        this.viewsData[this.activeView].json = this.canvas.toJSON(['id', 'name', 'locked', 'lockMovementX', 'lockMovementY', 'lockRotation', 'lockScalingX', 'lockScalingY']);

        return {
            generator: 'CampusDrop 2D Design Studio',
            version: '2.1.0',
            exported_at: new Date().toISOString(),
            product_color: this.productColor,
            garment_size: this.garmentSize,
            front_canvas: this.viewsData.front.json || this.canvas.toJSON(),
            back_canvas: this.viewsData.back.json || null,
            left_sleeve_canvas: this.viewsData.left_sleeve.json || null,
            right_sleeve_canvas: this.viewsData.right_sleeve.json || null,
        };
    }

    loadDesignJSON(fullConfig) {
        if (!fullConfig) return;

        if (fullConfig.product_color) {
            this.productColor = fullConfig.product_color;
        }
        if (fullConfig.garment_size) {
            this.garmentSize = fullConfig.garment_size;
        }

        this.viewsData.front.json = fullConfig.front_canvas || null;
        this.viewsData.back.json = fullConfig.back_canvas || null;
        this.viewsData.left_sleeve.json = fullConfig.left_sleeve_canvas || null;
        this.viewsData.right_sleeve.json = fullConfig.right_sleeve_canvas || null;

        const targetJson = (this.viewsData[this.activeView]?.json) || { objects: [] };
        this.isHistoryLocked = true;
        this.canvas.loadFromJSON(targetJson, () => {
            this.canvas.getObjects().forEach(o => this.setControlCorners(o));
            this.canvas.renderAll();
            this.isHistoryLocked = false;
            this.pushHistory();
            this.updateLayers();
            this.checkBounds();
        });
    }
}

