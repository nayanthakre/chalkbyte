/**
 * Build a 17-frame razor-sharp, torso-aligned, zero-halo horizontal gaze strip
 * (h_00.webp .. h_16.webp, centre = h_08.webp) combining existing cleaned frames
 * and newly generated crisp intermediate poses on pure #FFFFFF white backgrounds.
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const gazeDir = path.resolve(__dirname, '../public/assets/images/gaze');
const horizDir = path.join(gazeDir, 'horizontal');

const SIZE = 500;
const MAX_TORSO_Y = 477;
const MIN_COMPONENT_PIXELS = 250;

/**
 * Remove pure white (#FFFFFF) background via border-seeded flood-fill,
 * then de-fringe and feather the 2px boundary so zero white halo appears on blue backgrounds.
 */
function removeWhiteBackground(data, w, h) {
  const n = w * h;
  const visited = new Uint8Array(n);
  const queue = new Int32Array(n);
  let qh = 0, qt = 0;

  // Border-connected near-white pixels (white background only — never touches enclosed eyes/drawstrings)
  const isBgWhite = (i) => {
    const o = i * 4;
    const r = data[o], g = data[o + 1], b = data[o + 2];
    const mn = Math.min(r, g, b);
    const mx = Math.max(r, g, b);
    return mn >= 232 && (mx - mn) <= 18;
  };

  const push = (i) => {
    if (i < 0 || i >= n || visited[i]) return;
    if (!isBgWhite(i)) return;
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
    const u = queue[qh++];
    const x = u % w, y = (u / w) | 0;
    if (x > 0) push(u - 1);
    if (x + 1 < w) push(u + 1);
    if (y > 0) push(u - w);
    if (y + 1 < h) push(u + w);
  }

  for (let i = 0; i < n; i++) {
    if (!visited[i]) continue;
    const o = i * 4;
    data[o] = 0;
    data[o + 1] = 0;
    data[o + 2] = 0;
    data[o + 3] = 0;
  }

  // Also clear any tiny enclosed pure-white background gaps trapped between upper hair curls (y < 152, above eyes)
  for (let y = 0; y < 152; y++) {
    for (let x = 0; x < w; x++) {
      const i = y * w + x;
      if (data[i * 4 + 3] === 0) continue;
      if (isBgWhite(i)) {
        const o = i * 4;
        data[o] = 0;
        data[o + 1] = 0;
        data[o + 2] = 0;
        data[o + 3] = 0;
      }
    }
  }

  // De-fringe 2 passes of anti-aliased white halo around silhouette edges:
  // Recover true foreground color from white-blended edge pixels (C_obs = a*C_fg + (1-a)*255)
  for (let pass = 0; pass < 2; pass++) {
    const alphaCopy = new Uint8Array(n);
    for (let i = 0; i < n; i++) alphaCopy[i] = data[i * 4 + 3];

    for (let y = 1; y < h - 1; y++) {
      for (let x = 1; x < w - 1; x++) {
        const i = y * w + x;
        if (alphaCopy[i] === 0) continue;

        let touchesClear = false;
        let fgR = 0, fgG = 0, fgB = 0, fgCnt = 0;
        for (let oy = -1; oy <= 1; oy++) {
          for (let ox = -1; ox <= 1; ox++) {
            if (ox === 0 && oy === 0) continue;
            const nb = (y + oy) * w + (x + ox);
            if (alphaCopy[nb] === 0) {
              touchesClear = true;
            } else if (alphaCopy[nb] === 255) {
              const no = nb * 4;
              const nMin = Math.min(data[no], data[no + 1], data[no + 2]);
              if (nMin < 200) {
                fgR += data[no];
                fgG += data[no + 1];
                fgB += data[no + 2];
                fgCnt++;
              }
            }
          }
        }
        if (!touchesClear) continue;

        const o = i * 4;
        const r = data[o], g = data[o + 1], b = data[o + 2];
        const lum = 0.3 * r + 0.59 * g + 0.11 * b;
        const sat = Math.max(r, g, b) - Math.min(r, g, b);

        // Light neutral edge pixel blended with white background
        if (lum > 145 && sat < 45) {
          const estAlpha = Math.max(0, Math.min(1, (245 - lum) / 100));
          data[o + 3] = Math.round(data[o + 3] * estAlpha);
          if (fgCnt > 0 && data[o + 3] > 0) {
            data[o] = Math.round(fgR / fgCnt);
            data[o + 1] = Math.round(fgG / fgCnt);
            data[o + 2] = Math.round(fgB / fgCnt);
          } else if (data[o + 3] === 0) {
            data[o] = 0; data[o + 1] = 0; data[o + 2] = 0;
          }
        }
      }
    }
  }
}

