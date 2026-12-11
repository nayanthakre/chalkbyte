/**
 * Upgrade all Chalkbyte 3D character gaze frames to crisp 1000x1000 HD format
 * and rebuild the 4032x4032 (12x12 @ 336px) HD-sourced spritesheet fallback.
 *
 * Preserves exact pose alignment, torso lock, and color palette across all
 * circular (143), horizontal (51), vertical (51), and key pose frames.
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gazeDir = path.join(root, 'public/assets/images/gaze');

const HD_SIZE = 1000;
const SPRITE_COLS = 12;
const SPRITE_ROWS = 12;
const SPRITE_CELL = 336; // 12 * 336 = 4032px (< 4096 iOS Safari 16.7MP decode limit)
const FORCE = process.argv.includes('--force');

function measureSharpness(data, w, h) {
  let sum = 0;
  let sum2 = 0;
  let cnt = 0;
  for (let y = 1; y < h - 1; y++) {
    for (let x = 1; x < w - 1; x++) {
      const o = (y * w + x) * 4;
      if (data[o + 3] <= 200) continue;
      const lum = 0.299 * data[o] + 0.587 * data[o + 1] + 0.114 * data[o + 2];
      const lL = 0.299 * data[o - 4] + 0.587 * data[o - 3] + 0.114 * data[o - 2];
      const lR = 0.299 * data[o + 4] + 0.587 * data[o + 5] + 0.114 * data[o + 6];
      const lU = 0.299 * data[o - w * 4] + 0.587 * data[o - w * 4 + 1] + 0.114 * data[o - w * 4 + 2];
      const lD = 0.299 * data[o + w * 4] + 0.587 * data[o + w * 4 + 1] + 0.114 * data[o + w * 4 + 2];
      const lap = -4 * lum + lL + lR + lU + lD;
      sum += lap;
      sum2 += lap * lap;
      cnt++;
    }
  }
  const mean = sum / (cnt || 1);
  return sum2 / (cnt || 1) - mean * mean;
}

/**
 * Unmix subtle white background halo from outer semi-transparent boundary pixels
 * without altering opaque interior pixels (eyes, white collar, drawstrings).
 */
function defringeEdgeHalo(data, w, h) {
  const alphaSnap = new Uint8Array(w * h);
  for (let i = 0; i < w * h; i++) alphaSnap[i] = data[i * 4 + 3];

  for (let y = 1; y < h - 1; y++) {
    for (let x = 1; x < w - 1; x++) {
      const i = y * w + x;
      const a = alphaSnap[i];
      if (a === 0 || a >= 230) continue;

      let nearTransparent = false;
      let fgR = 0;
      let fgG = 0;
      let fgB = 0;
      let fgCnt = 0;

      for (let oy = -1; oy <= 1; oy++) {
        for (let ox = -1; ox <= 1; ox++) {
          if (ox === 0 && oy === 0) continue;
          const ni = (y + oy) * w + (x + ox);
          const na = alphaSnap[ni];
          if (na < 20) {
            nearTransparent = true;
          } else if (na >= 220) {
            const no = ni * 4;
            fgR += data[no];
            fgG += data[no + 1];
            fgB += data[no + 2];
            fgCnt++;
          }
        }
      }

      if (!nearTransparent) continue;
      const o = i * 4;
      const r = data[o];
      const g = data[o + 1];
      const b = data[o + 2];
      const mn = Math.min(r, g, b);
      const mx = Math.max(r, g, b);

      // Remove bright neutral white halo blended onto edge pixels
      if (mn >= 175 && mx - mn <= 32) {
        if (fgCnt > 0) {
          data[o] = Math.round(fgR / fgCnt);
          data[o + 1] = Math.round(fgG / fgCnt);
          data[o + 2] = Math.round(fgB / fgCnt);
        } else {
          data[o + 3] = Math.round(a * 0.35);
        }
      }
    }
  }
}

/**
 * Bleed opaque silhouette colors outward into transparent pixels so Lanczos3
 * resizing and sharpening never contaminate edges with black/white artifacts.
 */
function bleedOpaqueColors(data, w, h, passes = 4) {
  const bled = Buffer.from(data);
  const dirs = [-4, 4, -w * 4, w * 4, -w * 4 - 4, -w * 4 + 4, w * 4 - 4, w * 4 + 4];
  for (let pass = 0; pass < passes; pass++) {
    const snap = Buffer.from(bled);
    for (let y = 1; y < h - 1; y++) {
      for (let x = 1; x < w - 1; x++) {
        const i = (y * w + x) * 4;
        if (snap[i + 3] > 20) continue;
        let sr = 0;
        let sg = 0;
        let sb = 0;
        let cnt = 0;
        for (const d of dirs) {
          const j = i + d;
          if (snap[j + 3] > 40) {
            sr += snap[j];
            sg += snap[j + 1];
            sb += snap[j + 2];
            cnt++;
          }
        }
        if (cnt > 0) {
          bled[i] = Math.round(sr / cnt);
          bled[i + 1] = Math.round(sg / cnt);
          bled[i + 2] = Math.round(sb / cnt);
          if (pass === 0) bled[i + 3] = 255; // mark bled for subsequent passes
        }
      }
    }
  }
  return bled;
}

