/**
 * Dense strips from LOCKED user refs only.
 * Hybrid morph (warp + conflict-snap) + EDGE-ONLY black key (flood from borders)
 * + white fringe cleanup on silhouette only. Never punch inland dark pupils/hair.
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gaze = path.join(root, 'public/assets/images/gaze');
const hOut = path.join(gaze, 'horizontal');
const vOut = path.join(gaze, 'vertical');

const SIZE = 500;
const COUNT = 51;
const CENTER = 25;
const CONFLICT = 70;

function ensureDir(p) {
  fs.mkdirSync(p, { recursive: true });
}

async function loadRGBA(src) {
  const { data } = await sharp(src)
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });
  const buf = Buffer.from(data);
  edgeKeyBlack(buf);
  return buf;
}

/** Flood-fill transparent from borders through near-black / already-transparent. */
function edgeKeyBlack(data) {
  const n = SIZE * SIZE;
  const visited = new Uint8Array(n);
  const q = new Int32Array(n);
  let qh = 0;
  let qt = 0;
  const isKeyable = (i) => {
    const o = i * 4;
    if (data[o + 3] < 18) return true;
    return data[o] <= 18 && data[o + 1] <= 18 && data[o + 2] <= 18;
  };
  const push = (i) => {
    if (i < 0 || i >= n || visited[i] || !isKeyable(i)) return;
    visited[i] = 1;
    q[qt++] = i;
  };
  for (let x = 0; x < SIZE; x++) {
    push(x);
    push((SIZE - 1) * SIZE + x);
  }
  for (let y = 0; y < SIZE; y++) {
    push(y * SIZE);
    push(y * SIZE + SIZE - 1);
  }
  while (qh < qt) {
    const i = q[qh++];
    const o = i * 4;
    data[o] = data[o + 1] = data[o + 2] = data[o + 3] = 0;
    const x = i % SIZE;
    const y = (i / SIZE) | 0;
    if (x > 0) push(i - 1);
    if (x + 1 < SIZE) push(i + 1);
    if (y > 0) push(i - SIZE);
    if (y + 1 < SIZE) push(i + SIZE);
  }
}

function silhouetteStats(data) {
  let minX = SIZE,
    maxX = 0,
    minY = SIZE,
    maxY = 0,
    n = 0,
    sx = 0,
    sy = 0;
  for (let y = 0; y < SIZE; y++) {
    for (let x = 0; x < SIZE; x++) {
      if (data[(y * SIZE + x) * 4 + 3] < 40) continue;
      n++;
      sx += x;
      sy += y;
      if (x < minX) minX = x;
      if (x > maxX) maxX = x;
      if (y < minY) minY = y;
      if (y > maxY) maxY = y;
    }
  }
  if (!n) return { cx: SIZE / 2, cy: SIZE / 2, w: 1, h: 1 };
  return { cx: sx / n, cy: sy / n, w: Math.max(1, maxX - minX + 1), h: Math.max(1, maxY - minY + 1) };
}

function sample(data, x, y) {
  if (x < 0 || y < 0 || x > SIZE - 1 || y > SIZE - 1) return [0, 0, 0, 0];
  const x0 = Math.min(SIZE - 2, Math.max(0, Math.floor(x)));
  const y0 = Math.min(SIZE - 2, Math.max(0, Math.floor(y)));
  const fx = Math.min(1, Math.max(0, x - x0));
  const fy = Math.min(1, Math.max(0, y - y0));
  const i00 = (y0 * SIZE + x0) * 4;
  const i10 = i00 + 4;
  const i01 = i00 + SIZE * 4;
  const i11 = i01 + 4;
  const out = [0, 0, 0, 0];
  for (let c = 0; c < 4; c++) {
    out[c] =
      data[i00 + c] * (1 - fx) * (1 - fy) +
      data[i10 + c] * fx * (1 - fy) +
      data[i01 + c] * (1 - fx) * fy +
      data[i11 + c] * fx * fy;
  }
  return out;
}

function warpToward(src, srcStats, dstStats, t) {
  const out = Buffer.alloc(SIZE * SIZE * 4);
  const tt = Math.max(0, Math.min(1, t));
  const cx = srcStats.cx + (dstStats.cx - srcStats.cx) * tt;
  const cy = srcStats.cy + (dstStats.cy - srcStats.cy) * tt;
  const sw = srcStats.w + (dstStats.w - srcStats.w) * tt;
  const sh = srcStats.h + (dstStats.h - srcStats.h) * tt;
  const scaleX = Math.max(0.94, Math.min(1.06, srcStats.w / Math.max(1, sw)));
  const scaleY = Math.max(0.94, Math.min(1.06, srcStats.h / Math.max(1, sh)));

  for (let y = 0; y < SIZE; y++) {
    for (let x = 0; x < SIZE; x++) {
      const sx = srcStats.cx + (x - cx) * scaleX;
      const sy = srcStats.cy + (y - cy) * scaleY;
      const [r, g, b, a] = sample(src, sx, sy);
      const o = (y * SIZE + x) * 4;
      out[o] = r;
      out[o + 1] = g;
      out[o + 2] = b;
      out[o + 3] = a;
    }
  }
  return out;
}

