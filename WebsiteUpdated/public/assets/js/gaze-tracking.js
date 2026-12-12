/**
 * Chalkbyte Interactive Character — Continuous Gaze Tracking Engine
 *
 * Single coherent control model:
 *  - Smoothed mouse → polar (angle, radius) around the head
 *  - Near-equator yaw → dense 51-frame horizontal strip (left↔right)
 *  - Near-meridian pitch → dense 51-frame vertical strip (up↔down)
 *  - Diagonals → 143-frame circular track
 *  - Pitch/yaw hysteresis prevents strip↔ring thrashing
 *  - Single opaque frame draws only (no alpha blend / ghosting)
 *  - Equator ends: frame_000 / frame_084 ↔ h_00 / h_50
 */

(() => {
    'use strict';

    const stage = document.getElementById('hero-boy-stage') || document.getElementById('stage');
    const canvas = document.getElementById('gazeCanvas');
    const posterFallback = document.getElementById('gazeFallback');

    if (!stage || !canvas) {
        console.warn('Gaze tracking stage or canvas missing from DOM.');
        return;
    }

    // Crisp canvas: match CSS size × devicePixelRatio, draw in logical 500×500 space
    const LOGIC_SIZE = 500;
    const ctx = canvas.getContext('2d', { alpha: true });
    if (!ctx) {
        console.warn('Gaze tracking canvas context unavailable.');
        return;
    }

    const offCanvas = document.createElement('canvas');
    offCanvas.width = LOGIC_SIZE;
    offCanvas.height = LOGIC_SIZE;
    const offCtx = offCanvas.getContext('2d', { alpha: true });

    function configureCtx(c) {
        c.imageSmoothingEnabled = true;
        if ('imageSmoothingQuality' in c) c.imageSmoothingQuality = 'high';
    }
    configureCtx(ctx);
    configureCtx(offCtx);

    let hasDrawnOnce = false;

    function syncCanvasResolution() {
        const dpr = Math.min(2, window.devicePixelRatio || 1);
        const cssW = canvas.clientWidth || stage.clientWidth || LOGIC_SIZE;
        const cssH = canvas.clientHeight || stage.clientHeight || LOGIC_SIZE;
        const tw = Math.max(1, Math.round(cssW * dpr));
        const th = Math.max(1, Math.round(cssH * dpr));
        const sizeChanged = canvas.width !== tw || canvas.height !== th;
        if (sizeChanged) {
            canvas.width = tw;
            canvas.height = th;
            configureCtx(ctx);
        }
        // Map drawing so logical coords stay 0..500 regardless of backing-store size
        ctx.setTransform(tw / LOGIC_SIZE, 0, 0, th / LOGIC_SIZE, 0, 0);

        if (sizeChanged && hasDrawnOnce) {
            // Assigning canvas.width/height clears the backing store; immediately restore last frame
            ctx.save();
            ctx.globalAlpha = 1;
            ctx.globalCompositeOperation = 'source-over';
            ctx.drawImage(offCanvas, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            ctx.restore();
            lastDrawnKey = '';
        }
    }
    syncCanvasResolution();

    // --- Config ----------------------------------------------------------------
    const TOTAL_FRAMES = 143;
    const SPRITE_COLS = 12;
    const SPRITE_ROWS = 12;
    const SPRITE_CELL_SIZE = 320;
    const IDLE_TIMEOUT_MS = 1400;

    const CENTER_RADIUS_ENTER = 42;
    const CENTER_RADIUS_EXIT = 60;
    const HEAD_TOP_RATIO = 0.08;
    const HEAD_CHIN_RATIO = 0.56;
    const HEAD_CENTER_Y_RATIO = 0.34;
    const DOWNWARD_PITCH_SCALE = 0.78;

    // Pitch / yaw hysteresis for strip ↔ ring
    const PITCH_ENTER_STRIP = 0.24;   // enter horizontal when |pitch| below this
    const PITCH_EXIT_STRIP = 0.42;    // leave horizontal only when |pitch| above this
    const YAW_ENTER_VSTRIP = 0.22;    // enter vertical when |yaw| below this
    const YAW_EXIT_VSTRIP = 0.36;
    const INNER_FACE_HALF_W = 135;
    const OUTER_RING_LOCK_RATIO = 0.94; // beyond this radius, circular 360° ring owns perimeter sweeps

    // Dense strips (Option B): 51 frames each — circle-like smoothness on axes
    const H_STRIP_COUNT = 51;         // h_00 … h_50 (left → centre → right)
    const H_STRIP_CENTER = 25;
    const V_STRIP_COUNT = 51;         // v_00 … v_50 (up → centre → down)
    const V_STRIP_CENTER = 25;
    const AXIS_SPRING_OMEGA = 26;
    const FRAME_TRACK_OMEGA = 20;
    const MOUSE_SMOOTH_OMEGA = 26;
    const STRIP_ASSET_VER = '20261211logo1';

    // --- Assets ----------------------------------------------------------------
    let spriteSheet = new Image();
    let spriteSheetLoaded = false;
    const spriteSheetSrc = stage.getAttribute('data-spritesheet') || '/assets/images/gaze/spritesheet.webp';

    const frameCache = new Array(TOTAL_FRAMES + 1);
    let framesLoadedCount = 0;
    const framesDir = stage.getAttribute('data-frames-dir') || '/assets/images/gaze/frames';

    const horizontalDir = stage.getAttribute('data-horizontal-dir') || '/assets/images/gaze/horizontal';
    const verticalDir = stage.getAttribute('data-vertical-dir') || '/assets/images/gaze/vertical';
    const horizontalCache = new Array(H_STRIP_COUNT);
    const verticalCache = new Array(V_STRIP_COUNT);
    let horizontalLoaded = 0;
    let verticalLoaded = 0;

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
            keyFramesMap = { ...keyFramesMap, ...JSON.parse(framesAttr.trim()) };
        } catch (e) {
            console.warn('Could not parse data-frames attribute:', e);
        }
    }

    const keyPoseImages = {};
    Object.keys(keyFramesMap).forEach((key) => {
        const img = new Image();
        img.src = keyFramesMap[key];
        keyPoseImages[key] = img;
    });
    const centerFrameImg = keyPoseImages.centre;

    function hidePosterFallback() {
        // Hide immediately — fading poster under canvas causes a second visible face
        if (posterFallback && canvas.clientWidth > 0 && canvas.clientHeight > 0) {
            posterFallback.style.opacity = '0';
            posterFallback.style.visibility = 'hidden';
            posterFallback.style.pointerEvents = 'none';
            posterFallback.style.display = 'none';
        }
    }

    centerFrameImg.onload = () => {
        if (currentPoseKey === 'centre') {
            lastDrawnKey = '';
            drawPose('centre');
        }
    };
    if (posterFallback) {
        posterFallback.addEventListener('load', () => {
            if (!hasDrawnOnce && currentPoseKey === 'centre') {
                lastDrawnKey = '';
                drawPose('centre');
            }
        });
    }

    /**
     * 360° clockwise from Right=0:
     * R 84 → DR 61 → D 36 → DL 22 → L 0/143 → UL 132 → U 113 → UR 96 → R 84
     */
    function continuousAngleToFrame(thetaClockwise) {
        let t = thetaClockwise;
        while (t < 0) t += Math.PI * 2;
        while (t >= Math.PI * 2) t -= Math.PI * 2;

        const lower = [
            { a: 0.0, f: 84.0 },
            { a: 0.25 * Math.PI, f: 61.0 },
            { a: 0.5 * Math.PI, f: 36.0 },
            { a: 0.75 * Math.PI, f: 22.0 },
            { a: Math.PI, f: 0.0 }
        ];
        const upper = [
            { a: Math.PI, f: 143.0 },
            { a: 1.25 * Math.PI, f: 132.0 },
            { a: 1.5 * Math.PI, f: 113.0 },
            { a: 1.75 * Math.PI, f: 96.0 },
            { a: 2.0 * Math.PI, f: 84.0 }
        ];
        const sub = t < Math.PI ? lower : upper;
        for (let i = 0; i < sub.length - 1; i++) {
            if (t >= sub[i].a && t <= sub[i + 1].a) {
                const u = (t - sub[i].a) / (sub[i + 1].a - sub[i].a);
                const raw = sub[i].f + u * (sub[i + 1].f - sub[i].f);
                return ((raw % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
            }
        }
        return t < Math.PI ? 0.0 : 84.0;
    }

    // --- Runtime state ---------------------------------------------------------
    let currentPoseKey = 'centre';
    let currentFrame = 0.0;
    let targetFrame = 0.0;

    let sideAmount = 0;
    let sideVel = 0;
    let targetSideAmount = 0;
    let currentHFrame = H_STRIP_CENTER;
    let prevHFrame = H_STRIP_CENTER;

    let pitchAmount = 0; // -1 up … 0 centre … +1 down
    let pitchVel = 0;
    let targetPitchAmount = 0;
    let currentVFrame = V_STRIP_CENTER;
    let prevVFrame = V_STRIP_CENTER;

    let smoothMouseX = 0;
    let smoothMouseY = 0;
    let destMouseX = 0;
    let destMouseY = 0;
    let mouseInitialized = false;

    let lastDrawnKey = '';
    let lastLoopTime = performance.now();
    let inHorizontalMode = false;
    let inVerticalMode = false;
    let inCenterMode = true;
    let smoothVelX = 0;
    let smoothVelY = 0;
    let prevDestX = 0;
    let prevDestY = 0;

    let stageRect = null;
    let isMouseActive = false;
    let hasUserMovedMouse = false;
    let lastPointerTime = 0;
    let rawMouseX = 0;
    let rawMouseY = 0;
    let animRunning = false;

    spriteSheet.onload = () => {
        spriteSheetLoaded = true;
        lastDrawnKey = '';
        if (currentPoseKey === 'centre') drawPose('centre');
        else drawPose(currentPoseKey, currentFrame);
        startDensePreload();
    };
    spriteSheet.onerror = () => {
        startDensePreload();
    };
    spriteSheet.src = spriteSheetSrc.includes('?')
        ? `${spriteSheetSrc}&v=${STRIP_ASSET_VER}`
        : `${spriteSheetSrc}?v=${STRIP_ASSET_VER}`;

    // Controlled background preload queue so single-threaded dev servers & mobile radios never drop sockets
    let densePreloadStarted = false;
    function startDensePreload() {
        if (densePreloadStarted) return;
        densePreloadStarted = true;

        const queue = [];
        for (let i = 0; i < H_STRIP_COUNT; i++) {
            queue.push({
                src: `${horizontalDir}/h_${String(i).padStart(2, '0')}.webp?v=${STRIP_ASSET_VER}`,
                onDone: (img) => { horizontalCache[i] = img; horizontalLoaded++; }
            });
        }
        for (let i = 0; i < V_STRIP_COUNT; i++) {
            queue.push({
                src: `${verticalDir}/v_${String(i).padStart(2, '0')}.webp?v=${STRIP_ASSET_VER}`,
                onDone: (img) => { verticalCache[i] = img; verticalLoaded++; }
            });
        }
        for (let i = 0; i < TOTAL_FRAMES; i++) {
            queue.push({
                src: `${framesDir}/frame_${String(i).padStart(3, '0')}.webp?v=${STRIP_ASSET_VER}`,
                onDone: (img) => { frameCache[i] = img; framesLoadedCount++; }
            });
        }

        let cursor = 0;
        const CONCURRENCY = 6;
        function pump() {
            if (cursor >= queue.length) return;
            const job = queue[cursor++];
            const img = new Image();
            const finish = () => {
                job.onDone(img);
                pump();
            };
            img.onload = () => {
                if (typeof img.decode === 'function') {
                    img.decode().then(finish).catch(finish);
                } else {
                    finish();
                }
            };
            img.onerror = finish;
            img.src = job.src;
        }
        for (let w = 0; w < CONCURRENCY; w++) pump();
    }
    setTimeout(startDensePreload, 350);

    function getSideFullPx() {
        return Math.min(260, Math.max(170, window.innerWidth * 0.18));
    }

    // Linear map: -1 → 0, 0 → center, +1 → last (dense 51-frame strips)
    function amountToStripFrame(amount, count, centerIndex) {
        const a = Math.max(-1, Math.min(1, amount));
        if (a <= 0) return centerIndex + a * centerIndex;
        return centerIndex + a * (count - 1 - centerIndex);
    }

    function sideAmountToHFrame(amount) {
        return amountToStripFrame(amount, H_STRIP_COUNT, H_STRIP_CENTER);
    }

    function pitchAmountToVFrame(amount) {
        // amount: -1 up … 0 centre … +1 down
        return amountToStripFrame(amount, V_STRIP_COUNT, V_STRIP_CENTER);
    }

    function isReadyImage(img) {
        return Boolean(img && img.complete && img.naturalWidth > 0);
    }

    /**
     * Pitch-aware horizontal strip decision with hysteresis.
     * Owns inner left↔centre↔right sweeps; yields outer perimeter sweeps to the 143-frame ring.
     */
    function shouldUseHorizontalStrip(normPitch, absDx, absVy, absVx, speed, dist, sideFull) {
        const absPitch = Math.abs(normPitch);
        const outerRing = dist > sideFull * OUTER_RING_LOCK_RATIO;

        if (inVerticalMode) return false;

        if (inHorizontalMode) {
            // If cursor drifted out beyond perimeter AND is moving vertically along the side, hand off smoothly to ring
            if (outerRing && absPitch > 0.16 && (absVy > absVx * 0.9 || absPitch > 0.28)) return false;
            if (absPitch <= PITCH_EXIT_STRIP) return true;
            if (absDx <= INNER_FACE_HALF_W && absPitch <= PITCH_EXIT_STRIP + 0.14) return true;
            if (speed > 30 && absVy > absVx * 1.05 && absPitch > PITCH_EXIT_STRIP) return false;
            return absPitch <= PITCH_EXIT_STRIP + 0.05;
        }

        // Do not yank outer perimeter sweeps (left/right side up-down) off the 360° ring
        if (outerRing) return false;
        if (absPitch > PITCH_ENTER_STRIP) return false;
        if (currentPoseKey === 'directional') {
            if (dist > sideFull * 0.72) return false;
            return absDx <= INNER_FACE_HALF_W && absPitch <= 0.18 && (absVx > absVy * 1.6 || speed < 12);
        }
        if (absDx <= INNER_FACE_HALF_W && absPitch <= PITCH_ENTER_STRIP) return true;
        return speed > 18 && absVx > absVy * 1.8;
    }

    /**
     * Yaw-aware vertical strip decision with hysteresis (up↔centre↔down dense path).
     * Owns inner vertical sweeps; yields outer top-navbar / bottom sweeps to the 143-frame ring.
     */
    function shouldUseVerticalStrip(normYaw, absPitch, absDx, absVy, absVx, speed, dist, sideFull) {
        const absYaw = Math.abs(normYaw);
        const outerRing = dist > sideFull * OUTER_RING_LOCK_RATIO;

        if (inHorizontalMode) return false;

        if (inVerticalMode) {
            // If cursor is out at top navbar or bottom edge and sweeping horizontally, hand off smoothly to ring
            if (outerRing && absYaw > 0.16 && (absVx > absVy * 0.9 || absYaw > 0.26)) return false;
            if (absYaw <= YAW_EXIT_VSTRIP) return true;
            if (absPitch >= 0.2 && absYaw <= YAW_EXIT_VSTRIP + 0.10) return true;
            if (speed > 30 && absVx > absVy * 1.05 && absYaw > YAW_EXIT_VSTRIP) return false;
            return absYaw <= YAW_EXIT_VSTRIP + 0.04;
        }

        // Do not yank outer top/bottom horizontal sweeps off the 360° ring
        if (outerRing) return false;
        if (absYaw > YAW_ENTER_VSTRIP) return false;
        if (absPitch < 0.18) return false;
        if (currentPoseKey === 'directional') {
            if (dist > sideFull * 0.72) return false;
            return absDx <= INNER_FACE_HALF_W * 0.85 && absYaw <= 0.16 && (absVy > absVx * 1.6 || speed < 12);
        }
        if (absDx <= INNER_FACE_HALF_W * 0.85 && absPitch >= 0.18) return true;
        return speed > 18 && absVy > absVx * 1.8;
    }

    function blitOffscreen() {
        syncCanvasResolution();
        // Clear full backing store (not just logical space) so no prior pose remains
        ctx.save();
        ctx.setTransform(1, 0, 0, 1, 0, 0);
        ctx.globalAlpha = 1;
        ctx.globalCompositeOperation = 'copy';
        ctx.clearRect(0, 0, canvas.width, canvas.height);
        ctx.restore();
        ctx.globalAlpha = 1;
        ctx.globalCompositeOperation = 'source-over';
        ctx.drawImage(offCanvas, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
        hasDrawnOnce = true;
        hidePosterFallback();
    }

    function clearOffscreen() {
        offCtx.save();
        offCtx.setTransform(1, 0, 0, 1, 0, 0);
        offCtx.globalCompositeOperation = 'copy';
        offCtx.clearRect(0, 0, offCanvas.width, offCanvas.height);
        offCtx.restore();
        offCtx.globalAlpha = 1;
        offCtx.globalCompositeOperation = 'source-over';
    }

    /** ONE opaque strip frame — never alpha-stack (prevents overlapping faces). */
    function drawHorizontalFrame(frameIndex) {
        const clamped = Math.max(0, Math.min(H_STRIP_COUNT - 1, frameIndex));
        const idx = Math.round(clamped);
        const cacheKey = 'hstrip_' + idx;
        if (cacheKey === lastDrawnKey) return;

        clearOffscreen();
        let drawn = false;
        if (isReadyImage(horizontalCache[idx])) {
            offCtx.drawImage(horizontalCache[idx], 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            drawn = true;
        } else if (idx === H_STRIP_CENTER && isReadyImage(centerFrameImg)) {
            offCtx.drawImage(centerFrameImg, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            drawn = true;
        } else if (idx < H_STRIP_CENTER && isReadyImage(keyPoseImages.left)) {
            offCtx.drawImage(keyPoseImages.left, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            drawn = true;
        } else if (idx > H_STRIP_CENTER && isReadyImage(keyPoseImages.right)) {
            offCtx.drawImage(keyPoseImages.right, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            drawn = true;
        }

        if (drawn) {
            blitOffscreen();
            lastDrawnKey = cacheKey;
            currentPoseKey = idx === H_STRIP_CENTER ? 'centre' : 'horizontal';
        }
    }

    function drawVerticalFrame(frameIndex) {
        const clamped = Math.max(0, Math.min(V_STRIP_COUNT - 1, frameIndex));
        const idx = Math.round(clamped);
        const cacheKey = 'vstrip_' + idx;
        if (cacheKey === lastDrawnKey) return;

        clearOffscreen();
        let drawn = false;
        if (isReadyImage(verticalCache[idx])) {
            offCtx.drawImage(verticalCache[idx], 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            drawn = true;
        } else if (idx === V_STRIP_CENTER && isReadyImage(centerFrameImg)) {
            offCtx.drawImage(centerFrameImg, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            drawn = true;
        } else if (idx < V_STRIP_CENTER && isReadyImage(keyPoseImages.up)) {
            offCtx.drawImage(keyPoseImages.up, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            drawn = true;
        } else if (idx > V_STRIP_CENTER && isReadyImage(keyPoseImages.down)) {
            offCtx.drawImage(keyPoseImages.down, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
            drawn = true;
        }

        if (drawn) {
            blitOffscreen();
            lastDrawnKey = cacheKey;
            currentPoseKey = idx === V_STRIP_CENTER ? 'centre' : 'vertical';
        }
    }

    function getDirectionalImage(idx) {
        const norm = ((idx % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
        const cached = frameCache[norm];
        return isReadyImage(cached) ? cached : null;
    }

    function drawPose(poseKey, frameIndex) {
        let cacheKey = poseKey;
        if (poseKey === 'directional') {
            const wrapped = ((frameIndex % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
            // Nearest-frame cache (no sub-frame alpha) keeps right→down sharp
            cacheKey = 'frame_' + Math.round(wrapped);
        }
        if (cacheKey === lastDrawnKey) return;

        offCtx.save();
        offCtx.setTransform(1, 0, 0, 1, 0, 0);
        offCtx.globalCompositeOperation = 'copy';
        offCtx.clearRect(0, 0, offCanvas.width, offCanvas.height);
        offCtx.restore();
        offCtx.globalAlpha = 1;
        offCtx.globalCompositeOperation = 'source-over';
        let drawn = false;

        if (poseKey === 'centre') {
            if (isReadyImage(centerFrameImg)) {
                offCtx.drawImage(centerFrameImg, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
                drawn = true;
            } else if (spriteSheetLoaded && isReadyImage(spriteSheet)) {
                // Avoid upscaling soft spritesheet unless nothing else is ready
                offCtx.drawImage(
                    spriteSheet,
                    11 * SPRITE_CELL_SIZE,
                    11 * SPRITE_CELL_SIZE,
                    SPRITE_CELL_SIZE,
                    SPRITE_CELL_SIZE,
                    0,
                    0,
                    LOGIC_SIZE,
                    LOGIC_SIZE
                );
                drawn = true;
            } else if (isReadyImage(posterFallback)) {
                offCtx.drawImage(posterFallback, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
                drawn = true;
            }
        } else if (poseKey === 'directional') {
            const wrapped = ((frameIndex % TOTAL_FRAMES) + TOTAL_FRAMES) % TOTAL_FRAMES;
            // Nearest frame only — 143 frames are dense enough; alpha blend caused BUG 3 blur
            const nearest = Math.round(wrapped) % TOTAL_FRAMES;
            const img = getDirectionalImage(nearest);

            if (img) {
                offCtx.drawImage(img, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
                drawn = true;
            } else if (spriteSheetLoaded && isReadyImage(spriteSheet)) {
                const col = nearest % SPRITE_COLS;
                const row = Math.floor(nearest / SPRITE_COLS);
                offCtx.drawImage(
                    spriteSheet,
                    col * SPRITE_CELL_SIZE,
                    row * SPRITE_CELL_SIZE,
                    SPRITE_CELL_SIZE,
                    SPRITE_CELL_SIZE,
                    0,
                    0,
                    LOGIC_SIZE,
                    LOGIC_SIZE
                );
                drawn = true;
            } else {
                let cardinalKey = 'centre';
                if (nearest >= 18 && nearest <= 26) cardinalKey = 'lowerLeft';
                else if (nearest >= 27 && nearest <= 45) cardinalKey = 'down';
                else if (nearest >= 51 && nearest <= 70) cardinalKey = 'lowerRight';
                else if (nearest >= 71 && nearest <= 90) cardinalKey = 'right';
                else if (nearest >= 91 && nearest <= 105) cardinalKey = 'upRight';
                else if (nearest >= 106 && nearest <= 120) cardinalKey = 'up';
                else if (nearest >= 121 && nearest <= 137) cardinalKey = 'upLeft';
                else if (nearest <= 6 || nearest >= 138) cardinalKey = 'left';

                const fallbackImg = keyPoseImages[cardinalKey] || centerFrameImg;
                if (isReadyImage(fallbackImg)) {
                    offCtx.drawImage(fallbackImg, 0, 0, LOGIC_SIZE, LOGIC_SIZE);
                    drawn = true;
                }
            }
        }

        if (drawn) {
            blitOffscreen();
            lastDrawnKey = cacheKey;
        }
    }

    function lookCenter() {
        const center = getHeadCenter();
        hasUserMovedMouse = false;
        isMouseActive = false;
        inHorizontalMode = false;
        inVerticalMode = false;
        inCenterMode = true;
        sideAmount = 0;
        sideVel = 0;
        targetSideAmount = 0;
        currentHFrame = H_STRIP_CENTER;
        prevHFrame = H_STRIP_CENTER;
        pitchAmount = 0;
        pitchVel = 0;
        targetPitchAmount = 0;
        currentVFrame = V_STRIP_CENTER;
        prevVFrame = V_STRIP_CENTER;
        smoothMouseX = center.x;
        smoothMouseY = center.y;
        destMouseX = center.x;
        destMouseY = center.y;
        prevDestX = center.x;
        prevDestY = center.y;
        smoothVelX = 0;
        smoothVelY = 0;
        mouseInitialized = true;
        currentPoseKey = 'centre';
        lastDrawnKey = '';
        drawPose('centre');
    }

    function getHeadCenter() {
        if (stage) {
            const rect = stage.getBoundingClientRect();
            if (rect.width > 0 && rect.height > 0) {
                stageRect = rect;
                return {
                    x: rect.left + rect.width * 0.5,
                    y: rect.top + rect.height * HEAD_CENTER_Y_RATIO,
                    topY: rect.top + rect.height * HEAD_TOP_RATIO,
                    chinY: rect.top + rect.height * HEAD_CHIN_RATIO
                };
            }
        }
        if (stageRect && stageRect.width > 0) {
            return {
                x: stageRect.left + stageRect.width * 0.5,
                y: stageRect.top + stageRect.height * HEAD_CENTER_Y_RATIO,
                topY: stageRect.top + stageRect.height * HEAD_TOP_RATIO,
                chinY: stageRect.top + stageRect.height * HEAD_CHIN_RATIO
            };
        }
        return {
            x: window.innerWidth * 0.5,
            y: window.innerHeight * 0.45,
            topY: window.innerHeight * 0.25,
            chinY: window.innerHeight * 0.65
        };
    }

    function updateStageRect() {
        if (stage) {
            const rect = stage.getBoundingClientRect();
            if (rect.width > 0) stageRect = rect;
        }
        const center = getHeadCenter();
        if (!hasUserMovedMouse) {
            smoothMouseX = center.x;
            smoothMouseY = center.y;
            destMouseX = center.x;
            destMouseY = center.y;
        }
        syncCanvasResolution();
    }

    function criticallyDamped(current, velocity, target, omega, dt) {
        const exp = Math.exp(-omega * dt);
        const delta = current - target;
        const temp = (velocity + omega * delta) * dt;
        const newVel = (velocity - omega * temp) * exp;
        const newVal = target + (delta + temp) * exp;
        return { value: newVal, velocity: newVel };
    }

    function shortestFrameDelta(from, to) {
        let diff = to - from;
        while (diff > TOTAL_FRAMES / 2) diff -= TOTAL_FRAMES;
        while (diff < -TOTAL_FRAMES / 2) diff += TOTAL_FRAMES;
        return diff;
    }

    function seedCircularFromStrip(targetAngularFrame, poleFrame) {
        // Start from the matched circular pole (0, 36, 84, 113) so the ring glides smoothly
        // out of left/right/up/down instead of teleporting directly to targetAngularFrame.
        if (typeof poleFrame === 'number' && Number.isFinite(poleFrame)) {
            currentFrame = poleFrame;
            return;
        }
        if (typeof targetAngularFrame === 'number' && Number.isFinite(targetAngularFrame)) {
            currentFrame = targetAngularFrame;
        }
    }

    function loop(now) {
        if (!animRunning) return;

        const timestamp = typeof now === 'number' ? now : performance.now();
        const dt = Math.min(0.05, Math.max(0.001, (timestamp - lastLoopTime) / 1000));
        lastLoopTime = timestamp;

        const center = getHeadCenter();
        const headCenterX = center.x;
        const headCenterY = center.y;

        if (!hasUserMovedMouse) {
            smoothMouseX = headCenterX;
            smoothMouseY = headCenterY;
            destMouseX = headCenterX;
            destMouseY = headCenterY;
            prevDestX = headCenterX;
            prevDestY = headCenterY;
            smoothVelX = 0;
            smoothVelY = 0;
            inCenterMode = true;
            currentPoseKey = 'centre';
            drawPose('centre');
            requestAnimationFrame(loop);
            return;
        }

        const isIdle = isMouseActive && timestamp - lastPointerTime > IDLE_TIMEOUT_MS;

        if (isMouseActive && !isIdle) {
            destMouseX = rawMouseX;
            destMouseY = rawMouseY;
        } else {
            destMouseX = headCenterX;
            destMouseY = headCenterY;
        }

        if (!mouseInitialized) {
            smoothMouseX = destMouseX;
            smoothMouseY = destMouseY;
            prevDestX = destMouseX;
            prevDestY = destMouseY;
            mouseInitialized = true;
        }

        // Velocity for gesture classification (not for pose lag)
        const instVelX = (destMouseX - prevDestX) / dt;
        const instVelY = (destMouseY - prevDestY) / dt;
        const velAlpha = 1 - Math.exp(-16 * dt);
        smoothVelX += (instVelX - smoothVelX) * velAlpha;
        smoothVelY += (instVelY - smoothVelY) * velAlpha;
        prevDestX = destMouseX;
        prevDestY = destMouseY;

        // Exponential mouse follow — responsive, no snap, kills stationary jitter
        const mouseAlpha = 1 - Math.exp(-MOUSE_SMOOTH_OMEGA * dt);
        smoothMouseX += (destMouseX - smoothMouseX) * mouseAlpha;
        smoothMouseY += (destMouseY - smoothMouseY) * mouseAlpha;

        const dx = smoothMouseX - headCenterX;
        const dy = smoothMouseY - headCenterY;
        const dist = Math.hypot(dx, dy);
        const sideFull = getSideFullPx();
        const normPitch = (dy > 0 ? dy * DOWNWARD_PITCH_SCALE : dy) / sideFull;
        const absDx = Math.abs(dx);
        const absVx = Math.abs(smoothVelX);
        const absVy = Math.abs(smoothVelY);
        const speed = Math.hypot(absVx, absVy);

        // Center hysteresis
        if (inCenterMode) {
            if (dist < CENTER_RADIUS_EXIT && (isIdle || !isMouseActive || dist < CENTER_RADIUS_ENTER)) {
                // stay / ease to centre via horizontal spring
            } else if (dist >= CENTER_RADIUS_EXIT) {
                inCenterMode = false;
            }
        } else if ((isIdle || !isMouseActive) && dist < CENTER_RADIUS_ENTER) {
            inCenterMode = true;
        }

        const settleToCenter =
            inCenterMode ||
            ((isIdle || !isMouseActive) && dist < CENTER_RADIUS_ENTER);

        const effectiveDy = dy > 0 ? dy * DOWNWARD_PITCH_SCALE : dy;
        const normYaw = dx / sideFull;
        const absPitch = Math.abs(normPitch);

        if (settleToCenter) {
            inHorizontalMode = false;
            inVerticalMode = false;

            const sprungH = criticallyDamped(sideAmount, sideVel, 0, 14, dt);
            sideAmount = sprungH.value;
            sideVel = sprungH.velocity;
            currentHFrame = sideAmountToHFrame(sideAmount);
            prevHFrame = currentHFrame;

            const sprungV = criticallyDamped(pitchAmount, pitchVel, 0, 14, dt);
            pitchAmount = sprungV.value;
            pitchVel = sprungV.velocity;
            currentVFrame = pitchAmountToVFrame(pitchAmount);
            prevVFrame = currentVFrame;

            const hSettled = Math.abs(sideAmount) < 0.02 && Math.abs(sideVel) < 0.04;
            const vSettled = Math.abs(pitchAmount) < 0.02 && Math.abs(pitchVel) < 0.04;

            if (hSettled && vSettled) {
                sideAmount = 0;
                sideVel = 0;
                currentHFrame = H_STRIP_CENTER;
                prevHFrame = H_STRIP_CENTER;
                pitchAmount = 0;
                pitchVel = 0;
                currentVFrame = V_STRIP_CENTER;
                prevVFrame = V_STRIP_CENTER;
                inCenterMode = true;
                currentPoseKey = 'centre';
                drawPose('centre');
            } else if (Math.abs(pitchAmount) > Math.abs(sideAmount)) {
                drawVerticalFrame(currentVFrame);
            } else {
                drawHorizontalFrame(currentHFrame);
            }
        } else if (shouldUseHorizontalStrip(normPitch, absDx, absVy, absVx, speed, dist, sideFull)) {
            inHorizontalMode = true;
            inVerticalMode = false;
            inCenterMode = false;
            targetSideAmount = Math.max(-1, Math.min(1, dx / sideFull));

            const sprung = criticallyDamped(sideAmount, sideVel, targetSideAmount, AXIS_SPRING_OMEGA, dt);
            sideAmount = Math.max(-1, Math.min(1, sprung.value));
            sideVel = sprung.velocity;

            currentHFrame = sideAmountToHFrame(sideAmount);
            prevHFrame = currentHFrame;

            // Keep ring index synced to equator so diagonal exit never pops to the wrong side
            if (sideAmount < -0.02) currentFrame = 0;
            else if (sideAmount > 0.02) currentFrame = 84;

            // Ease vertical state toward centre while on H strip
            const sprungV = criticallyDamped(pitchAmount, pitchVel, 0, 18, dt);
            pitchAmount = sprungV.value;
            pitchVel = sprungV.velocity;
            currentVFrame = pitchAmountToVFrame(pitchAmount);

            drawHorizontalFrame(currentHFrame);
        } else if (shouldUseVerticalStrip(normYaw, absPitch, absDx, absVy, absVx, speed, dist, sideFull)) {
            inVerticalMode = true;
            inHorizontalMode = false;
            inCenterMode = false;
            targetPitchAmount = Math.max(-1, Math.min(1, effectiveDy / sideFull));

            const sprung = criticallyDamped(pitchAmount, pitchVel, targetPitchAmount, AXIS_SPRING_OMEGA, dt);
            pitchAmount = Math.max(-1, Math.min(1, sprung.value));
            pitchVel = sprung.velocity;

            currentVFrame = pitchAmountToVFrame(pitchAmount);
            prevVFrame = currentVFrame;

            // Sync ring to up/down poles for clean diagonal exit
            if (pitchAmount < -0.02) currentFrame = 113;
            else if (pitchAmount > 0.02) currentFrame = 36;

            const sprungH = criticallyDamped(sideAmount, sideVel, 0, 18, dt);
            sideAmount = sprungH.value;
            sideVel = sprungH.velocity;
            currentHFrame = sideAmountToHFrame(sideAmount);

            drawVerticalFrame(currentVFrame);
        } else {
            // ---- Circular 360° track (diagonals) ----
            let theta = Math.atan2(effectiveDy, dx);
            if (theta < 0) theta += Math.PI * 2;
            targetFrame = continuousAngleToFrame(theta);

            if (inHorizontalMode) {
                seedCircularFromStrip(targetFrame, sideAmount < 0 ? 0 : 84);
                lastDrawnKey = '';
            } else if (inVerticalMode) {
                seedCircularFromStrip(targetFrame, pitchAmount < 0 ? 113 : 36);
                lastDrawnKey = '';
            } else if (currentPoseKey === 'centre') {
                currentFrame = targetFrame;
            }

            inHorizontalMode = false;
            inVerticalMode = false;
            inCenterMode = false;

            // Sync strip state so re-entry doesn't flash centre
            const syncedSide = Math.max(-1, Math.min(1, Math.cos(theta)));
            sideAmount = syncedSide;
            sideVel = 0;
            currentHFrame = sideAmountToHFrame(syncedSide);
            prevHFrame = currentHFrame;

            const syncedPitch = Math.max(-1, Math.min(1, Math.sin(theta)));
            pitchAmount = syncedPitch;
            pitchVel = 0;
            currentVFrame = pitchAmountToVFrame(syncedPitch);
            prevVFrame = currentVFrame;

            currentPoseKey = 'directional';

            const frameDiff = shortestFrameDelta(currentFrame, targetFrame);
            const frameAlpha = 1 - Math.exp(-FRAME_TRACK_OMEGA * dt);
            currentFrame += frameDiff * frameAlpha;
            while (currentFrame < 0) currentFrame += TOTAL_FRAMES;
            while (currentFrame >= TOTAL_FRAMES) currentFrame -= TOTAL_FRAMES;

            drawPose('directional', currentFrame);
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

    function onPointerMove(e) {
        rawMouseX = e.clientX;
        rawMouseY = e.clientY;
        lastPointerTime = performance.now();
        if (!hasUserMovedMouse) {
            hasUserMovedMouse = true;
            updateStageRect();
            const c = getHeadCenter();
            smoothMouseX = c.x;
            smoothMouseY = c.y;
            mouseInitialized = true;
        }
        isMouseActive = true;
        startAnimation();
    }

    function onPointerLeave() {
        isMouseActive = false;
    }

    function onPointerEnter(e) {
        rawMouseX = e.clientX;
        rawMouseY = e.clientY;
        lastPointerTime = performance.now();
        if (!hasUserMovedMouse) hasUserMovedMouse = true;
        isMouseActive = true;
        updateStageRect();
        startAnimation();
    }

    function onTouchStart(e) {
        if (e.touches && e.touches[0]) {
            rawMouseX = e.touches[0].clientX;
            rawMouseY = e.touches[0].clientY;
            lastPointerTime = performance.now();
            if (!hasUserMovedMouse) {
                hasUserMovedMouse = true;
                updateStageRect();
                const c = getHeadCenter();
                smoothMouseX = c.x;
                smoothMouseY = c.y;
                mouseInitialized = true;
            }
            isMouseActive = true;
            startAnimation();
        }
    }

    function onTouchMove(e) {
        if (e.touches && e.touches[0]) {
            rawMouseX = e.touches[0].clientX;
            rawMouseY = e.touches[0].clientY;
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

    window.addEventListener('mousemove', onPointerMove, { passive: true });
    window.addEventListener('pointermove', onPointerMove, { passive: true });
    window.addEventListener('touchstart', onTouchStart, { passive: true });
    window.addEventListener('touchmove', onTouchMove, { passive: true });
    window.addEventListener('touchend', onTouchEnd, { passive: true });
    document.addEventListener('mouseleave', onPointerLeave);
    document.addEventListener('mouseenter', onPointerEnter);
    window.addEventListener('resize', updateStageRect, { passive: true });
    window.addEventListener('orientationchange', updateStageRect, { passive: true });
    window.addEventListener('load', updateStageRect, { passive: true });
    window.addEventListener('scroll', updateStageRect, { passive: true });
    if (typeof ResizeObserver !== 'undefined') {
        const ro = new ResizeObserver(() => updateStageRect());
        ro.observe(stage);
    }

    stage.addEventListener('click', () => lookCenter());
    stage.addEventListener('dblclick', (e) => {
        e.preventDefault();
        lookCenter();
    });
    stage.addEventListener('pointerenter', () => {
        updateStageRect();
        stage.classList.add('hover-active');
    });
    stage.addEventListener('pointerleave', () => {
        stage.classList.remove('hover-active');
    });

    function holdGazeAtOffset(offsetX, offsetY) {
        const center = getHeadCenter();
        hasUserMovedMouse = true;
        isMouseActive = true;
        lastPointerTime = performance.now();
        rawMouseX = center.x + offsetX;
        rawMouseY = center.y + offsetY;
        destMouseX = rawMouseX;
        destMouseY = rawMouseY;
        smoothMouseX = rawMouseX;
        smoothMouseY = rawMouseY;
        prevDestX = rawMouseX;
        prevDestY = rawMouseY;
        mouseInitialized = true;
        inCenterMode = false;
        startAnimation();
    }

    window.setHeroBoyPose = function (direction) {
        const sideFull = getSideFullPx();
        if (
            direction === 'wave' ||
            direction === 'downStraight' ||
            direction === 'centre' ||
            direction === 'center'
        ) {
            lookCenter();
        } else if (direction === 'left') {
            holdGazeAtOffset(-sideFull, 0);
            inHorizontalMode = true;
            inVerticalMode = false;
            sideAmount = -1;
            targetSideAmount = -1;
            sideVel = 0;
            currentHFrame = 0;
            currentFrame = 0;
            lastDrawnKey = '';
            drawHorizontalFrame(0);
        } else if (direction === 'right') {
            holdGazeAtOffset(sideFull, 0);
            inHorizontalMode = true;
            inVerticalMode = false;
            sideAmount = 1;
            targetSideAmount = 1;
            sideVel = 0;
            currentHFrame = H_STRIP_COUNT - 1;
            currentFrame = 84;
            lastDrawnKey = '';
            drawHorizontalFrame(H_STRIP_COUNT - 1);
        } else if (direction === 'up') {
            holdGazeAtOffset(0, -sideFull);
            inHorizontalMode = false;
            inVerticalMode = true;
            pitchAmount = -1;
            targetPitchAmount = -1;
            pitchVel = 0;
            currentVFrame = 0;
            currentFrame = 113;
            lastDrawnKey = '';
            drawVerticalFrame(0);
        } else if (direction === 'down') {
            holdGazeAtOffset(0, sideFull);
            inHorizontalMode = false;
            inVerticalMode = true;
            pitchAmount = 1;
            targetPitchAmount = 1;
            pitchVel = 0;
            currentVFrame = V_STRIP_COUNT - 1;
            currentFrame = 36;
            lastDrawnKey = '';
            drawVerticalFrame(V_STRIP_COUNT - 1);
        } else {
            lookCenter();
        }
    };

    updateStageRect();
    const initCenter = getHeadCenter();
    smoothMouseX = initCenter.x;
    smoothMouseY = initCenter.y;
    destMouseX = initCenter.x;
    destMouseY = initCenter.y;
    prevDestX = initCenter.x;
    prevDestY = initCenter.y;
    mouseInitialized = true;

    setTimeout(updateStageRect, 100);
    setTimeout(updateStageRect, 500);

    currentPoseKey = 'centre';
    drawPose('centre');
    startAnimation();
})();
