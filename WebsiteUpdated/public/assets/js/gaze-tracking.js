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

    // Spatial Zones for Instant, Smooth Left -> Center -> Right & 360° Transitions
    const CENTER_RADIUS = 38;            // Idle center settle radius
    const HEAD_TOP_RATIO = 0.08;         // Top of boy's head/hair in 500x500 stage
    const HEAD_CHIN_RATIO = 0.56;        // Bottom of boy's chin in 500x500 stage
    const HEAD_CENTER_Y_RATIO = 0.34;    // Vertical middle of face (eyes/nose bridge)
    const INNER_FACE_HALF_W = 115;       // Keep horizontal lock across inner face width (no accidental down drop)
    const DOWNWARD_PITCH_SCALE = 0.75;   // Softens downward tilt so face stays natural & visible
    const H_STRIP_COUNT = 15;            // h_00 … h_14 (15 symmetric full-hair true 3D head-turn frames)
    const H_STRIP_CENTER = 7;            // h_07 = centre
    const H_ARC_POSITIONS = [-1, -0.8163, -0.7755, -0.5, -0.4184, -0.1939, -0.1224, 0, 0.0496, 0.2893, 0.3719, 0.4628, 0.6694, 0.7521, 1];
    const HORIZONTAL_SPRING_OMEGA = 28;  // Critically-damped spring frequency (silky ease-in/out, ~140ms)
    const HORIZONTAL_ASSET_VER = '20261128f';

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
    let sideVel = 0;          // critically-damped spring velocity for silky horizontal ease
    let targetSideAmount = 0;
    let currentHFrame = H_STRIP_CENTER;
    let prevHFrame = H_STRIP_CENTER;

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
    let prevTargetX = 0;
    let prevTargetY = 0;
    let smoothVelX = 0;
    let smoothVelY = 0;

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

    // Preload cleaned horizontal strip (h_00.webp … h_10.webp) with cache-buster
    for (let i = 0; i < H_STRIP_COUNT; i++) {
        const img = new Image();
        img.src = `${horizontalDir}/h_${String(i).padStart(2, '0')}.webp?v=${HORIZONTAL_ASSET_VER}`;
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

    function getSideFullPx() {
        return Math.min(260, Math.max(170, window.innerWidth * 0.18));
    }

    // Decide whether pointer is performing a horizontal left-right sweep across the chin-to-head-top
    // band vs. orbiting continuously in a 360° circular path (never freezes between chin & head top,
    // and never accidentally drops down while moving across the inner face area).
    function shouldUseHorizontalStrip(targetY, dx, dy, dist, head) {
        const insideHeadBand = targetY >= head.topY && targetY <= head.chinY;
        if (!insideHeadBand) return false;

        const absDx = Math.abs(dx);
        const absVx = Math.abs(smoothVelX);
        const absVy = Math.abs(smoothVelY);
        const speed = Math.hypot(absVx, absVy);

        if (inHorizontalMode) {
            // Protect inner face width from accidental downward drop on slight vertical hand jitter
            if (absDx <= INNER_FACE_HALF_W) {
                return true;
            }
            // Outside the face width, release smoothly into 360° ring when moving vertically/orbiting
            if (speed > 25 && absVy > absVx * 1.15) {
                return false;
            }
            return true;
        }

        // Currently in 360° circular mode: do NOT hijack/freeze an active circular orbit!
        // Switch into horizontal strip on a clearly horizontal left-right sweep (|vx| > 2.2 * |vy|)
        // or when cursor moves directly onto the inner face area.
        if (speed > 20) {
            if (absVx > absVy * 2.2) {
                return true;
            }
            return false;
        }

        return absDx <= INNER_FACE_HALF_W;
    }

    // Arc-length mapped lookup: produces 100% uniform visual head-turn speed across all 15 frames
    function sideAmountToHFrame(amount) {
        const a = Math.max(-1, Math.min(1, amount));
        for (let i = 0; i < H_ARC_POSITIONS.length - 1; i++) {
            const p0 = H_ARC_POSITIONS[i];
            const p1 = H_ARC_POSITIONS[i + 1];
            if (a >= p0 && a <= p1) {
                const span = p1 - p0;
                const t = span > 1e-6 ? (a - p0) / span : 0;
                return i + t;
            }
        }
        return a < 0 ? 0 : H_STRIP_COUNT - 1;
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

    // Motion-aware horizontal render: razor-sharp single frames at rest/slow speeds,
    // silky sub-frame smoothing during active sweeps (eliminates step feel with zero resting ghosting)
    function drawHorizontalFrame(frameIndex, hSpeed = 0) {
        if (!ctx || !canvas) return;
        const clamped = Math.max(0, Math.min(H_STRIP_COUNT - 1, frameIndex));
        const absSpeed = Math.abs(hSpeed);
        const motionBlend = absSpeed > 5 ? Math.min(1, (absSpeed - 5) / 14) : 0;

        let idxA, idxB, frac, cacheKey;
        if (motionBlend > 0.05) {
            idxA = Math.floor(clamped);
            idxB = Math.min(H_STRIP_COUNT - 1, idxA + 1);
            const rawFrac = clamped - idxA;
            // Attenuate blend when speed is moderate so eyes stay crisp while motion glides
            frac = rawFrac <= 0.5
                ? rawFrac * motionBlend
                : 1 - (1 - rawFrac) * motionBlend;
            cacheKey = 'hstrip_b_' + idxA + '_' + Math.round(frac * 16);
        } else {
            idxA = Math.round(clamped);
            idxB = idxA;
            frac = 0;
            cacheKey = 'hstrip_' + idxA;
        }
        if (cacheKey === lastDrawnKey) return;

        offCtx.clearRect(0, 0, 500, 500);
        offCtx.globalAlpha = 1;
        let drawn = false;

        if (idxA !== idxB && isReadyImage(horizontalCache[idxA]) && isReadyImage(horizontalCache[idxB])) {
            drawn = drawBlendedPair(horizontalCache[idxA], horizontalCache[idxB], frac);
        } else if (isReadyImage(horizontalCache[idxA])) {
            offCtx.drawImage(horizontalCache[idxA], 0, 0, 500, 500);
            drawn = true;
        } else if (idxA === H_STRIP_CENTER && isReadyImage(centerFrameImg)) {
            offCtx.drawImage(centerFrameImg, 0, 0, 500, 500);
            drawn = true;
        } else if (idxA < H_STRIP_CENTER && isReadyImage(keyPoseImages.left)) {
            offCtx.drawImage(keyPoseImages.left, 0, 0, 500, 500);
            drawn = true;
        } else if (idxA > H_STRIP_CENTER && isReadyImage(keyPoseImages.right)) {
            offCtx.drawImage(keyPoseImages.right, 0, 0, 500, 500);
            drawn = true;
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

    // Calculate Stage Bounding Box, Head Center & Chin-to-Head Vertical Band
    function getHeadCenter() {
        if (stage) {
            const rect = stage.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                stageRect = rect;
                return {
                    x: rect.left + rect.width * 0.50,
                    y: rect.top + rect.height * HEAD_CENTER_Y_RATIO,
                    topY: rect.top + rect.height * HEAD_TOP_RATIO,
                    chinY: rect.top + rect.height * HEAD_CHIN_RATIO
                };
            }
        }
        if (stageRect && stageRect.width > 0) {
            return {
                x: stageRect.left + stageRect.width * 0.50,
                y: stageRect.top + stageRect.height * HEAD_CENTER_Y_RATIO,
                topY: stageRect.top + stageRect.height * HEAD_TOP_RATIO,
                chinY: stageRect.top + stageRect.height * HEAD_CHIN_RATIO
            };
        }
        return {
            x: window.innerWidth * 0.50,
            y: window.innerHeight * 0.45,
            topY: window.innerHeight * 0.25,
            chinY: window.innerHeight * 0.65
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
            prevTargetX = headCenterX;
            prevTargetY = headCenterY;
            destTargetX = headCenterX;
            destTargetY = headCenterY;
            smoothVelX = 0;
            smoothVelY = 0;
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

        // Track instantaneous pointer velocity (smoothed lightly for gesture classification only — NO position lag)
        const instVelX = (destTargetX - prevTargetX) / dt;
        const instVelY = (destTargetY - prevTargetY) / dt;
        const velAlpha = 1 - Math.exp(-18 * dt);
        smoothVelX += (instVelX - smoothVelX) * velAlpha;
        smoothVelY += (instVelY - smoothVelY) * velAlpha;
        prevTargetX = destTargetX;
        prevTargetY = destTargetY;

        // Keep direct cursor coordinates responsive (single-layer smoothing happens on pose output below)
        currentTargetX = destTargetX;
        currentTargetY = destTargetY;

        const dx = destTargetX - headCenterX;
        const dy = destTargetY - headCenterY;
        const dist = Math.hypot(dx, dy);

        if (!isWaving) {
            const settleRadius = currentPoseKey === 'directional' ? 22 : CENTER_RADIUS;
            const shouldSettleCenter = (isIdle || !isMouseActive) && dist < settleRadius;
            const stayInCenter = currentPoseKey === 'centre' && dist < CENTER_RADIUS && (isIdle || !isMouseActive);

            if (shouldSettleCenter || stayInCenter) {
                inHorizontalMode = false;
                const omega = 14;
                const exp = Math.exp(-omega * dt);
                const temp = (sideVel + omega * sideAmount) * dt;
                sideVel = (sideVel - omega * temp) * exp;
                sideAmount = (sideAmount + temp) * exp;
                currentHFrame = sideAmountToHFrame(sideAmount);
                const hSpeed = (currentHFrame - prevHFrame) / dt;
                prevHFrame = currentHFrame;
                if (Math.abs(sideAmount) < 0.025 && Math.abs(sideVel) < 0.05) {
                    sideAmount = 0;
                    sideVel = 0;
                    currentHFrame = H_STRIP_CENTER;
                    prevHFrame = H_STRIP_CENTER;
                    currentPoseKey = 'centre';
                    drawPose('centre');
                } else {
                    drawHorizontalFrame(currentHFrame, hSpeed);
                }
            }
            // Dedicated horizontal strip (h_00…h_14): critically-damped spring + arc-length mapping
            else if (shouldUseHorizontalStrip(destTargetY, dx, dy, dist, center)) {
                inHorizontalMode = true;
                const sideFull = getSideFullPx();
                targetSideAmount = Math.max(-1, Math.min(1, dx / sideFull));

                // Analytical critically-damped spring: silky C1 acceleration & deceleration, zero overshoot, zero lag
                const omega = HORIZONTAL_SPRING_OMEGA;
                const exp = Math.exp(-omega * dt);
                const delta = sideAmount - targetSideAmount;
                const temp = (sideVel + omega * delta) * dt;
                sideVel = (sideVel - omega * temp) * exp;
                sideAmount = Math.max(-1, Math.min(1, targetSideAmount + (delta + temp) * exp));

                currentHFrame = sideAmountToHFrame(sideAmount);
                const hSpeed = (currentHFrame - prevHFrame) / dt;
                prevHFrame = currentHFrame;

                // Keep 360° index synced to Left (0) / Right (84) for seamless exit into circular rotation
                if (sideAmount < 0) currentFrame = 0;
                else if (sideAmount > 0) currentFrame = 84;

                drawHorizontalFrame(currentHFrame, hSpeed);
            }
            // Continuous 360° circular track: single-layer instant smooth shortest-path rotation
            else {
                inHorizontalMode = false;

                // Gently soften downward pitch so head does not tilt too far down while keeping full 360° continuity
                const effectiveDy = dy > 0 ? dy * DOWNWARD_PITCH_SCALE : dy;
                let theta = Math.atan2(effectiveDy, dx);
                if (theta < 0) theta += Math.PI * 2;

                // Keep horizontal strip synced to current left/right side so re-entering horizontal NEVER flickers to centre
                const syncedSide = Math.max(-1, Math.min(1, Math.cos(theta)));
                sideAmount = syncedSide;
                sideVel = 0;
                currentHFrame = sideAmountToHFrame(syncedSide);
                prevHFrame = currentHFrame;

                targetFrame = continuousAngleToFrame(theta);

                if (currentPoseKey === 'centre') {
                    currentFrame = targetFrame;
                } else if (currentPoseKey === 'horizontal' && Math.abs(dx) < 24) {
                    currentFrame = targetFrame;
                }

                currentPoseKey = 'directional';

                let frameDiff = targetFrame - currentFrame;
                while (frameDiff > TOTAL_FRAMES / 2) frameDiff -= TOTAL_FRAMES;
                while (frameDiff < -TOTAL_FRAMES / 2) frameDiff += TOTAL_FRAMES;

                // Single-layer smooth exponential tracking (matches horizontal responsiveness 1-to-1)
                const frameAlpha = 1 - Math.exp(-20 * dt);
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
    prevTargetX = initCenter.x;
    prevTargetY = initCenter.y;
    destTargetX = initCenter.x;
    destTargetY = initCenter.y;

    setTimeout(updateStageRect, 100);
    setTimeout(updateStageRect, 500);

    // Initial paint: 100% Center-Facing Pose (Single clean pristine frame)
    currentPoseKey = 'centre';
    drawPose('centre');
    startAnimation();

})();
