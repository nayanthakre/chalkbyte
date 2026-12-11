/**
 * Restore smooth royal-blue chest fabric (removing prior static logo) and apply
 * a pose-tracked 3D Chalkbyte hoodie logo that moves naturally with the boy's
 * head/chest orientation across all 261 frames, then rebuild spritesheet.webp.
 */
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import sharp from 'sharp';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gazeDir = path.join(root, 'public/assets/images/gaze');
const svgLogoPath = path.join(root, 'public/images/chalkbyte-logo-white.svg');

const OLD_LEFT = 436;
const OLD_TOP = 776;
const OLD_W = 128;
const OLD_H = 88;

const BASE_W = 128;
const BASE_H = 88;
const BASE_CX = 500;
const BASE_TOP = 774;

const SPRITE_COLS = 12;
const SPRITE_ROWS = 12;
const SPRITE_CELL = 336;

/**
 * Inverse of continuousAngleToFrame in gaze-tracking.js so ring frames
 * match horizontal/vertical strip endpoints identically.
 */
function frameToTheta(idx) {
  const f = ((idx % 143) + 143) % 143;
  const stops = [
    { f: 0, a: Math.PI },
    { f: 22, a: 0.75 * Math.PI },
    { f: 36, a: 0.5 * Math.PI },
    { f: 61, a: 0.25 * Math.PI },
    { f: 84, a: 0.0 },
    { f: 96, a: 1.75 * Math.PI },
    { f: 113, a: 1.5 * Math.PI },
    { f: 132, a: 1.25 * Math.PI },
    { f: 143, a: Math.PI }
  ];
  for (let i = 0; i < stops.length - 1; i++) {
    const s0 = stops[i];
    const s1 = stops[i + 1];
    if (f >= s0.f && f <= s1.f) {
      const u = (f - s0.f) / (s1.f - s0.f);
      let a0 = s0.a;
      let a1 = s1.a;
      if (s0.f === 84) a0 = 2.0 * Math.PI;
      return a0 + u * (a1 - a0);
    }
  }
  return Math.PI;
}

function getPoseYawPitch(relPath) {
  const norm = relPath.replace(/\\/g, '/');
  if (norm.startsWith('horizontal/h_')) {
    const idx = parseInt(norm.match(/h_(\d+)/)[1], 10);
    return { yaw: (idx - 25) / 25, pitch: 0 };
  }
  if (norm.startsWith('vertical/v_')) {
    const idx = parseInt(norm.match(/v_(\d+)/)[1], 10);
    return { yaw: 0, pitch: (idx - 25) / 25 };
  }
  if (norm.startsWith('frames/frame_')) {
    if (norm.includes('frame_center')) return { yaw: 0, pitch: 0 };
    const idx = parseInt(norm.match(/frame_(\d+)/)[1], 10);
    if (idx === 143) return { yaw: -1, pitch: 0 };
    const theta = frameToTheta(idx);
    return { yaw: Math.cos(theta), pitch: Math.sin(theta) };
  }
  const base = path.basename(norm, path.extname(norm));
  switch (base) {
    case 'left': return { yaw: -1, pitch: 0 };
    case 'right': return { yaw: 1, pitch: 0 };
    case 'up': return { yaw: 0, pitch: -1 };
    case 'down':
    case 'downStraight': return { yaw: 0, pitch: 1 };
    case 'lowerLeft': return { yaw: -Math.SQRT1_2, pitch: Math.SQRT1_2 };
    case 'lowerRight': return { yaw: Math.SQRT1_2, pitch: Math.SQRT1_2 };
    case 'upLeft': return { yaw: -Math.SQRT1_2, pitch: -Math.SQRT1_2 };
    case 'upRight': return { yaw: Math.SQRT1_2, pitch: -Math.SQRT1_2 };
    default: return { yaw: 0, pitch: 0 };
  }
}

