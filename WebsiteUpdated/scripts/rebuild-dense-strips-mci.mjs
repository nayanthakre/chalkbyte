/**
 * Rebuild dense H/V strips — pairwise MCI between anchors for exact frame counts.
 * Then black-key + skin-safe white-edge defringe. Lock ends/centre to refs.
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { spawnSync } from 'child_process';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gaze = path.join(root, 'public/assets/images/gaze');
const assets = path.resolve(
  'C:/Users/Scalar Techhub/.cursor/projects/c-Users-Scalar-Techhub-Downloads-chalkbyte/assets'
);
const workRoot = path.join(root, 'storage/app/gaze-dense-mci');
const hOut = path.join(gaze, 'horizontal');
const vOut = path.join(gaze, 'vertical');

const SIZE = 500;
const H_COUNT = 51;
const V_COUNT = 51;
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
  const { data, info } = await sharp(src)
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });
  return { data: Buffer.from(data), w: info.width, h: info.height };
}

async function flattenToBlackPng(rgba, dest) {
  const out = Buffer.alloc(SIZE * SIZE * 3);
  for (let i = 0, j = 0; i < rgba.data.length; i += 4, j += 3) {
    const a = rgba.data[i + 3] / 255;
    out[j] = Math.round(rgba.data[i] * a);
    out[j + 1] = Math.round(rgba.data[i + 1] * a);
    out[j + 2] = Math.round(rgba.data[i + 2] * a);
  }
  await sharp(out, { raw: { width: SIZE, height: SIZE, channels: 3 } }).png().toFile(dest);
}

function keyAndDefringe(rgb, w, h) {
  const rgba = Buffer.alloc(w * h * 4);
  for (let i = 0, j = 0; i < rgb.length; i += 3, j += 4) {
    const r = rgb[i];
    const g = rgb[i + 1];
    const b = rgb[i + 2];
    const lum = (r + g + b) / 3;
    if (lum <= 14 && Math.max(r, g, b) <= 22) {
      rgba[j] = rgba[j + 1] = rgba[j + 2] = rgba[j + 3] = 0;
    } else {
      rgba[j] = r;
      rgba[j + 1] = g;
      rgba[j + 2] = b;
      rgba[j + 3] = 255;
    }
  }

  const clone = Buffer.from(rgba);
  for (let y = 1; y < h - 1; y++) {
    for (let x = 1; x < w - 1; x++) {
      const idx = y * w + x;
      const o = idx * 4;
      if (clone[o + 3] === 0) continue;
      let nearEmpty = false;
      for (const d of [-1, 1, -w, w, -w - 1, -w + 1, w - 1, w + 1]) {
        if (clone[(idx + d) * 4 + 3] === 0) {
          nearEmpty = true;
          break;
        }
      }
      if (!nearEmpty) continue;
      const r = clone[o];
      const g = clone[o + 1];
      const b = clone[o + 2];
      if (r - b > 22 && r > 80) continue;
      if (b > r + 25 && b > 80) continue;
      if (r < 90 && g < 70 && b < 55) continue;
      const isHalo =
        (r >= 185 && g >= 185 && b >= 185) ||
        (r >= 160 && g >= 175 && b >= 200 && Math.abs(r - g) < 40);
      if (isHalo) rgba[o] = rgba[o + 1] = rgba[o + 2] = rgba[o + 3] = 0;
    }
  }
  return rgba;
}

async function writeWebp(rgba, dest) {
  const buf = await sharp(rgba, { raw: { width: SIZE, height: SIZE, channels: 4 } })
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

function runFfmpeg(args) {
  const res = spawnSync('ffmpeg', ['-y', '-hide_banner', '-loglevel', 'error', ...args], {
    encoding: 'utf8',
    maxBuffer: 20 * 1024 * 1024
  });
  if (res.status !== 0) {
    throw new Error(`ffmpeg failed: ${res.stderr || res.stdout || res.status}`);
  }
}

/** Exact MCI between two stills → `steps` frames AFTER start (includes end). */
async function mciPair(aPng, bPng, steps, outDir) {
  ensureDir(outDir);
  for (const f of fs.readdirSync(outDir)) {
    try {
      fs.unlinkSync(path.join(outDir, f));
    } catch {
      /* ignore */
    }
  }
  // Need ≥3 input frames for minterpolate: A,A,B,B,B then trim middle morph
  // Duration of morph window ≈ 1/rate seconds between A-block and B-block.
  // Want `steps` frames covering A→B inclusive → generate steps+2, keep evenly.
  const rate = 2; // input hold fps for repeated stills
  runFfmpeg([
    '-r',
    String(rate),
    '-stream_loop',
    '1',
    '-i',
    aPng,
    '-r',
    String(rate),
    '-stream_loop',
    '2',
    '-i',
    bPng,
    '-filter_complex',
    `[0][1]concat=n=2:v=1:a=0,minterpolate=fps=${steps * 2}:mi_mode=mci:mc_mode=aobmc:me_mode=bidir:vsbmc=1:scd=none,setpts=PTS-STARTPTS`,
    '-frames:v',
    String(steps * 3),
    path.join(outDir, 't_%03d.png')
  ]);

  const files = fs
    .readdirSync(outDir)
    .filter((f) => f.startsWith('t_') && f.endsWith('.png'))
    .sort();
  if (files.length < 3) throw new Error(`pair interp too short: ${files.length}`);

  // Sample `steps+1` frames spanning first→last of the morph (include both ends)
  const want = steps + 1; // start..end inclusive
  const picked = [];
  for (let i = 0; i < want; i++) {
    const idx = Math.round((i / (want - 1)) * (files.length - 1));
    picked.push(path.join(outDir, files[idx]));
  }
  return picked; // length = steps+1 (includes A and B)
}