async function upgradeFrame(filePath) {
  const meta = await sharp(filePath).metadata();
  if (!FORCE && meta.width >= HD_SIZE && meta.height >= HD_SIZE) {
    return { skipped: true, path: filePath };
  }

  const { data, info } = await sharp(filePath)
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });

  const w = info.width;
  const h = info.height;
  const sharpVar = measureSharpness(data, w, h);

  // Clean outer white halo before bleeding
  defringeEdgeHalo(data, w, h);
  const bled = bleedOpaqueColors(data, w, h, 4);

  // Adaptive unsharp mask: boost softer interpolated frames to match crisp key poses
  const isSoftFrame = sharpVar < 980;
  const sharpenOpts = isSoftFrame
    ? { sigma: 1.05, m1: 0.65, m2: 1.75, x1: 2, y2: 10, y3: 22 }
    : { sigma: 0.85, m1: 0.5, m2: 1.35, x1: 2, y2: 10, y3: 20 };

  const rgbBuf = await sharp(bled, { raw: { width: w, height: h, channels: 4 } })
    .removeAlpha()
    .resize(HD_SIZE, HD_SIZE, { kernel: 'lanczos3' })
    .sharpen(sharpenOpts)
    .raw()
    .toBuffer();

  const alphaBuf = await sharp(data, { raw: { width: w, height: h, channels: 4 } })
    .extractChannel(3)
    .resize(HD_SIZE, HD_SIZE, { kernel: 'lanczos3' })
    .raw()
    .toBuffer();

  const outRaw = Buffer.alloc(HD_SIZE * HD_SIZE * 4);
  for (let i = 0; i < HD_SIZE * HD_SIZE; i++) {
    let a = alphaBuf[i];
    if (a < 12) a = 0;
    else if (a > 240) a = 255;
    const o = i * 4;
    outRaw[o] = rgbBuf[i * 3];
    outRaw[o + 1] = rgbBuf[i * 3 + 1];
    outRaw[o + 2] = rgbBuf[i * 3 + 2];
    outRaw[o + 3] = a;
  }

  const ext = path.extname(filePath).toLowerCase();
  const tmpPath = filePath + '.tmp' + ext;
  const pipeline = sharp(outRaw, { raw: { width: HD_SIZE, height: HD_SIZE, channels: 4 } });

  if (ext === '.png') {
    await pipeline.png({ compressionLevel: 9 }).toFile(tmpPath);
  } else {
    await pipeline
      .webp({ quality: 92, alphaQuality: 100, smartSubsample: false, effort: 4 })
      .toFile(tmpPath);
  }

  fs.renameSync(tmpPath, filePath);
  return { skipped: false, sharpVar: Math.round(sharpVar), size: fs.statSync(filePath).size };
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

    const cellBuf = await sharp(srcPath)
      .resize(SPRITE_CELL, SPRITE_CELL, { kernel: 'lanczos3' })
      .png()
      .toBuffer();

    const col = idx % SPRITE_COLS;
    const row = Math.floor(idx / SPRITE_COLS);
    composites.push({
      input: cellBuf,
      left: col * SPRITE_CELL,
      top: row * SPRITE_CELL
    });
  }

  const destSheet = path.join(gazeDir, 'spritesheet.webp');
  const tmpSheet = path.join(gazeDir, 'spritesheet.tmp.webp');

  await sharp({
    create: {
      width: sheetSize,
      height: sheetSize,
      channels: 4,
      background: { r: 0, g: 0, b: 0, alpha: 0 }
    }
  })
    .composite(composites)
    .webp({ quality: 90, alphaQuality: 100, smartSubsample: false, effort: 4 })
    .toFile(tmpSheet);

  fs.renameSync(tmpSheet, destSheet);
  console.log(`Rebuilt spritesheet: ${sheetSize}x${sheetSize} (${SPRITE_CELL}px/cell), ${fs.statSync(destSheet).size} bytes`);
}

async function main() {
  const targets = [];

  for (const f of fs.readdirSync(gazeDir)) {
    if (f === 'spritesheet.webp') continue;
    if (/\.(webp|png)$/i.test(f)) targets.push(path.join(gazeDir, f));
  }

  for (const sub of ['frames', 'horizontal', 'vertical']) {
    const subDir = path.join(gazeDir, sub);
    if (!fs.existsSync(subDir)) continue;
    for (const f of fs.readdirSync(subDir).sort()) {
      if (/\.(webp|png)$/i.test(f)) targets.push(path.join(subDir, f));
    }
  }

  console.log(`Upgrading ${targets.length} gaze frame assets to ${HD_SIZE}x${HD_SIZE} HD...`);
  let done = 0;
  let skipped = 0;
  const CONCURRENCY = 6;
  let cursor = 0;

  async function worker() {
    while (cursor < targets.length) {
      const idx = cursor++;
      const res = await upgradeFrame(targets[idx]);
      if (res.skipped) skipped++;
      else done++;
      if ((done + skipped) % 40 === 0 || done + skipped === targets.length) {
        console.log(`Progress: ${done + skipped}/${targets.length} (upgraded=${done}, skipped=${skipped})`);
      }
    }
  }

  await Promise.all(Array.from({ length: CONCURRENCY }, () => worker()));
  await rebuildSpritesheet();
  console.log('HD frame upgrade complete.');
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
