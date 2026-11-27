/**
 * Chalkbyte Interactive Character - Ultra-Smooth Real-Time Cursor Tracking Engine
 * Powered by 143 High-Density Pre-Decoded Frames, 60fps/120fps Physics Interpolation & Canvas Acceleration
 * Natural Unflipped T-Shirt Consistency across All Frames (Left, Right, Up, Down)
 * Fully Continuous 360° Circular Gaze Trajectory (Seamless Left Continuity & Zero-Flicker Branch Handling)
 * Progressive Inward Gaze Deceleration & Trajectory Steering for Buttery-Smooth Center Turns
 * Pristine Single-Frame Rendering: 100% Crisp, Zero Ghosting / No Overlays ("No Override")
 * True Center-Facing Initial Pose & Smooth Natural Glide into Center on Inactivity
 */

(() => {
    'use strict';

    // DOM References
    const stage = document.getElementById('hero-boy-stage') || document.getElementById('stage');
    const canvas = document.getElementById('gazeCanvas');
    const ctx = canvas ? canvas.getContext('2d', { alpha: true }) : null;
    const posterFallback = document.getElementById('gazeFallback');

    if (!stage || !canvas || !ctx) {
        console.warn('Gaze tracking stage or canvas missing from DOM.');
        return;
    }

    // Set canvas dimensions
    canvas.width = 500;
    canvas.height = 500;

    // Offscreen Canvas for Double-Buffered Zero-Flicker Blitting
    const offCanvas = document.createElement('canvas');
    offCanvas.width = 500;
    offCanvas.height = 500;
    const offCtx = offCanvas.getContext('2d', { alpha: true });

    // Configuration
    const TOTAL_FRAMES = 143;
    const SPRITE_COLS = 12;
    const SPRITE_ROWS = 12;
    const SPRITE_CELL_SIZE = 320;
    const IDLE_TIMEOUT_MS = 1400; // Returns smoothly to center after 1.4s of cursor inactivity

    // Spatial Zones for Smooth Natural Left -> Center -> Right Transitions (in pixels)
    const CENTER_RADIUS = 46;     // Head center radius for direct forward gaze (centre.webp)
    const INWARD_RADIUS = 260;    // Gaze transition zone (vertical / diagonal only)
    // Option B: dedicated horizontal strip (no UP frames)
    const HORIZONTAL_DOMINANCE = 0.55; // |dx| >= |dy| * this → use horizontal strip
    const SIDE_FULL_PX = 150;          // |dx| for full left / full right
    const H_STRIP_COUNT = 13;          // h_00 … h_12
    const H_STRIP_CENTER = 6;          // h_06 = centre

    // Sprite Sheet state
    let spriteSheet = new Image();
    let spriteSheetLoaded = false;
    const spriteSheetSrc = stage.getAttribute('data-spritesheet') || '/assets/images/gaze/spritesheet.webp';

    // Frame Buffer Cache
    const frameCache = new Array(TOTAL_FRAMES + 1);
    let framesLoadedCount = 0;
    const framesDir = stage.getAttribute('data-frames-dir') || '/assets/images/gaze/frames';

    // Horizontal-only strip (centre ↔ left / centre ↔ right)
    const horizontalDir = stage.getAttribute('data-horizontal-dir') || '/assets/images/gaze/horizontal';
    const horizontalCache = new Array(H_STRIP_COUNT);
    let horizontalLoaded = 0;
    let sideAmount = 0;       // -1 left … 0 centre … +1 right
    let targetSideAmount = 0;
    let currentHFrame = H_STRIP_CENTER;

    // Key poses fallback map (100% Authentic Characters, Zero Mismatched AI Intermediates)
    const defaultFrames = {
        centre: '/assets/images/gaze/centre.webp',
        right: '/assets/images/gaze/right.webp',
        left: '/assets/images/gaze/left.webp',
        down: '/assets/images/gaze/down.webp',
        downStraight: '/assets/images/gaze/downStraight.webp',
        lowerRight: '/assets/images/gaze/lowerRight.webp',
        lowerLeft: '/assets/images/gaze/lowerLeft.webp',
        up: '/assets/images/gaze/up.webp',
        upRight: '/assets/images/gaze/upRight.webp',
        upLeft: '/assets/images/gaze/upLeft.webp'
    };

    let keyFramesMap = { ...defaultFrames };
    const framesAttr = stage.getAttribute('data-frames');
    if (framesAttr) {
        try {
            const parsed = JSON.parse(framesAttr.trim());
            keyFramesMap = { ...keyFramesMap, ...parsed };
        } catch (e) {
            console.warn('Could not parse data-frames attribute:', e);
        }
    }

    const keyPoseImages = {};
    Object.keys(keyFramesMap).forEach(key => {
        const img = new Image();
        img.src = keyFramesMap[key];
        keyPoseImages[key] = img;
    });

    // Dedicated Center Image
    const centerFrameImg = keyPoseImages['centre'];

    function hidePosterFallback() {
        if (posterFallback && posterFallback.style.display !== 'none') {
            posterFallback.style.opacity = '0';
            setTimeout(() => {
                if (posterFallback) posterFallback.style.display = 'none';
            }, 200);
        }
    }

    centerFrameImg.onload = () => {
        if (currentPoseKey === 'centre') {
            drawPose('centre');
        }
    };

    /**
     * Seamless 360° Circular Continuous Trajectory (Measured Clockwise from Right = 0):
     * Angle measured in [0, 2*PI):
     * - 0.00 * PI (0° Right):          Frame 84.0
     * - 0.25 * PI (45° Down-Right):    Frame 61.0
     * - 0.50 * PI (90° Straight Down): Frame 36.0
     * - 0.75 * PI (135° Down-Left):    Frame 22.0
     * - 1.00 * PI (180° Direct Left):  Frame 0.0 / 143.0 (Seamless Zero-Flicker Boundary!)
     * - 1.25 * PI (225° Up-Left):      Frame 132.0
     * - 1.50 * PI (270° Straight Up):  Frame 113.0
     * - 1.75 * PI (315° Up-Right):     Frame 96.0
     * - 2.00 * PI (360° Right):        Frame 84.0
     */
    function continuousAngleToFrame(thetaClockwise) {
        while (thetaClockwise < 0) thetaClockwise += Math.PI * 2;
        while (thetaClockwise >= Math.PI * 2) thetaClockwise -= Math.PI * 2;

        if (thetaClockwise < Math.PI) {
            const sub = [
                { a: 0.00, f: 84.0 },
                { a: 0.25 * Math.PI, f: 61.0 },
                { a: 0.50 * Math.PI, f: 36.0 },
                { a: 0.75 * Math.PI, f: 22.0 },
                { a: 1.00 * Math.PI, f: 0.0 }
            ];
            for (let i = 0; i < sub.length - 1; i++) {
                if (thetaClockwise >= sub[i].a && thetaClockwise <= sub[i + 1].a) {
                    const t = (thetaClockwise - sub[i].a) / (sub[i + 1].a - sub[i].a);
                    return sub[i].f + t * (sub[i + 1].f - sub[i].f);
                }
            }
            return 0.0;
        } else {
            const sub = [
                { a: 1.00 * Math.PI, f: 143.0 },
                { a: 1.25 * Math.PI, f: 132.0 },
                { a: 1.50 * Math.PI, f: 113.0 },
                { a: 1.75 * Math.PI, f: 96.0 },
                { a: 2.00 * Math.PI, f: 84.0 }
            ];
            for (let i = 0; i < sub.length - 1; i++) {
                if (thetaClockwise >= sub[i].a && thetaClockwise <= sub[i + 1].a) {
                    const t = (thetaClockwise - sub[i].a) / (sub[i + 1].a - sub[i].a);
                    const raw = sub[i].f + t * (sub[i + 1].f - sub[i].f);
                    return raw >= 143.0 ? 142.99 : raw;
                }
            }
            return 84.0;
        }
    }

    // State initialized to CENTER-FACING POSE
    let currentPoseKey = 'centre';
    let currentFrame = 0.0;
    let targetFrame = 0.0;

    // Smoothed 2D gaze coordinates for physical fluid inertia
    let currentTargetX = 0;
    let currentTargetY = 0;
    let destTargetX = 0;
    let destTargetY = 0;

    let lastDrawnKey = '';

    let stageRect = null;
    let isMouseActive = false;
    let hasUserMovedMouse = false;
    let lastPointerTime = 0;
    let mouseX = 0;
    let mouseY = 0;
    let isWaving = false;
    let waveTimer = null;
    let animRunning = false;

    // Load Sprite Sheet (Single HTTP request, instant GPU texture)
    spriteSheet.onload = () => {
        spriteSheetLoaded = true;
        if (currentPoseKey === 'centre') {
            drawPose('centre');
        } else {
            drawPose(currentPoseKey, currentFrame);
        }
    };
    spriteSheet.src = spriteSheetSrc;

    // Preload high-res individual WebP frames in background
    for (let i = 0; i < TOTAL_FRAMES; i++) {
        const frameNum = String(i).padStart(3, '0');
        const img = new Image();
        img.src = `${framesDir}/frame_${frameNum}.webp`;
        if (typeof img.decode === 'function') {
            img.decode().then(() => {
                frameCache[i] = img;
                framesLoadedCount++;
            }).catch(() => {
                frameCache[i] = img;
            });
        } else {
            img.onload = () => {
                frameCache[i] = img;
                framesLoadedCount++;
            };
        }
    }

    // Preload Option B horizontal strip (h_00.webp … h_12.webp)
    for (let i = 0; i < H_STRIP_COUNT; i++) {
        const img = new Image();
        img.src = `${horizontalDir}/h_${String(i).padStart(2, '0')}.webp`;
        const commit = () => {
            horizontalCache[i] = img;
            horizontalLoaded++;
        };
        if (typeof img.decode === 'function') {
            img.decode().then(commit).catch(commit);
        } else {
            img.onload = commit;
        }
    }

    function isHorizontalDominant(dx, dy) {
        const absDx = Math.abs(dx);
        const absDy = Math.abs(dy);
        return absDx >= 12 && absDx >= absDy * HORIZONTAL_DOMINANCE;
    }

    function sideAmountToHFrame(amount) {
        // -1 → 0 (full left), 0 → 6 (centre), +1 → 12 (full right)
        const t = (Math.max(-1, Math.min(1, amount)) + 1) * 0.5; // 0..1
        return t * (H_STRIP_COUNT - 1);
    }

    function drawHorizontalFrame(frameIndex) {
        if (!ctx || !canvas) return;
        const idx = Math.max(0, Math.min(H_STRIP_COUNT - 1, Math.round(frameIndex)));
        const cacheKey = 'hstrip_' + idx;
        if (cacheKey === lastDrawnKey) return;

        const img = horizontalCache[idx];
        offCtx.clearRect(0, 0, 500, 500);
        let drawn = false;

        if (img && img.complete && img.naturalWidth > 0) {
            offCtx.drawImage(img, 0, 0, 500, 500);
            drawn = true;
        } else if (idx === H_STRIP_CENTER && centerFrameImg && centerFrameImg.complete) {
            offCtx.drawImage(centerFrameImg, 0, 0, 500, 500);
            drawn = true;
        } else if (idx < H_STRIP_CENTER && keyPoseImages.left && keyPoseImages.left.complete) {
            offCtx.drawImage(keyPoseImages.left, 0, 0, 500, 500);
            drawn = true;
        } else if (idx > H_STRIP_CENTER && keyPoseImages.right && keyPoseImages.right.complete) {
            offCtx.drawImage(keyPoseImages.right, 0, 0, 500, 500);
            drawn = true;
        }

        if (drawn) {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(offCanvas, 0, 0, canvas.width, canvas.height);
            lastDrawnKey = cacheKey;
            hidePosterFallback();
            currentPoseKey = idx === H_STRIP_CENTER ? 'centre' : 'horizontal';
        }
    }

    // Draw single clean, razor-sharp pose onto canvas (Zero Overlays / No Override)
    function drawPose(poseKey, frameIndex) {
        if (!ctx || !canvas) return;

        let cacheKey = poseKey;
        let roundedIndex = 0;
        if (poseKey === 'directional') {
            roundedIndex = ((Math.round(frameIndex) % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
            cacheKey = 'frame_' + roundedIndex;
        }

        if (cacheKey === lastDrawnKey) return;

        offCtx.clearRect(0, 0, 500, 500);
        let drawn = false;

        // 1. Center Frame: Strictly draw authentic center-facing pose
        if (poseKey === 'centre') {
            if (centerFrameImg && centerFrameImg.complete && centerFrameImg.naturalWidth > 0) {
                offCtx.drawImage(centerFrameImg, 0, 0, 500, 500);
                drawn = true;
            } else if (spriteSheetLoaded && spriteSheet.complete && spriteSheet.naturalWidth > 0) {
                offCtx.drawImage(spriteSheet, 11 * SPRITE_CELL_SIZE, 11 * SPRITE_CELL_SIZE, SPRITE_CELL_SIZE, SPRITE_CELL_SIZE, 0, 0, 500, 500);
                drawn = true;
            } else if (posterFallback && posterFallback.complete && posterFallback.naturalWidth > 0) {
                offCtx.drawImage(posterFallback, 0, 0, 500, 500);
                drawn = true;
            }
            // CRITICAL: NEVER fall through to directional 143 frames or 'left' fallback when poseKey is 'centre'!
        }
        // 2. Directional 143-Frame Track: Strictly only for directional tracking
        else if (poseKey === 'directional') {
            const cached = frameCache[roundedIndex];
            if (cached && cached.complete && cached.naturalWidth > 0) {
                offCtx.drawImage(cached, 0, 0, 500, 500);
                drawn = true;
            } else if (spriteSheetLoaded && spriteSheet.complete && spriteSheet.naturalWidth > 0) {
                const col = roundedIndex % SPRITE_COLS;
                const row = Math.floor(roundedIndex / SPRITE_COLS);
                offCtx.drawImage(spriteSheet, col * SPRITE_CELL_SIZE, row * SPRITE_CELL_SIZE, SPRITE_CELL_SIZE, SPRITE_CELL_SIZE, 0, 0, 500, 500);
                drawn = true;
            } else {
                let cardinalKey = 'centre';
                if (roundedIndex >= 18 && roundedIndex <= 26) cardinalKey = 'lowerLeft';
                else if (roundedIndex >= 27 && roundedIndex <= 45) cardinalKey = 'down';
                else if (roundedIndex >= 51 && roundedIndex <= 70) cardinalKey = 'lowerRight';
                else if (roundedIndex >= 71 && roundedIndex <= 90) cardinalKey = 'right';
                else if (roundedIndex >= 91 && roundedIndex <= 105) cardinalKey = 'upRight';
                else if (roundedIndex >= 106 && roundedIndex <= 120) cardinalKey = 'up';
                else if (roundedIndex >= 121 && roundedIndex <= 137) cardinalKey = 'upLeft';
                else if (roundedIndex <= 6 || roundedIndex >= 138) cardinalKey = 'left';

                const fallbackImg = keyPoseImages[cardinalKey] || centerFrameImg || keyPoseImages['centre'];
                if (fallbackImg && fallbackImg.complete && fallbackImg.naturalWidth > 0) {
                    offCtx.drawImage(fallbackImg, 0, 0, 500, 500);
                    drawn = true;
                }
            }
        }

        if (drawn) {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(offCanvas, 0, 0, canvas.width, canvas.height);
            lastDrawnKey = cacheKey;

            hidePosterFallback();
        }
    }

    // Trigger waving / greeting interaction
    function triggerGreeting() {
        isWaving = true;
        currentPoseKey = 'directional';
        targetFrame = 36.0;

        if (waveTimer) clearTimeout(waveTimer);
        waveTimer = setTimeout(() => {
            isWaving = false;
            currentPoseKey = 'centre';
            drawPose('centre');
        }, 3200);
    }

    // Calculate Stage Bounding Box & Center (eye pivot)
    function getHeadCenter() {
        if (stage) {
            const rect = stage.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                stageRect = rect;
                return {
                    x: rect.left + rect.width * 0.50,
                    y: rect.top + rect.height * 0.30
                };
            }
        }
        if (stageRect && stageRect.width > 0) {
            return {
                x: stageRect.left + stageRect.width * 0.50,
                y: stageRect.top + stageRect.height * 0.30
            };
        }
        return {
            x: window.innerWidth * 0.50,
            y: window.innerHeight * 0.50
        };
    }

    function updateStageRect() {
        if (stage) {
            const rect = stage.getBoundingClientRect();
            if (rect.width > 0) {
                stageRect = rect;
            }
        }
        const center = getHeadCenter();
        if (!hasUserMovedMouse) {
            currentTargetX = center.x;
            currentTargetY = center.y;
            destTargetX = center.x;
            destTargetY = center.y;
        }
    }

    // Animation Loop with Continuous Smooth Physics (60fps / 120fps)
    function loop() {
        if (!animRunning) return;

        const center = getHeadCenter();
        const headCenterX = center.x;
        const headCenterY = center.y;

        // When refreshing or before user moves cursor: strictly stay 100% center
        if (!hasUserMovedMouse && !isWaving) {
            currentTargetX = headCenterX;
            currentTargetY = headCenterY;
            destTargetX = headCenterX;
            destTargetY = headCenterY;
            currentPoseKey = 'centre';
            drawPose('centre');
            requestAnimationFrame(loop);
            return;
        }

        const now = performance.now();
        const isIdle = isMouseActive && (now - lastPointerTime > IDLE_TIMEOUT_MS);

        if (isMouseActive && !isIdle && !isWaving) {
            destTargetX = mouseX;
            destTargetY = mouseY;
        } else {
            // When idle, leaves window, or resting: smoothly target head center
            destTargetX = headCenterX;
            destTargetY = headCenterY;
        }

        // Fluid, natural physical damping on gaze target coordinates
        // Eases decelerating into center (0.08) and tracks smoothly during active cursor movement (0.11)
        const lerpFactor = isIdle ? 0.08 : 0.11;
        currentTargetX += (destTargetX - currentTargetX) * lerpFactor;
        currentTargetY += (destTargetY - currentTargetY) * lerpFactor;

        const dx = currentTargetX - headCenterX;
        const dy = currentTargetY - headCenterY;
        const dist = Math.hypot(dx, dy);

        if (!isWaving) {
            // Only settle into center forward pose when idle or pointer left the window, NOT during active tracking
            const shouldSettleCenter = (isIdle || !isMouseActive) && dist < CENTER_RADIUS * 1.5;
            const stayInCenter = currentPoseKey === 'centre' && dist < CENTER_RADIUS && (isIdle || !isMouseActive);

            if (shouldSettleCenter || stayInCenter) {
                targetSideAmount = 0;
                sideAmount += (0 - sideAmount) * 0.28;
                const settleH = sideAmountToHFrame(sideAmount);
                currentHFrame += (settleH - currentHFrame) * 0.28;
                if (Math.abs(sideAmount) < 0.03) {
                    sideAmount = 0;
                    currentHFrame = H_STRIP_CENTER;
                    currentPoseKey = 'centre';
                    drawPose('centre');
                } else {
                    drawHorizontalFrame(currentHFrame);
                }
            }
            // Option B: horizontal strip h_00…h_12 — smooth left↔right, never UP
            else if (isHorizontalDominant(dx, dy) || (Math.abs(sideAmount) > 0.12 && Math.abs(dx) >= Math.abs(dy) * 0.5)) {
                targetSideAmount = Math.max(-1, Math.min(1, dx / SIDE_FULL_PX));
                const crossing = Math.abs(targetSideAmount - sideAmount) > 0.85;
                sideAmount += (targetSideAmount - sideAmount) * (crossing ? 0.36 : 0.24);

                const targetH = sideAmountToHFrame(sideAmount);
                currentHFrame += (targetH - currentHFrame) * (crossing ? 0.36 : 0.24);

                // Keep 360° index aligned for vertical handoff
                if (sideAmount < -0.05) currentFrame = 0;
                else if (sideAmount > 0.05) currentFrame = 84;

                drawHorizontalFrame(currentHFrame);
            }
            // Vertical / diagonal: existing 360° strip (up / down / corners)
            else {
                targetSideAmount = 0;
                sideAmount += (0 - sideAmount) * 0.3;
                currentHFrame += (H_STRIP_CENTER - currentHFrame) * 0.3;

                let theta = Math.atan2(dy, dx);
                if (theta < 0) theta += Math.PI * 2;

                targetFrame = continuousAngleToFrame(theta);

                if (currentPoseKey === 'centre' || currentPoseKey === 'horizontal') {
                    currentFrame = targetFrame;
                }

                currentPoseKey = 'directional';

                let frameDiff = targetFrame - currentFrame;
                while (frameDiff > TOTAL_FRAMES / 2) frameDiff -= TOTAL_FRAMES;
                while (frameDiff < -TOTAL_FRAMES / 2) frameDiff += TOTAL_FRAMES;

                // Avoid UP sweep when leaving horizontal track
                if (Math.abs(frameDiff) > 50) {
                    const mid =
                        ((currentFrame + frameDiff * 0.5) % TOTAL_FRAMES + TOTAL_FRAMES) % TOTAL_FRAMES;
                    if (mid > 95 && mid < 130) {
                        currentFrame = targetFrame;
                        frameDiff = 0;
                    }
                }

                currentFrame += frameDiff * 0.18;
                while (currentFrame < 0) currentFrame += TOTAL_FRAMES;
                while (currentFrame >= TOTAL_FRAMES) currentFrame -= TOTAL_FRAMES;

                drawPose('directional', currentFrame);
            }
        } else {
            drawPose('directional', targetFrame);
        }

        requestAnimationFrame(loop);
    }

    function startAnimation() {
        if (!animRunning) {
            animRunning = true;
            requestAnimationFrame(loop);
        }
    }

    // Pointer Events Handlers
    function onPointerMove(e) {
        mouseX = e.clientX;
        mouseY = e.clientY;
        lastPointerTime = performance.now();
        if (!hasUserMovedMouse) {
            hasUserMovedMouse = true;
            updateStageRect();
        }
        isMouseActive = true;
        startAnimation();
    }

    function onPointerLeave() {
        isMouseActive = false;
    }

    function onPointerEnter(e) {
        mouseX = e.clientX;
        mouseY = e.clientY;
        lastPointerTime = performance.now();
        if (!hasUserMovedMouse) {
            hasUserMovedMouse = true;
        }
        isMouseActive = true;
        updateStageRect();
        startAnimation();
    }

    // Touch Support
    function onTouchMove(e) {
        if (e.touches && e.touches[0]) {
            mouseX = e.touches[0].clientX;
            mouseY = e.touches[0].clientY;
            lastPointerTime = performance.now();
            if (!hasUserMovedMouse) {
                hasUserMovedMouse = true;
                updateStageRect();
            }
            isMouseActive = true;
            startAnimation();
        }
    }

    function onTouchEnd() {
        isMouseActive = false;
    }

    // Attach listeners
    window.addEventListener('mousemove', onPointerMove, { passive: true });
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('touchmove', onTouchMove, { passive: true });
    window.addEventListener('touchend', onTouchEnd, { passive: true });
    document.addEventListener('mouseleave', onPointerLeave);
    document.addEventListener('mouseenter', onPointerEnter);

    window.addEventListener('resize', updateStageRect, { passive: true });
    window.addEventListener('scroll', updateStageRect, { passive: true });

    // Interaction triggers
    stage.addEventListener('click', () => {
        triggerGreeting();
    });

    stage.addEventListener('pointerenter', () => {
        updateStageRect();
        stage.classList.add('hover-active');
    });

    stage.addEventListener('pointerleave', () => {
        stage.classList.remove('hover-active');
    });

    // Public API for external buttons / nav
    window.setHeroBoyPose = function (direction) {
        if (direction === 'wave' || direction === 'downStraight') {
            triggerGreeting();
        } else if (direction === 'centre' || direction === 'center') {
            hasUserMovedMouse = false;
            isMouseActive = false;
            currentPoseKey = 'centre';
            drawPose('centre');
        } else if (direction === 'midLeft') {
            currentPoseKey = 'midLeft';
            drawPose('midLeft');
        } else if (direction === 'midRight') {
            currentPoseKey = 'midRight';
            drawPose('midRight');
        } else if (direction === 'left') {
            hasUserMovedMouse = true;
            sideAmount = -1;
            targetSideAmount = -1;
            currentHFrame = 0;
            currentFrame = 0;
            drawHorizontalFrame(0);
        } else if (direction === 'right') {
            hasUserMovedMouse = true;
            sideAmount = 1;
            targetSideAmount = 1;
            currentHFrame = H_STRIP_COUNT - 1;
            currentFrame = 84;
            drawHorizontalFrame(H_STRIP_COUNT - 1);
        } else if (direction === 'up') {
            hasUserMovedMouse = true;
            currentPoseKey = 'directional';
            targetFrame = 113.0;
            currentFrame = 113.0;
            drawPose('directional', 113.0);
        } else if (direction === 'down') {
            hasUserMovedMouse = true;
            currentPoseKey = 'directional';
            targetFrame = 36.0;
            currentFrame = 36.0;
            drawPose('directional', 36.0);
        } else {
            hasUserMovedMouse = false;
            isMouseActive = false;
            currentPoseKey = 'centre';
            drawPose('centre');
        }
    };

    // Initial setup: guarantee center coordinates and center pose immediately
    updateStageRect();
    const initCenter = getHeadCenter();
    currentTargetX = initCenter.x;
    currentTargetY = initCenter.y;
    destTargetX = initCenter.x;
    destTargetY = initCenter.y;

    setTimeout(updateStageRect, 100);
    setTimeout(updateStageRect, 500);

    // Initial paint: 100% Center-Facing Pose (Single clean pristine frame)
    currentPoseKey = 'centre';
    drawPose('centre');
    startAnimation();

})();
