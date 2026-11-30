/**
 * Dense H/V strips without ghost faces:
 * - Between anchors, warp the dominant pose toward the next (centroid + scale)
 * - Fill newly exposed silhouette from secondary (no RGB blend of two faces)
 * - Skin-safe edge defringe on every frame
 * - Lock ends + centre to keypose refs
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gaze = path.join(root, 'public/assets/images/gaze');
const assets = path.resolve(
  'C:/Users/Scalar Techhub/.cursor/projects/c-Users-Scalar-Techhub-Downloads-chalkbyte/assets'
);
const hOut = path.join(gaze, 'horizontal');
const vOut = path.join(gaze, 'vertical');

const SIZE = 500;
const COUNT = 51;
const CENTER = 25;

function ensureDir(p) {
  fs.mkdirSync(p, { recursive: true });
}

function pick(...names) {
  for (const name of names) {
    const p = path.join(assets, name);
    if (fs.existsSync(p)) return p;
  }
  return null;
}

async function loadRGBA(src) {
  const { data } = await sharp(src)
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });
  return Buffer.from(data);
}

function silhouetteStats(data) {
  let minX = SIZE;
  let maxX = 0;
  let minY = SIZE;
  let maxY = 0;
  let n = 0;
  let sx = 0;
  let sy = 0;
  for (let y = 0; y < SIZE; y++) {
    for (let x = 0; x < SIZE; x++) {
      const a = data[(y * SIZE + x) * 4 + 3];
      if (a < 40) continue;
      n++;
      sx += x;
      sy += y;
      if (x < minX) minX = x;
      if (x > maxX) maxX = x;
      if (y < minY) minY = y;
      if (y > maxY) maxY = y;
    }
  }
  if (!n) return { cx: SIZE / 2, cy: SIZE / 2, w: SIZE, h: SIZE };
  return { cx: sx / n, cy: sy / n, w: maxX - minX + 1, h: maxY - minY + 1 };
}

function sample(data, x, y) {
  // Bilinear sample RGBA; transparent if OOB
  if (x < 0 || y < 0 || x >= SIZE - 1 || y >= SIZE - 1) return [0, 0, 0, 0];
  const x0 = Math.floor(x);
  const y0 = Math.floor(y);
  const fx = x - x0;
  const fy = y - y0;
  const i00 = (y0 * SIZE + x0) * 4;
  const i10 = i00 + 4;
  const i01 = i00 + SIZE * 4;
  const i11 = i01 + 4;
  const out = [0, 0, 0, 0];
  for (let c = 0; c < 4; c++) {
    const v =
      data[i00 + c] * (1 - fx) * (1 - fy) +
      data[i10 + c] * fx * (1 - fy) +
      data[i01 + c] * (1 - fx) * fy +
      data[i11 + c] * fx * fy;
    out[c] = v;
  }
  return out;
}

/**
 * Warp src so its silhouette centroid/size moves fraction t toward dst stats.
 * Returns new RGBA buffer (primary warped).
 */
function warpToward(src, srcStats, dstStats, t) {
  const out = Buffer.alloc(SIZE * SIZE * 4);
  const cx = srcStats.cx + (dstStats.cx - srcStats.cx) * t;
  const cy = srcStats.cy + (dstStats.cy - srcStats.cy) * t;
  const sw = srcStats.w + (dstStats.w - srcStats.w) * t;
  const sh = srcStats.h + (dstStats.h - srcStats.h) * t;
  const scaleX = srcStats.w / Math.max(1, sw);
  const scaleY = srcStats.h / Math.max(1, sh);

  for (let y = 0; y < SIZE; y++) {
    for (let x = 0; x < SIZE; x++) {
      // Inverse map: output (x,y) ← sample src at
      const sx = srcStats.cx + (x - cx) * scaleX;
      const sy = srcStats.cy + (y - cy) * scaleY;
      const [r, g, b, a] = sample(src, sx, sy);
      const o = (y * SIZE + x) * 4;
      out[o] = Math.round(r);
      out[o + 1] = Math.round(g);
      out[o + 2] = Math.round(b);
      out[o + 3] = Math.round(a);
    }
  }
  return out;
}