function anchorSlots(count, nAnchors) {
  // Place anchors evenly across 0..count-1, force first/last
  const slots = [];
  for (let i = 0; i < nAnchors; i++) {
    slots.push(Math.round((i * (count - 1)) / (nAnchors - 1)));
  }
  slots[0] = 0;
  slots[nAnchors - 1] = count - 1;
  // Ensure centre index lands on middle anchor if nAnchors odd
  if (nAnchors % 2 === 1) {
    slots[Math.floor(nAnchors / 2)] = CENTER;
  }
  // Fix duplicates by nudging
  for (let i = 1; i < slots.length; i++) {
    if (slots[i] <= slots[i - 1]) slots[i] = slots[i - 1] + 1;
  }
  slots[slots.length - 1] = count - 1;
  return slots;
}

async function buildStrip(anchorPaths, outDir, prefix, count) {
  ensureDir(outDir);
  const work = path.join(workRoot, prefix);
  ensureDir(work);

  const rgbaAnchors = [];
  const flat = [];
  for (let i = 0; i < anchorPaths.length; i++) {
    console.log(`[${prefix}] load`, path.basename(anchorPaths[i]));
    const rgba = await loadRGBA(anchorPaths[i]);
    rgbaAnchors.push(rgba);
    const fp = path.join(work, `a_${String(i).padStart(2, '0')}.png`);
    await flattenToBlackPng(rgba, fp);
    flat.push(fp);
  }

  const slots = anchorSlots(count, anchorPaths.length);
  console.log(`[${prefix}] anchor slots`, slots.join(','));

  /** @type {(Buffer|null)[]} */
  const frames = new Array(count).fill(null);

  // Place exact anchors first (pre-defringe later)
  for (let ai = 0; ai < rgbaAnchors.length; ai++) {
    frames[slots[ai]] = Buffer.from(rgbaAnchors[ai].data);
  }

  for (let s = 0; s < slots.length - 1; s++) {
    const i0 = slots[s];
    const i1 = slots[s + 1];
    const steps = i1 - i0; // number of advances
    console.log(`[${prefix}] segment ${s}: ${i0}→${i1} (${steps} steps)`);
    const pairDir = path.join(work, `pair_${s}`);
    const picked = await mciPair(flat[s], flat[s + 1], Math.max(steps, 2), pairDir);

    // picked includes ends; map interiors
    for (let k = 1; k < steps; k++) {
      const t = k / steps;
      const pIdx = Math.round(t * (picked.length - 1));
      const pngPath = picked[pIdx];
      const { data } = await sharp(pngPath)
        .resize(SIZE, SIZE, { fit: 'cover' })
        .removeAlpha()
        .raw()
        .toBuffer({ resolveWithObject: true });
      frames[i0 + k] = keyAndDefringe(data, SIZE, SIZE);
    }
  }

  // Fill any holes (shouldn't happen)
  for (let i = 0; i < count; i++) {
    if (!frames[i]) {
      const src = i < CENTER ? rgbaAnchors[0] : rgbaAnchors[rgbaAnchors.length - 1];
      frames[i] = Buffer.from(src.data);
    }
  }

  // Defringe locked anchors too (edge-only from RGB flatten roundtrip)
  for (let ai = 0; ai < slots.length; ai++) {
    const i = slots[ai];
    const src = rgbaAnchors[ai].data;
    const rgb = Buffer.alloc(SIZE * SIZE * 3);
    for (let p = 0, q = 0; p < src.length; p += 4, q += 3) {
      const a = src[p + 3] / 255;
      rgb[q] = Math.round(src[p] * a);
      rgb[q + 1] = Math.round(src[p + 1] * a);
      rgb[q + 2] = Math.round(src[p + 2] * a);
    }
    const cleaned = keyAndDefringe(rgb, SIZE, SIZE);
    // Restore inland opaque pixels from original keypose
    for (let p = 0; p < cleaned.length; p += 4) {
      if (src[p + 3] >= 200) {
        // keep original RGB; only allow fringe tool to punch edge holes
        if (cleaned[p + 3] > 0) {
          cleaned[p] = src[p];
          cleaned[p + 1] = src[p + 1];
          cleaned[p + 2] = src[p + 2];
          cleaned[p + 3] = src[p + 3];
        }
      } else if (src[p + 3] < 20) {
        cleaned[p] = cleaned[p + 1] = cleaned[p + 2] = cleaned[p + 3] = 0;
      }
    }
    frames[i] = cleaned;
  }

  for (let i = 0; i < count; i++) {
    const dest = path.join(outDir, `${prefix}_${String(i).padStart(2, '0')}.webp`);
    await writeWebp(frames[i], dest);
    if (i % 10 === 0 || i === count - 1) console.log(`[${prefix}] wrote`, path.basename(dest));
  }

  fs.writeFileSync(
    path.join(outDir, 'manifest.json'),
    JSON.stringify(
      {
        count,
        centerIndex: CENTER,
        pattern: `${prefix}_XX.webp`,
        method: 'pairwise ffmpeg minterpolate mci + black-key + edge defringe',
        slots,
        anchors: anchorPaths.map((p) => path.basename(p))
      },
      null,
      2
    )
  );
}

async function main() {
  ensureDir(workRoot);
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
  await buildStrip(hAnchors, hOut, 'h', H_COUNT);

  console.log('V:', vAnchors.map((p) => path.basename(p)).join(' → '));
  await buildStrip(vAnchors, vOut, 'v', V_COUNT);

  const framesDir = path.join(gaze, 'frames');
  fs.copyFileSync(path.join(hOut, 'h_00.webp'), path.join(framesDir, 'frame_000.webp'));
  fs.copyFileSync(path.join(hOut, 'h_50.webp'), path.join(framesDir, 'frame_084.webp'));
  fs.copyFileSync(path.join(vOut, 'v_00.webp'), path.join(framesDir, 'frame_113.webp'));
  fs.copyFileSync(path.join(vOut, 'v_50.webp'), path.join(framesDir, 'frame_036.webp'));

  console.log('Done');
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
