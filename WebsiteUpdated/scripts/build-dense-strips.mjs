/**
 * Option B densifier (stable):
 * Between locked keypose anchors, create N intermediate frames via
 * sharp-weighted morph on RGB + alpha, THEN de-ghost by snapping alpha
 * to dominant pose (opaque single-character feel) using max-alpha gate.
 *
 * For nearby anchors (left mids / right mids) morph is acceptable.
 * Endpoints forced from original keyposes.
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
const work = path.join(root, 'storage/app/gaze-dense');

const SIZE = 500;
const H_COUNT = 51;
const V_COUNT = 51;

function ensureDir(p) {
  fs.mkdirSync(p, { recursive: true });
}

async function loadRGBA(src) {
  const { data, info } = await sharp(src)
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });
  return { data: Buffer.from(data), w: info.width, h: info.height };
}

function removeBlackAndWhiteFringe(data, w, h) {
  const n = w * h;
  const visited = new Uint8Array(n);
  const queue = new Int32Array(n);
  let qh = 0;
  let qt = 0;
  const isBlack = (i) => {
    const o = i * 4;
    return data[o + 3] > 0 && data[o] <= 28 && data[o + 1] <= 28 && data[o + 2] <= 28;
  };
  const push = (i) => {
    if (i < 0 || i >= n || visited[i] || !isBlack(i)) return;
    visited[i] = 1;
    queue[qt++] = i;
  };
  for (let x = 0; x < w; x++) {
    push(x);
    push((h - 1) * w + x);
  }
  for (let y = 0; y < h; y++) {
    push(y * w);
    push(y * w + (w - 1));
  }
  while (qh < qt) {
    const i = queue[qh++];
    const x = i % w;
    const y = (i / w) | 0;
    if (x > 0) push(i - 1);
    if (x + 1 < w) push(i + 1);
    if (y > 0) push(i - w);
    if (y + 1 < h) push(i + w);
  }
  for (let i = 0; i < n; i++) {
    if (!visited[i]) continue;
    const o = i * 4;
    data[o] = data[o + 1] = data[o + 2] = data[o + 3] = 0;
  }
  for (let y = 1; y < h - 1; y++) {
    for (let x = 1; x < w - 1; x++) {
      const i = y * w + x;
      const o = i * 4;
      if (data[o + 3] === 0) continue;
      let near = false;
      for (const d of [-1, 1, -w, w]) {
        if (data[(i + d) * 4 + 3] === 0) {
          near = true;
          break;
        }
      }
      if (!near) continue;
      const r = data[o];
      const g = data[o + 1];
      const b = data[o + 2];
      if (r - b > 18) continue;
      if (r >= 195 && g >= 195 && b >= 195) {
        data[o] = data[o + 1] = data[o + 2] = data[o + 3] = 0;
      }
    }
  }
}

/**
 * Dominant-pose morph:
 * - Pick primary image by t (<0.5 => A else B)
 * - Copy primary fully opaque
 * - Only fill transparent holes from secondary (no double-face overlay)
 * This avoids ghost eyes while still allowing silhouette growth/shrink.
 */
function morphDominant(a, b, t) {
  const out = Buffer.alloc(a.data.length);
  const primary = t < 0.5 ? a.data : b.data;
  const secondary = t < 0.5 ? b.data : a.data;
  for (let i = 0; i < a.data.length; i += 4) {
    const pa = primary[i + 3];
    const sa = secondary[i + 3];
    if (pa >= 20) {
      out[i] = primary[i];
      out[i + 1] = primary[i + 1];
      out[i + 2] = primary[i + 2];
      out[i + 3] = pa;
    } else if (sa >= 20) {
      // Soft reveal of secondary only in empty primary regions
      const k = t < 0.5 ? t * 2 : (1 - t) * 2; // 0 at ends, 1 at mid
      out[i] = secondary[i];
      out[i + 1] = secondary[i + 1];
      out[i + 2] = secondary[i + 2];
      out[i + 3] = Math.round(sa * Math.min(1, 0.35 + 0.65 * k));
    } else {
      out[i] = out[i + 1] = out[i + 2] = out[i + 3] = 0;
    }
  }
  return out;
}

async function writeWebp(data, dest) {
  removeBlackAndWhiteFringe(data, SIZE, SIZE);
  const buf = await sharp(data, { raw: { width: SIZE, height: SIZE, channels: 4 } })
    .webp({ quality: 95, alphaQuality: 100, effort: 4 })
    .toBuffer();
  const tmp = dest + '.tmp.webp';
  fs.writeFileSync(tmp, buf);
  for (let i = 0; i < 10; i++) {
    try {
      if (fs.existsSync(dest)) fs.unlinkSync(dest);
      fs.copyFileSync(tmp, dest);
      fs.unlinkSync(tmp);
      return;
    } catch {
      await new Promise((r) => setTimeout(r, 120 * (i + 1)));
    }
  }
  console.warn('locked keep', path.basename(tmp));
}