/**
 * Compose unique intermediate at t∈(0,1):
 * primary = warp(A→B,t) if t<0.5 else warp(B→A,1-t) directionally
 * Actually: always warp A toward B by t, then for holes use B (also lightly warped back).
 * Never average two face colors.
 */
function morphWarp(a, b, t) {
  const sa = silhouetteStats(a);
  const sb = silhouetteStats(b);
  const primary = warpToward(a, sa, sb, t);
  // Secondary: warp B toward A by (1-t) so it meets in the middle for fill only
  const secondary = warpToward(b, sb, sa, 1 - t);

  const out = Buffer.alloc(SIZE * SIZE * 4);
  for (let i = 0; i < out.length; i += 4) {
    const pa = primary[i + 3];
    const saA = secondary[i + 3];
    if (pa >= 24) {
      out[i] = primary[i];
      out[i + 1] = primary[i + 1];
      out[i + 2] = primary[i + 2];
      out[i + 3] = pa > 255 ? 255 : pa;
    } else if (saA >= 24) {
      // Reveal secondary only in empty primary — strength peaks mid-transition
      const k = Math.sin(Math.PI * t); // 0 at ends, 1 at mid
      out[i] = secondary[i];
      out[i + 1] = secondary[i + 1];
      out[i + 2] = secondary[i + 2];
      out[i + 3] = Math.round(saA * (0.55 + 0.45 * k));
    }
  }
  return out;
}

function defringeInPlace(data) {
  const w = SIZE;
  const h = SIZE;
  const clone = Buffer.from(data);
  for (let y = 1; y < h - 1; y++) {
    for (let x = 1; x < w - 1; x++) {
      const idx = y * w + x;
      const o = idx * 4;
      if (clone[o + 3] < 20) continue;
      let nearEmpty = false;
      for (const d of [-1, 1, -w, w, -w - 1, -w + 1, w - 1, w + 1]) {
        if (clone[(idx + d) * 4 + 3] < 20) {
          nearEmpty = true;
          break;
        }
      }
      if (!nearEmpty) continue;
      const r = clone[o];
      const g = clone[o + 1];
      const b = clone[o + 2];
      if (r - b > 22 && r > 80) continue; // skin
      if (b > r + 25 && b > 70) continue; // hoodie
      if (r < 95 && g < 75 && b < 60) continue; // hair
      const halo =
        (r >= 180 && g >= 180 && b >= 180) ||
        (r >= 155 && g >= 170 && b >= 195 && Math.abs(r - g) < 45);
      if (halo) data[o] = data[o + 1] = data[o + 2] = data[o + 3] = 0;
    }
  }
  // Also punch pure black leftovers to transparent
  for (let i = 0; i < data.length; i += 4) {
    if (data[i + 3] > 0 && data[i] <= 10 && data[i + 1] <= 10 && data[i + 2] <= 10) {
      data[i] = data[i + 1] = data[i + 2] = data[i + 3] = 0;
    }
  }
}

async function writeWebp(data, dest) {
  defringeInPlace(data);
  const buf = await sharp(data, { raw: { width: SIZE, height: SIZE, channels: 4 } })
    .webp({ quality: 95, alphaQuality: 100, effort: 4 })
    .toBuffer();
  const tmp = dest + '.tmp.webp';
  fs.writeFileSync(tmp, buf);
  for (let attempt = 0; attempt < 12; attempt++) {
    try {
      if (fs.existsSync(dest)) fs.unlinkSync(dest);
      fs.copyFileSync(tmp, dest);
      fs.unlinkSync(tmp);
      return;
    } catch {
      await new Promise((r) => setTimeout(r, 80 * (attempt + 1)));
    }
  }
  console.warn('locked', path.basename(dest));
}

function slotsFor(nAnchors) {
  const slots = [];
  for (let i = 0; i < nAnchors; i++) {
    slots.push(Math.round((i * (COUNT - 1)) / (nAnchors - 1)));
  }
  slots[0] = 0;
  slots[nAnchors - 1] = COUNT - 1;
  if (nAnchors % 2 === 1) slots[Math.floor(nAnchors / 2)] = CENTER;
  for (let i = 1; i < slots.length; i++) {
    if (slots[i] <= slots[i - 1]) slots[i] = slots[i - 1] + 1;
  }
  slots[slots.length - 1] = COUNT - 1;
  return slots;
}