async function prepareSourceLogoAndMask() {
  const svg = fs.readFileSync(svgLogoPath, 'utf8');
  const rawLogoPng = Buffer.from(svg.match(/base64,([^"]+)/)[1], 'base64');
  const { data, info } = await sharp(rawLogoPng)
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });

  for (let i = 0; i < info.width * info.height; i++) {
    const o = i * 4;
    if (data[o + 3] < 18) {
      data[o + 3] = 0;
      continue;
    }
    const x = i % info.width;
    const y = (i / info.width) | 0;
    if (y < 232 || x < 305) {
      data[o] = 255;
      data[o + 1] = 255;
      data[o + 2] = 255;
    }
  }

  const cleanLogoPng = await sharp(data, {
    raw: { width: info.width, height: info.height, channels: 4 }
  })
    .png()
    .toBuffer();

  const oldLogoRaw = await sharp(cleanLogoPng)
    .resize(OLD_W, OLD_H, { kernel: 'lanczos3' })
    .raw()
    .toBuffer();

  const mask = new Uint8Array(1000 * 1000);
  const coords = [];
  for (let ly = 0; ly < OLD_H; ly++) {
    for (let lx = 0; lx < OLD_W; lx++) {
      if (oldLogoRaw[(ly * OLD_W + lx) * 4 + 3] > 2) {
        for (let dy = -5; dy <= 7; dy++) {
          for (let dx = -5; dx <= 5; dx++) {
            const gx = OLD_LEFT + lx + dx;
            const gy = OLD_TOP + ly + dy;
            if (gx >= 425 && gx <= 575 && gy >= 770 && gy <= 872) {
              mask[gy * 1000 + gx] = 1;
            }
          }
        }
      }
    }
  }
  for (let y = 769; y <= 873; y++) {
    for (let x = 424; x <= 576; x++) {
      if (mask[y * 1000 + x]) coords.push(y * 1000 + x);
    }
  }

  return { cleanLogoPng, mask, coords };
}

function inpaintChest(rgba, mask, coords) {
  const x0 = 424, x1 = 576, y0 = 769, y1 = 873;
  const rArr = new Float32Array(1000 * 1000);
  const gArr = new Float32Array(1000 * 1000);
  const bArr = new Float32Array(1000 * 1000);

  for (let y = y0; y <= y1; y++) {
    for (let x = x0; x <= x1; x++) {
      const idx = y * 1000 + x;
      if (!mask[idx]) {
        rArr[idx] = rgba[idx * 4];
        gArr[idx] = rgba[idx * 4 + 1];
        bArr[idx] = rgba[idx * 4 + 2];
        continue;
      }
      let xl = x - 1; while (xl >= x0 && mask[y * 1000 + xl]) xl--;
      let xr = x + 1; while (xr <= x1 && mask[y * 1000 + xr]) xr++;
      let yu = y - 1; while (yu >= y0 && mask[yu * 1000 + x]) yu--;
      let yd = y + 1; while (yd <= y1 && mask[yd * 1000 + x]) yd++;

      const tx = (x - xl) / (xr - xl);
      const ty = (y - yu) / (yd - yu);
      const oL = (y * 1000 + xl) * 4, oR = (y * 1000 + xr) * 4;
      const oU = (yu * 1000 + x) * 4, oD = (yd * 1000 + x) * 4;

      rArr[idx] = 0.5 * ((rgba[oL] * (1 - tx) + rgba[oR] * tx) + (rgba[oU] * (1 - ty) + rgba[oD] * ty));
      gArr[idx] = 0.5 * ((rgba[oL + 1] * (1 - tx) + rgba[oR + 1] * tx) + (rgba[oU + 1] * (1 - ty) + rgba[oD + 1] * ty));
      bArr[idx] = 0.5 * ((rgba[oL + 2] * (1 - tx) + rgba[oR + 2] * tx) + (rgba[oU + 2] * (1 - ty) + rgba[oD + 2] * ty));
    }
  }

  const w = 1.75;
  for (let iter = 0; iter < 180; iter++) {
    for (let k = 0; k < coords.length; k++) {
      const idx = coords[k];
      rArr[idx] += w * (0.25 * (rArr[idx - 1] + rArr[idx + 1] + rArr[idx - 1000] + rArr[idx + 1000]) - rArr[idx]);
      gArr[idx] += w * (0.25 * (gArr[idx - 1] + gArr[idx + 1] + gArr[idx - 1000] + gArr[idx + 1000]) - gArr[idx]);
      bArr[idx] += w * (0.25 * (bArr[idx - 1] + bArr[idx + 1] + bArr[idx - 1000] + bArr[idx + 1000]) - bArr[idx]);
    }
  }

  for (let k = 0; k < coords.length; k++) {
    const idx = coords[k];
    rgba[idx * 4] = Math.max(0, Math.min(255, Math.round(rArr[idx])));
    rgba[idx * 4 + 1] = Math.max(0, Math.min(255, Math.round(gArr[idx])));
    rgba[idx * 4 + 2] = Math.max(0, Math.min(255, Math.round(bArr[idx])));
  }
}

async function renderPoseLogo(cleanLogoPng, yaw, pitch) {
  const w = Math.round(BASE_W * (1 - 0.05 * Math.abs(yaw)));
  const h = Math.round(BASE_H * (1 - 0.04 * Math.max(0, pitch)));
  const angle = Math.round(yaw * 22) / 10; // ±2.2 deg subtle chest turn

  let logoSharp = sharp(cleanLogoPng).resize(w, h, { fit: 'fill', kernel: 'lanczos3' });
  if (Math.abs(angle) >= 0.2) {
    logoSharp = logoSharp.rotate(angle, { background: { r: 0, g: 0, b: 0, alpha: 0 } });
  }
  const logoBuf = await logoSharp.png().toBuffer();
  const lMeta = await sharp(logoBuf).metadata();

  const { data: rData, info: rInfo } = await sharp(logoBuf).ensureAlpha().raw().toBuffer({ resolveWithObject: true });
  const shadowRaw = Buffer.alloc(rInfo.width * rInfo.height * 4);
  for (let i = 0; i < rInfo.width * rInfo.height; i++) {
    const o = i * 4;
    shadowRaw[o] = 4;
    shadowRaw[o + 1] = 28;
    shadowRaw[o + 2] = 88;
    shadowRaw[o + 3] = Math.round(rData[o + 3] * 0.25);
  }
  const shadowBuf = await sharp(shadowRaw, {
    raw: { width: rInfo.width, height: rInfo.height, channels: 4 }
  })
    .blur(0.8)
    .png()
    .toBuffer();

  const offsetX = Math.round(yaw * 10);
  const offsetY = pitch < 0 ? Math.round(pitch * 15) : Math.round(pitch * 9);
  const left = Math.round(BASE_CX + offsetX - lMeta.width / 2);
  const top = BASE_TOP + offsetY;

  return { logoBuf, shadowBuf, left, top };
}

async function processOne(relPath, cleanLogoPng, mask, coords) {
  const filePath = path.join(gazeDir, relPath);
  const { data } = await sharp(filePath).ensureAlpha().raw().toBuffer({ resolveWithObject: true });
  const rgba = Buffer.from(data);
  inpaintChest(rgba, mask, coords);

  const { yaw, pitch } = getPoseYawPitch(relPath);
  const { logoBuf, shadowBuf, left, top } = await renderPoseLogo(cleanLogoPng, yaw, pitch);

  const ext = path.extname(filePath).toLowerCase();
  const tmpPath = filePath + '.tmp' + ext;
  const pipeline = sharp(rgba, { raw: { width: 1000, height: 1000, channels: 4 } })
    .composite([
      { input: shadowBuf, left, top: top + 2 },
      { input: logoBuf, left, top }
    ]);

  if (ext === '.png') {
    await pipeline.png({ compressionLevel: 9 }).toFile(tmpPath);
  } else {
    await pipeline
      .webp({ quality: 92, alphaQuality: 100, smartSubsample: false, effort: 4 })
      .toFile(tmpPath);
  }
  fs.renameSync(tmpPath, filePath);
}

async function rebuildSpritesheet() {
  const framesDir = path.join(gazeDir, 'frames');
  const sheetSize = SPRITE_COLS * SPRITE_CELL;
  const composites = [];

  for (let idx = 0; idx < SPRITE_COLS * SPRITE_ROWS; idx++) {
    const srcPath =
      idx === 143
        ? path.join(framesDir, 'frame_center.webp')
        : path.join(framesDir, `frame_${String(idx).padStart(3, '0')}.webp`);
    if (!fs.existsSync(srcPath)) continue;
    const cellBuf = await sharp(srcPath).resize(SPRITE_CELL, SPRITE_CELL, { kernel: 'lanczos3' }).png().toBuffer();
    composites.push({
      input: cellBuf,
      left: (idx % SPRITE_COLS) * SPRITE_CELL,
      top: Math.floor(idx / SPRITE_COLS) * SPRITE_CELL
    });
  }

  const destSheet = path.join(gazeDir, 'spritesheet.webp');
  const tmpSheet = path.join(gazeDir, 'spritesheet.tmp.webp');
  await sharp({
    create: { width: sheetSize, height: sheetSize, channels: 4, background: { r: 0, g: 0, b: 0, alpha: 0 } }
  })
    .composite(composites)
    .webp({ quality: 90, alphaQuality: 100, smartSubsample: false, effort: 4 })
    .toFile(tmpSheet);

  fs.renameSync(tmpSheet, destSheet);
  console.log(`Rebuilt spritesheet: ${sheetSize}x${sheetSize}, ${fs.statSync(destSheet).size} bytes`);
}

async function main() {
  const { cleanLogoPng, mask, coords } = await prepareSourceLogoAndMask();
  const relTargets = [];

  for (const f of fs.readdirSync(gazeDir)) {
    if (f === 'spritesheet.webp') continue;
    if (/\.(webp|png)$/i.test(f)) relTargets.push(f);
  }
  for (const sub of ['frames', 'horizontal', 'vertical']) {
    const subDir = path.join(gazeDir, sub);
    if (!fs.existsSync(subDir)) continue;
    for (const f of fs.readdirSync(subDir).sort()) {
      if (/\.(webp|png)$/i.test(f)) relTargets.push(path.join(sub, f));
    }
  }

  console.log(`Restoring chest & applying pose-tracked moving logo to ${relTargets.length} frames...`);
  let done = 0;
  let cursor = 0;
  const CONCURRENCY = 6;

  async function worker() {
    while (cursor < relTargets.length) {
      const idx = cursor++;
      await processOne(relTargets[idx], cleanLogoPng, mask, coords);
      done++;
      if (done % 45 === 0 || done === relTargets.length) {
        console.log(`Progress: ${done}/${relTargets.length}`);
      }
    }
  }

  await Promise.all(Array.from({ length: CONCURRENCY }, () => worker()));
  await rebuildSpritesheet();
  console.log('Pose-tracked moving hoodie logo complete.');
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