function removeSmallIslands(data, w, h) {
  const n = w * h;
  const visited = new Uint8Array(n);
  const queue = new Int32Array(n);
  for (let i = 0; i < n; i++) {
    if (visited[i] || data[i * 4 + 3] < 24) continue;
    let qh = 0, qt = 0;
    visited[i] = 1;
    queue[qt++] = i;
    while (qh < qt) {
      const u = queue[qh++];
      const x = u % w, y = (u / w) | 0;
      if (x > 0 && !visited[u - 1] && data[(u - 1) * 4 + 3] >= 24) { visited[u - 1] = 1; queue[qt++] = u - 1; }
      if (x + 1 < w && !visited[u + 1] && data[(u + 1) * 4 + 3] >= 24) { visited[u + 1] = 1; queue[qt++] = u + 1; }
      if (y > 0 && !visited[u - w] && data[(u - w) * 4 + 3] >= 24) { visited[u - w] = 1; queue[qt++] = u - w; }
      if (y + 1 < h && !visited[u + w] && data[(u + w) * 4 + 3] >= 24) { visited[u + w] = 1; queue[qt++] = u + w; }
    }
    if (qt < MIN_COMPONENT_PIXELS) {
      for (let k = 0; k < qt; k++) {
        const o = queue[k] * 4;
        data[o] = 0; data[o + 1] = 0; data[o + 2] = 0; data[o + 3] = 0;
      }
    }
  }
}

function findBestTorsoShift(data, ref) {
  let best = { mad: Infinity, dx: 0, dy: 0 };
  for (let dy = -16; dy <= 16; dy++) {
    for (let dx = -16; dx <= 16; dx++) {
      let err = 0, n = 0;
      for (let y = 340; y < 470; y += 2) {
        const sy = y - dy;
        if (sy < 0 || sy >= SIZE) continue;
        for (let x = 145; x < 355; x += 2) {
          const sx = x - dx;
          if (sx < 0 || sx >= SIZE) continue;
          const i = (y * SIZE + x) * 4;
          const j = (sy * SIZE + sx) * 4;
          if (ref[i + 3] < 128 && data[j + 3] < 128) continue;
          err +=
            Math.abs(ref[i] - data[j]) +
            Math.abs(ref[i + 1] - data[j + 1]) +
            Math.abs(ref[i + 2] - data[j + 2]) +
            Math.abs(ref[i + 3] - data[j + 3]);
          n++;
        }
      }
      const mad = err / (n || 1);
      if (mad < best.mad) best = { mad, dx, dy };
    }
  }
  return best;
}

function shiftAndLockBottom(data, dx, dy, refData) {
  const out = Buffer.alloc(data.length);
  for (let y = 0; y < SIZE; y++) {
    const sy = y - dy;
    if (sy < 0 || sy >= SIZE) continue;
    for (let x = 0; x < SIZE; x++) {
      const sx = x - dx;
      if (sx < 0 || sx >= SIZE) continue;
      const dst = (y * SIZE + x) * 4;
      const src = (sy * SIZE + sx) * 4;
      out[dst] = data[src];
      out[dst + 1] = data[src + 1];
      out[dst + 2] = data[src + 2];
      out[dst + 3] = data[src + 3];

      if (y >= MAX_TORSO_Y - 2) {
        out[dst + 3] = Math.min(out[dst + 3], refData[dst + 3]);
        if (out[dst + 3] === 0) {
          out[dst] = 0; out[dst + 1] = 0; out[dst + 2] = 0;
        }
      }
    }
  }
  return out;
}

async function processSource(entry, refRaw) {
  const rawBuf = fs.readFileSync(entry.src);
  let pipeline = sharp(rawBuf).resize(SIZE, SIZE, { fit: 'cover', kernel: 'lanczos3' });
  if (entry.sharpen) {
    pipeline = pipeline.sharpen({ sigma: 0.9, m1: 0.7, m2: 1.4 });
  }
  const { data } = await pipeline.ensureAlpha().raw().toBuffer({ resolveWithObject: true });

  if (entry.whiteBg) {
    removeWhiteBackground(data, SIZE, SIZE);
  }
  removeSmallIslands(data, SIZE, SIZE);

  const shift = findBestTorsoShift(data, refRaw);
  const aligned = shiftAndLockBottom(data, shift.dx, shift.dy, refRaw);

  const webp = await sharp(aligned, {
    raw: { width: SIZE, height: SIZE, channels: 4 }
  })
    .webp({ quality: 94, alphaQuality: 100 })
    .toBuffer();

  return { webp, aligned, shift };
}