async function buildStrip(anchorPaths, outDir, prefix) {
  ensureDir(outDir);
  const anchors = [];
  for (const p of anchorPaths) {
    console.log(`[${prefix}] load`, path.basename(p));
    anchors.push(await loadRGBA(p));
  }
  const slots = slotsFor(anchors.length);
  console.log(`[${prefix}] slots`, slots.join(','));

  const frames = new Array(COUNT);

  for (let s = 0; s < slots.length - 1; s++) {
    const i0 = slots[s];
    const i1 = slots[s + 1];
    const a = anchors[s];
    const b = anchors[s + 1];
    frames[i0] = Buffer.from(a);
    frames[i1] = Buffer.from(b);
    for (let i = i0 + 1; i < i1; i++) {
      const t = (i - i0) / (i1 - i0);
      // Switch dominant at midpoint: warp from nearer anchor for sharper identity
      if (t < 0.5) {
        frames[i] = morphWarp(a, b, t);
      } else {
        // morph from B toward A with u = 1-t so B is primary
        frames[i] = morphWarp(b, a, 1 - t);
      }
    }
  }

  for (let i = 0; i < COUNT; i++) {
    if (!frames[i]) frames[i] = Buffer.from(anchors[0]);
    const dest = path.join(outDir, `${prefix}_${String(i).padStart(2, '0')}.webp`);
    await writeWebp(frames[i], dest);
    if (i % 10 === 0 || i === COUNT - 1) console.log(`[${prefix}] wrote`, path.basename(dest));
  }

  fs.writeFileSync(
    path.join(outDir, 'manifest.json'),
    JSON.stringify(
      {
        count: COUNT,
        centerIndex: CENTER,
        pattern: `${prefix}_XX.webp`,
        method: 'warp-dominant morph (no face blend) + edge defringe',
        slots,
        anchors: anchorPaths.map((p) => path.basename(p))
      },
      null,
      2
    )
  );
}

async function main() {
  ensureDir(hOut);
  ensureDir(vOut);

  const centre = path.join(gaze, 'centre.webp');
  const left = path.join(gaze, 'left.webp');
  const right = path.join(gaze, 'right.webp');
  const up = path.join(gaze, 'up.webp');
  const down = path.join(gaze, 'down.webp');

  const hAnchors = [left];
  for (const n of ['mid_left_30.jpg', 'mid_left_15.jpg']) {
    const p = pick(n);
    if (p) hAnchors.push(p);
  }
  hAnchors.push(centre);
  for (const n of ['mid_right_15.jpg', 'mid_right_30.jpg']) {
    const p = pick(n);
    if (p) hAnchors.push(p);
  }
  hAnchors.push(right);

  const vAnchors = [up];
  for (const n of ['mid_up_30.jpg', 'mid_up_15.jpg']) {
    const p = pick(n);
    if (p) vAnchors.push(p);
  }
  vAnchors.push(centre);
  for (const n of ['mid_down_15.jpg', 'mid_down_30.jpg']) {
    const p = pick(n);
    if (p) vAnchors.push(p);
  }
  vAnchors.push(down);

  console.log('H:', hAnchors.map((p) => path.basename(p)).join(' → '));
  await buildStrip(hAnchors, hOut, 'h');
  console.log('V:', vAnchors.map((p) => path.basename(p)).join(' → '));
  await buildStrip(vAnchors, vOut, 'v');

  const framesDir = path.join(gaze, 'frames');
  fs.copyFileSync(path.join(hOut, 'h_00.webp'), path.join(framesDir, 'frame_000.webp'));
  fs.copyFileSync(path.join(hOut, 'h_50.webp'), path.join(framesDir, 'frame_084.webp'));
  fs.copyFileSync(path.join(vOut, 'v_00.webp'), path.join(framesDir, 'frame_113.webp'));
  fs.copyFileSync(path.join(vOut, 'v_50.webp'), path.join(framesDir, 'frame_036.webp'));
  console.log('Done warp densify');
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