function hybridMorph(a, b, t) {
  const sa = silhouetteStats(a);
  const sb = silhouetteStats(b);
  const wa = warpToward(a, sa, sb, t);
  const wb = warpToward(b, sb, sa, 1 - t);
  const out = Buffer.alloc(SIZE * SIZE * 4);
  const primaryIsA = t < 0.5;

  for (let i = 0; i < out.length; i += 4) {
    const aa = wa[i + 3];
    const ba = wb[i + 3];
    if (aa < 20 && ba < 20) continue;

    if (aa >= 20 && ba >= 20) {
      const dist =
        Math.abs(wa[i] - wb[i]) + Math.abs(wa[i + 1] - wb[i + 1]) + Math.abs(wa[i + 2] - wb[i + 2]);
      if (dist > CONFLICT) {
        const src = primaryIsA ? wa : wb;
        out[i] = src[i];
        out[i + 1] = src[i + 1];
        out[i + 2] = src[i + 2];
        out[i + 3] = Math.max(aa, ba);
      } else {
        out[i] = wa[i] * (1 - t) + wb[i] * t;
        out[i + 1] = wa[i + 1] * (1 - t) + wb[i + 1] * t;
        out[i + 2] = wa[i + 2] * (1 - t) + wb[i + 2] * t;
        out[i + 3] = Math.max(aa, ba);
      }
    } else if (aa >= 20) {
      out[i] = wa[i];
      out[i + 1] = wa[i + 1];
      out[i + 2] = wa[i + 2];
      out[i + 3] = aa;
    } else {
      out[i] = wb[i];
      out[i + 1] = wb[i + 1];
      out[i + 2] = wb[i + 2];
      out[i + 3] = ba;
    }
  }
  return out;
}

/** White/cyan fringe only on silhouette edge — never touch inland dark pixels. */
function defringeWhiteEdge(data) {
  const clone = Buffer.from(data);
  for (let y = 1; y < SIZE - 1; y++) {
    for (let x = 1; x < SIZE - 1; x++) {
      const idx = y * SIZE + x;
      const o = idx * 4;
      if (clone[o + 3] < 20) continue;
      let nearEmpty = false;
      for (const d of [-1, 1, -SIZE, SIZE]) {
        if (clone[(idx + d) * 4 + 3] < 20) {
          nearEmpty = true;
          break;
        }
      }
      if (!nearEmpty) continue;
      const r = clone[o],
        g = clone[o + 1],
        b = clone[o + 2];
      // Protect skin, hoodie blue, brown hair
      if (r - b > 18 && r > 70) continue;
      if (b > r + 20 && b > 60) continue;
      if (r < 110 && g < 90 && b < 80 && r > 25) continue;
      const white = r >= 190 && g >= 190 && b >= 190;
      const cyan = r >= 160 && g >= 175 && b >= 200 && Math.abs(r - g) < 40;
      if (white || cyan) data[o] = data[o + 1] = data[o + 2] = data[o + 3] = 0;
    }
  }
}

async function writeWebp(data, dest) {
  edgeKeyBlack(data);
  defringeWhiteEdge(data);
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
}

async function buildStrip(anchorPaths, outDir, prefix) {
  ensureDir(outDir);
  const anchors = [];
  for (const p of anchorPaths) {
    console.log(`[${prefix}] load`, path.basename(p));
    anchors.push(await loadRGBA(p));
  }
  const n = anchors.length;
  const slots = [];
  for (let i = 0; i < n; i++) slots.push(Math.round((i * (COUNT - 1)) / (n - 1)));
  slots[0] = 0;
  slots[n - 1] = COUNT - 1;
  if (n === 3) slots[1] = CENTER;
  console.log(`[${prefix}] slots`, slots.join(','));

  const frames = new Array(COUNT);
  for (let s = 0; s < n - 1; s++) {
    const i0 = slots[s];
    const i1 = slots[s + 1];
    frames[i0] = Buffer.from(anchors[s]);
    frames[i1] = Buffer.from(anchors[s + 1]);
    for (let i = i0 + 1; i < i1; i++) {
      const t = (i - i0) / (i1 - i0);
      frames[i] = hybridMorph(anchors[s], anchors[s + 1], t);
    }
  }

  for (let i = 0; i < COUNT; i++) {
    if (!frames[i]) frames[i] = Buffer.from(anchors[0]);
    await writeWebp(frames[i], path.join(outDir, `${prefix}_${String(i).padStart(2, '0')}.webp`));
    if (i % 10 === 0 || i === COUNT - 1) console.log(`[${prefix}] wrote`, i);
  }

  fs.writeFileSync(
    path.join(outDir, 'manifest.json'),
    JSON.stringify(
      {
        count: COUNT,
        centerIndex: CENTER,
        method: 'hybrid warp+conflict-snap; edge-only black key; white fringe',
        slots,
        anchors: anchorPaths.map((p) => path.basename(p))
      },
      null,
      2
    )
  );
}

async function main() {
  const centre = path.join(gaze, 'centre.webp');
  const left = path.join(gaze, 'left.webp');
  const right = path.join(gaze, 'right.webp');
  const up = path.join(gaze, 'up.webp');
  const down = path.join(gaze, 'down.webp');

  await buildStrip([left, centre, right], hOut, 'h');
  await buildStrip([up, centre, down], vOut, 'v');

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
