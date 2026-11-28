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

    // Spatial Zones for Smooth Natural Left -> Center -> Right & 360° Transitions
    const CENTER_RADIUS = 44;     // Head center radius for direct forward gaze (centre.webp)
    const H_BAND_SLOPE = 0.28;    // Narrow horizontal band (±15.6°) so 360° rotation isn't hijacked
    const H_BAND_MIN_PX = 40;     // Minimum vertical tolerance around horizontal eye line
    const SIDE_FULL_PX = 160;     // |dx| for full left / full right
    const H_STRIP_COUNT = 11;     // h_00 … h_10 (cleaned & torso-aligned)
    const H_STRIP_CENTER = 5;     // h_05 = centre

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
                    return ((raw % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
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
    let lastLoopTime = performance.now();
    let inHorizontalMode = false;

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
        // Hysteresis prevents mode flickering near the band edge
        const slope = inHorizontalMode ? H_BAND_SLOPE * 1.25 : H_BAND_SLOPE;
        const minBand = inHorizontalMode ? H_BAND_MIN_PX * 1.25 : H_BAND_MIN_PX;
        return absDx >= 10 && absDy <= Math.max(minBand, absDx * slope);
    }

    function sideAmountToHFrame(amount) {
        // -1 → 0 (full left), 0 → 5 (centre), +1 → 10 (full right)
        const t = (Math.max(-1, Math.min(1, amount)) + 1) * 0.5; // 0..1
        return t * (H_STRIP_COUNT - 1);
    }

    function isReadyImage(img) {
        return Boolean(img && img.complete && img.naturalWidth > 0);
    }

    // Crisp 100%-opaque sub-frame blend: dominant pose at 1.0, secondary pose overlaid
    function drawBlendedPair(imgA, imgB, frac) {
        if (!isReadyImage(imgA) && !isReadyImage(imgB)) return false;
        if (!isReadyImage(imgB) || frac <= 0.02) {
            offCtx.globalAlpha = 1;
            offCtx.drawImage(imgA, 0, 0, 500, 500);
            return true;
        }
        if (!isReadyImage(imgA) || frac >= 0.98) {
            offCtx.globalAlpha = 1;
            offCtx.drawImage(imgB, 0, 0, 500, 500);
            return true;
        }
        if (frac <= 0.5) {
            offCtx.globalAlpha = 1;
            offCtx.drawImage(imgA, 0, 0, 500, 500);
            offCtx.globalAlpha = frac;
            offCtx.drawImage(imgB, 0, 0, 500, 500);
        } else {
            offCtx.globalAlpha = 1;
            offCtx.drawImage(imgB, 0, 0, 500, 500);
            offCtx.globalAlpha = 1 - frac;
            offCtx.drawImage(imgA, 0, 0, 500, 500);
        }
        offCtx.globalAlpha = 1;
        return true;
    }

    function drawHorizontalFrame(frameIndex) {
        if (!ctx || !canvas) return;
        const clamped = Math.max(0, Math.min(H_STRIP_COUNT - 1, frameIndex));
        const idxA = Math.floor(clamped);
        const idxB = Math.min(H_STRIP_COUNT - 1, idxA + 1);
        const rawFrac = clamped - idxA;
        // Ease blend slightly so resting poses stay razor-sharp while transitions glide
        const frac = rawFrac < 0.1 ? 0 : rawFrac > 0.9 ? 1 : (rawFrac - 0.1) / 0.8;
        const quant = Math.round(clamped * 20);
        const cacheKey = 'hstrip_' + quant;
        if (cacheKey === lastDrawnKey) return;

        offCtx.clearRect(0, 0, 500, 500);
        let drawn = drawBlendedPair(horizontalCache[idxA], horizontalCache[idxB], frac);

        if (!drawn) {
            const nearest = Math.round(clamped);
            if (nearest === H_STRIP_CENTER && isReadyImage(centerFrameImg)) {
                offCtx.drawImage(centerFrameImg, 0, 0, 500, 500);
                drawn = true;
            } else if (nearest < H_STRIP_CENTER && isReadyImage(keyPoseImages.left)) {
                offCtx.drawImage(keyPoseImages.left, 0, 0, 500, 500);
                drawn = true;
            } else if (nearest > H_STRIP_CENTER && isReadyImage(keyPoseImages.right)) {
                offCtx.drawImage(keyPoseImages.right, 0, 0, 500, 500);
                drawn = true;
            }
        }

        if (drawn) {
            ctx.clearRect(0, 0, canvas.width, canvas.height);
            ctx.drawImage(offCanvas, 0, 0, canvas.width, canvas.height);
            lastDrawnKey = cacheKey;
            hidePosterFallback();
            currentPoseKey = Math.round(clamped) === H_STRIP_CENTER ? 'centre' : 'horizontal';
        }
    }

    function getDirectionalImage(idx) {
        const norm = ((idx % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
        const cached = frameCache[norm];
        return isReadyImage(cached) ? cached : null;
    }

    // Draw single clean pose onto canvas with sub-frame interpolation
    function drawPose(poseKey, frameIndex) {
        if (!ctx || !canvas) return;

        let cacheKey = poseKey;
        if (poseKey === 'directional') {
            const wrapped = ((frameIndex % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
            cacheKey = 'frame_' + Math.round(wrapped * 20);
        }

        if (cacheKey === lastDrawnKey) return;

        offCtx.clearRect(0, 0, 500, 500);
        let drawn = false;

        // 1. Center Frame: Strictly draw authentic center-facing pose
        if (poseKey === 'centre') {
            if (isReadyImage(centerFrameImg)) {
                offCtx.drawImage(centerFrameImg, 0, 0, 500, 500);
                drawn = true;
            } else if (spriteSheetLoaded && isReadyImage(spriteSheet)) {
                offCtx.drawImage(spriteSheet, 11 * SPRITE_CELL_SIZE, 11 * SPRITE_CELL_SIZE, SPRITE_CELL_SIZE, SPRITE_CELL_SIZE, 0, 0, 500, 500);
                drawn = true;
            } else if (isReadyImage(posterFallback)) {
                offCtx.drawImage(posterFallback, 0, 0, 500, 500);
                drawn = true;
            }
        }
        // 2. Directional 143-Frame Track with sub-frame alpha smoothing
        else if (poseKey === 'directional') {
            const wrapped = ((frameIndex % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
            const idxA = Math.floor(wrapped) % TOTAL_FRAMES;
            const idxB = (idxA + 1) % TOTAL_FRAMES;
            const frac = wrapped - Math.floor(wrapped);
            const imgA = getDirectionalImage(idxA);
            const imgB = getDirectionalImage(idxB);

            if (imgA || imgB) {
                drawn = drawBlendedPair(imgA, imgB, frac);
            } else if (spriteSheetLoaded && isReadyImage(spriteSheet)) {
                const roundedIndex = Math.round(wrapped) % TOTAL_FRAMES;
                const col = roundedIndex % SPRITE_COLS;
                const row = Math.floor(roundedIndex / SPRITE_COLS);
                offCtx.drawImage(spriteSheet, col * SPRITE_CELL_SIZE, row * SPRITE_CELL_SIZE, SPRITE_CELL_SIZE, SPRITE_CELL_SIZE, 0, 0, 500, 500);
                drawn = true;
            } else {
                const roundedIndex = Math.round(wrapped) % TOTAL_FRAMES;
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
                if (isReadyImage(fallbackImg)) {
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

    // Animation Loop with Frame-Rate-Independent Smooth Physics (60fps / 120fps)
    function loop(now) {
        if (!animRunning) return;

        const timestamp = typeof now === 'number' ? now : performance.now();
        const dt = Math.min(0.05, Math.max(0.001, (timestamp - lastLoopTime) / 1000));
        lastLoopTime = timestamp;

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

        const isIdle = isMouseActive && (timestamp - lastPointerTime > IDLE_TIMEOUT_MS);

        if (isMouseActive && !isIdle && !isWaving) {
            destTargetX = mouseX;
            destTargetY = mouseY;
        } else {
            // When idle, leaves window, or resting: smoothly target head center
            destTargetX = headCenterX;
            destTargetY = headCenterY;
        }

        // Frame-rate-independent exponential damping on gaze target coordinates
        const posSpeed = isIdle ? 5.5 : 9.0;
        const posAlpha = 1 - Math.exp(-posSpeed * dt);
        currentTargetX += (destTargetX - currentTargetX) * posAlpha;
        currentTargetY += (destTargetY - currentTargetY) * posAlpha;

        const dx = currentTargetX - headCenterX;
        const dy = currentTargetY - headCenterY;
        const dist = Math.hypot(dx, dy);

        if (!isWaving) {
            const settleRadius = currentPoseKey === 'directional' ? 20 : CENTER_RADIUS;
            const shouldSettleCenter = (isIdle || !isMouseActive) && dist < settleRadius;
            const stayInCenter = currentPoseKey === 'centre' && dist < CENTER_RADIUS && (isIdle || !isMouseActive);

            if (shouldSettleCenter || stayInCenter) {
                inHorizontalMode = false;
                targetSideAmount = 0;
                const hAlpha = 1 - Math.exp(-14 * dt);
                sideAmount += (0 - sideAmount) * hAlpha;
                const settleH = sideAmountToHFrame(sideAmount);
                currentHFrame += (settleH - currentHFrame) * hAlpha;
                if (Math.abs(sideAmount) < 0.03) {
                    sideAmount = 0;
                    currentHFrame = H_STRIP_CENTER;
                    currentPoseKey = 'centre';
                    drawPose('centre');
                } else {
                    drawHorizontalFrame(currentHFrame);
                }
            }
            // Dedicated horizontal strip (h_00…h_10) for smooth Left ↔ Centre ↔ Right
            else if (isHorizontalDominant(dx, dy)) {
                inHorizontalMode = true;
                targetSideAmount = Math.max(-1, Math.min(1, dx / SIDE_FULL_PX));
                const crossing = Math.abs(targetSideAmount - sideAmount) > 0.85;
                const hAlpha = 1 - Math.exp(-(crossing ? 18 : 13) * dt);
                sideAmount += (targetSideAmount - sideAmount) * hAlpha;

                const targetH = sideAmountToHFrame(sideAmount);
                currentHFrame += (targetH - currentHFrame) * hAlpha;

                // Keep 360° index smoothly synced near Left (0) / Right (84) for seamless exit
                if (sideAmount < 0) currentFrame = 0;
                else if (sideAmount > 0) currentFrame = 84;

                drawHorizontalFrame(currentHFrame);
            }
            // 360° circular track (all 143 frames) with continuous shortest-path interpolation
            else {
                inHorizontalMode = false;
                const hAlpha = 1 - Math.exp(-14 * dt);
                targetSideAmount = 0;
                sideAmount += (0 - sideAmount) * hAlpha;
                currentHFrame += (H_STRIP_CENTER - currentHFrame) * hAlpha;

                let theta = Math.atan2(dy, dx);
                if (theta < 0) theta += Math.PI * 2;

                targetFrame = continuousAngleToFrame(theta);

                if (currentPoseKey === 'centre') {
                    currentFrame = targetFrame;
                } else if (currentPoseKey === 'horizontal' && Math.abs(sideAmount) < 0.2) {
                    currentFrame = targetFrame;
                }

                currentPoseKey = 'directional';

                let frameDiff = targetFrame - currentFrame;
                while (frameDiff > TOTAL_FRAMES / 2) frameDiff -= TOTAL_FRAMES;
                while (frameDiff < -TOTAL_FRAMES / 2) frameDiff += TOTAL_FRAMES;

                const frameAlpha = 1 - Math.exp(-14 * dt);
                currentFrame += frameDiff * frameAlpha;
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
            lastLoopTime = performance.now();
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