async function buildStrip(anchorPaths, outDir, prefix, count, centerIndex) {
  ensureDir(outDir);
  const anchors = [];
  for (const p of anchorPaths) {
    console.log('load', path.basename(p));
    anchors.push(await loadRGBA(p));
  }

  // Map each output index to segment + local t
  const segs = anchors.length - 1;
  const frames = [];
  for (let i = 0; i < count; i++) {
    const u = i / (count - 1); // 0..1 across full strip
    const f = u * segs;
    const s = Math.min(segs - 1, Math.floor(f));
    const t = f - s;
    let data;
    if (i === centerIndex) {
      data = Buffer.from(anchors[Math.floor(anchors.length / 2)].data);
    } else if (i === 0) {
      data = Buffer.from(anchors[0].data);
    } else if (i === count - 1) {
      data = Buffer.from(anchors[anchors.length - 1].data);
    } else {
      data = morphDominant(anchors[s], anchors[s + 1], t);
    }
    frames.push(data);
  }

  for (let i = 0; i < count; i++) {
    const dest = path.join(outDir, `${prefix}_${String(i).padStart(2, '0')}.webp`);
    await writeWebp(frames[i], dest);
    if (i % 10 === 0 || i === count - 1) console.log('wrote', path.basename(dest));
  }

  fs.writeFileSync(
    path.join(outDir, 'manifest.json'),
    JSON.stringify(
      {
        count,
        centerIndex,
        pattern: `${prefix}_XX.webp`,
        anchors: anchorPaths.map((p) => path.basename(p)),
        note: 'Dense strip from locked keyposes; dominant-pose morph (no double-face blend)'
      },
      null,
      2
    )
  );
}

async function main() {
  ensureDir(work);
  ensureDir(hOut);
  ensureDir(vOut);

  const centre = path.join(gaze, 'centre.webp');
  const left = path.join(gaze, 'left.webp');
  const right = path.join(gaze, 'right.webp');
  const up = path.join(gaze, 'up.webp');
  const down = path.join(gaze, 'down.webp');

  // Prefer AI mid anchors generated from locked refs; fallback to older JPGs
  const pick = (...names) => {
    for (const name of names) {
      const p = path.join(assets, name);
      if (fs.existsSync(p)) return p;
    }
    return null;
  };

  const hAnchors = [left];
  const ml30 = pick('mid_left_30.jpg', 'mid_left_30.png', 'h_left_3.jpg');
  const ml15 = pick('mid_left_15.jpg', 'mid_left_15.png', 'h_left_1.jpg');
  if (ml30) hAnchors.push(ml30);
  if (ml15) hAnchors.push(ml15);
  hAnchors.push(centre);
  const mr15 = pick('mid_right_15.jpg', 'mid_right_15.png', 'h_right_1.jpg');
  const mr30 = pick('mid_right_30.jpg', 'mid_right_30.png', 'h_right_3.jpg');
  if (mr15) hAnchors.push(mr15);
  if (mr30) hAnchors.push(mr30);
  hAnchors.push(right);

  const vAnchors = [up];
  const mu30 = pick('mid_up_30.jpg', 'mid_up_30.png');
  const mu15 = pick('mid_up_15.jpg', 'mid_up_15.png');
  if (mu30) vAnchors.push(mu30);
  if (mu15) vAnchors.push(mu15);
  vAnchors.push(centre);
  const md15 = pick('mid_down_15.jpg', 'mid_down_15.png');
  const md30 = pick('mid_down_30.jpg', 'mid_down_30.png');
  if (md15) vAnchors.push(md15);
  if (md30) vAnchors.push(md30);
  vAnchors.push(down);

  console.log('H anchors:', hAnchors.map((p) => path.basename(p)).join(' → '));
  await buildStrip(hAnchors, hOut, 'h', H_COUNT, 25);

  console.log('V anchors:', vAnchors.map((p) => path.basename(p)).join(' → '));
  await buildStrip(vAnchors, vOut, 'v', V_COUNT, 25);

  // Force exact keyposes at ends/centre from originals
  const leftR = await loadRGBA(left);
  const rightR = await loadRGBA(right);
  const centreR = await loadRGBA(centre);
  const upR = await loadRGBA(up);
  const downR = await loadRGBA(down);
  await writeWebp(Buffer.from(leftR.data), path.join(hOut, 'h_00.webp'));
  await writeWebp(Buffer.from(centreR.data), path.join(hOut, 'h_25.webp'));
  await writeWebp(Buffer.from(rightR.data), path.join(hOut, 'h_50.webp'));
  await writeWebp(Buffer.from(upR.data), path.join(vOut, 'v_00.webp'));
  await writeWebp(Buffer.from(centreR.data), path.join(vOut, 'v_25.webp'));
  await writeWebp(Buffer.from(downR.data), path.join(vOut, 'v_50.webp'));

  console.log('Done dense strips H=', H_COUNT, 'V=', V_COUNT);
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