async function main() {
  const artDir = process.argv[2];
  const baseDir = process.argv[3];
  if (!artDir || !baseDir) {
    console.error('Usage: node build-crisp-horizontal.mjs <artifactsDir> <cleanedBase11Dir>');
    process.exit(1);
  }

  const refRaw = await sharp(fs.readFileSync(path.join(gazeDir, 'centre.webp')))
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer();

  // 15-frame symmetric, full-hair, true 3D head-rotation horizontal sequence
  // (7 left + 1 centre + 7 right — zero creepy side-eye, zero bald ear patches)
  const sequence = [
    { src: path.join(baseDir, 'h_00.webp'), whiteBg: false, sharpen: true,  label: 'L7 full-left' },
    { src: path.join(artDir,  'h_01_80pct_left_v3_1795862497391.jpg'), whiteBg: true, sharpen: false, label: 'L6 near-full-left' },
    { src: path.join(artDir,  'gaze_h_70_left_final_1795862978719.jpg'), whiteBg: true, sharpen: false, label: 'L5 strong-left' },
    { src: path.join(artDir,  'left_mid_v3_1795858603722.jpg'), whiteBg: true, sharpen: false, label: 'L4 mid-far-left' },
    { src: path.join(baseDir, 'h_03.webp'), whiteBg: false, sharpen: false, label: 'L3 medium-left' },
    { src: path.join(artDir,  'gaze_h_30_left_v3_1795862938492.jpg'), whiteBg: true, sharpen: false, label: 'L2 quarter-left' },
    { src: path.join(artDir,  'boy_head_left_20deg_v3_1795860508383.jpg'), whiteBg: true, sharpen: false, label: 'L1 slight-left' },
    { src: path.join(gazeDir, 'centre.webp'), whiteBg: false, sharpen: false, label: 'C0 centre' },
    { src: path.join(artDir,  'h_boy_right_20deg_v3_1795860506122.jpg'), whiteBg: true, sharpen: false, label: 'R1 slight-right' },
    { src: path.join(artDir,  'boy_right_turn_mirror_h04_1795860525798.jpg'), whiteBg: true, sharpen: false, label: 'R2 quarter-right' },
    { src: path.join(artDir,  'h_06_07_midpoint_30pct_right_v2_1795862925142.jpg'), whiteBg: true, sharpen: false, label: 'R3 medium-right' },
    { src: path.join(artDir,  'gaze_h_mid_07_08_1795862904509.jpg'), whiteBg: true, sharpen: false, label: 'R4 mid-far-right' },
    { src: path.join(artDir,  'h_boy_right_20deg_v2_1795860484288.jpg'), whiteBg: true, sharpen: false, label: 'R5 strong-right' },
    { src: path.join(artDir,  'h_09_halfway_80pct_v3_1795862496277.jpg'), whiteBg: true, sharpen: false, label: 'R6 near-full-right' },
    { src: path.join(baseDir, 'h_10.webp'), whiteBg: false, sharpen: true,  label: 'R7 full-right' }
  ];

  // Clear old h_*.webp
  for (const f of fs.readdirSync(horizDir)) {
    if (/^h_\d+\.webp$/i.test(f)) fs.unlinkSync(path.join(horizDir, f));
  }

  let prev = null;
  const diffs = [];
  for (let i = 0; i < sequence.length; i++) {
    const { webp, aligned, shift } = await processSource(sequence[i], refRaw);
    const name = `h_${String(i).padStart(2, '0')}.webp`;
    fs.writeFileSync(path.join(horizDir, name), webp);

    let diff = 0;
    if (prev) {
      for (let p = 0; p < aligned.length; p += 4) {
        const aa = aligned[p + 3] / 255, bb = prev[p + 3] / 255;
        diff +=
          Math.abs(aligned[p] * aa - prev[p] * bb) +
          Math.abs(aligned[p + 1] * aa - prev[p + 1] * bb) +
          Math.abs(aligned[p + 2] * aa - prev[p + 2] * bb);
      }
      diff = Math.round(diff / (SIZE * SIZE));
    }
    diffs.push(diff);
    prev = aligned;
    console.log(name, sequence[i].label.padEnd(18), 'shift:', `${shift.dx},${shift.dy}`.padEnd(6), 'diffFromPrev:', diff, 'bytes:', webp.length);
  }

  const centerIndex = Math.floor(sequence.length / 2);
  // Compute symmetric arc-length positions in [-1..0..+1] so head rotation speed is visually uniform
  const leftCum = [0];
  for (let i = centerIndex - 1; i >= 0; i--) {
    leftCum.unshift(leftCum[0] + Math.max(4, diffs[i + 1]));
  }
  const leftTotal = leftCum[0] || 1;
  const rightCum = [0];
  for (let i = centerIndex + 1; i < sequence.length; i++) {
    rightCum.push(rightCum[rightCum.length - 1] + Math.max(4, diffs[i]));
  }
  const rightTotal = rightCum[rightCum.length - 1] || 1;
  const arcPositions = [];
  for (let i = 0; i < centerIndex; i++) arcPositions.push(Number((-leftCum[i] / leftTotal).toFixed(4)));
  arcPositions.push(0);
  for (let i = 1; i < rightCum.length; i++) arcPositions.push(Number((rightCum[i] / rightTotal).toFixed(4)));

  console.log('arcPositions:', JSON.stringify(arcPositions));

  fs.writeFileSync(
    path.join(horizDir, 'manifest.json'),
    JSON.stringify(
      {
        count: sequence.length,
        centerIndex,
        pattern: 'h_XX.webp',
        arcPositions,
        note: '15-frame symmetric, full-hair, true 3D head-rotation horizontal strip with arc-length map.'
      },
      null,
      2
    )
  );
  console.log('Done! Built', sequence.length, 'crisp horizontal WebP frames (center =', centerIndex, ')');
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
