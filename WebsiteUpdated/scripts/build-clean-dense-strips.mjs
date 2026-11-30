/**
 * Clean 51-frame Horizontal & Vertical Gaze Strip Builder
 *
 * - Uses 11 razor-sharp torso-locked horizontal keyposes + 10 matched vertical keyposes
 * - Clean white-background flood-fill + 2-pass color-unmixing de-fringe (ZERO black keying!)
 * - 28-pass premultiplied edge color bleeding into transparent areas before MCI
 * - Separate FFmpeg minterpolate (AOBMC bidir) on Edge-Bled RGB and Grayscale Alpha matte
 * - Arc-length uniform resampling to 26 unique frames per half (51 frames total, 0..50, centre=25)
 * - Stationary torso/hoodie lock on horizontal strip; locked exact endpoints on both strips
 * - Never touches the 143 circular frames (frames/frame_000..142.webp)
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';
import { spawnSync } from 'child_process';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gazeDir = path.join(root, 'public/assets/images/gaze');
const hOutDir = path.join(gazeDir, 'horizontal');
const vOutDir = path.join(gazeDir, 'vertical');

const artDir = process.argv[2];
const headHDir = process.argv[3];
const workRoot = process.argv[4];

if (!artDir || !headHDir || !workRoot) {
  console.error('Usage: node build-clean-dense-strips.mjs <artDir> <headHDir> <workRoot>');
  process.exit(1);
}

const SIZE = 500;
const HALF_STEPS = 25; // 0..25 and 25..50 => 51 frames total
const MIN_ISLAND_PX = 250;

function ensureDir(p) {
  fs.mkdirSync(p, { recursive: true });
}

async function loadRGBA(src) {
  const { data } = await sharp(src)
    .resize(SIZE, SIZE, { fit: 'cover', kernel: 'lanczos3' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });
  return Buffer.from(data);
}

/**
 * Clean white (#FFFFFF) studio background via border-seeded flood-fill,
 * upper-hair trapped gap removal (strictly above eyes), and 2-pass color-unmixing de-fringe.
 * Never keys dark/black pixels so hair shadows and pupils stay 100% solid.
 */
function matteWhiteBackground(data) {
  const n = SIZE * SIZE;
  const visited = new Uint8Array(n);
  const queue = new Int32Array(n);
  let qh = 0;
  let qt = 0;

  const isBgWhite = (i) => {
    const o = i * 4;
    const r = data[o], g = data[o + 1], b = data[o + 2];
    const mn = Math.min(r, g, b);
    const mx = Math.max(r, g, b);
    return mn >= 230 && (mx - mn) <= 22;
  };

  const push = (i) => {
    if (i < 0 || i >= n || visited[i] || !isBgWhite(i)) return;
    visited[i] = 1;
    queue[qt++] = i;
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
    const u = queue[qh++];
    const x = u % SIZE, y = (u / SIZE) | 0;
    if (x > 0) push(u - 1);
    if (x + 1 < SIZE) push(u + 1);
    if (y > 0) push(u - SIZE);
    if (y + 1 < SIZE) push(u + SIZE);
  }

  for (let i = 0; i < n; i++) {
    if (!visited[i]) continue;
    const o = i * 4;
    data[o] = data[o + 1] = data[o + 2] = data[o + 3] = 0;
  }

  // Clear tiny enclosed pure-white background gaps trapped strictly inside upper hair (y < 152)
  for (let y = 0; y < 152; y++) {
    for (let x = 0; x < SIZE; x++) {
      const i = y * SIZE + x;
      if (data[i * 4 + 3] === 0) continue;
      if (isBgWhite(i)) {
        const o = i * 4;
        data[o] = data[o + 1] = data[o + 2] = data[o + 3] = 0;
      }
    }
  }

  // 2-pass color-unmixing de-fringe for anti-aliased white border pixels
  for (let pass = 0; pass < 2; pass++) {
    const alphaSnap = new Uint8Array(n);
    for (let i = 0; i < n; i++) alphaSnap[i] = data[i * 4 + 3];

    for (let y = 1; y < SIZE - 1; y++) {
      for (let x = 1; x < SIZE - 1; x++) {
        const i = y * SIZE + x;
        if (alphaSnap[i] === 0) continue;

        let touchesClear = false;
        let fgR = 0, fgG = 0, fgB = 0, fgCnt = 0;
        for (let oy = -1; oy <= 1; oy++) {
          for (let ox = -1; ox <= 1; ox++) {
            if (ox === 0 && oy === 0) continue;
            const nb = (y + oy) * SIZE + (x + ox);
            if (alphaSnap[nb] === 0) {
              touchesClear = true;
            } else if (alphaSnap[nb] >= 240) {
              const no = nb * 4;
              const nMin = Math.min(data[no], data[no + 1], data[no + 2]);
              if (nMin < 205) {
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

        // Light neutral or pale-blue white-mixed silhouette pixel
        if (lum > 142 && sat < 48) {
          const estAlpha = Math.max(0, Math.min(1, (244 - lum) / 102));
          data[o + 3] = Math.round(data[o + 3] * estAlpha);
          if (fgCnt > 0 && data[o + 3] > 0) {
            data[o] = Math.round(fgR / fgCnt);
            data[o + 1] = Math.round(fgG / fgCnt);
            data[o + 2] = Math.round(fgB / fgCnt);
          } else if (data[o + 3] === 0) {
            data[o] = data[o + 1] = data[o + 2] = 0;
          }
        }
      }
    }
  }

  // Remove small detached islands
  const seen = new Uint8Array(n);
  for (let i = 0; i < n; i++) {
    if (seen[i] || data[i * 4 + 3] < 24) continue;
    let h = 0, t = 0;
    seen[i] = 1;
    queue[t++] = i;
    while (h < t) {
      const u = queue[h++];
      const x = u % SIZE, y = (u / SIZE) | 0;
      if (x > 0 && !seen[u - 1] && data[(u - 1) * 4 + 3] >= 24) { seen[u - 1] = 1; queue[t++] = u - 1; }
      if (x + 1 < SIZE && !seen[u + 1] && data[(u + 1) * 4 + 3] >= 24) { seen[u + 1] = 1; queue[t++] = u + 1; }
      if (y > 0 && !seen[u - SIZE] && data[(u - SIZE) * 4 + 3] >= 24) { seen[u - SIZE] = 1; queue[t++] = u - SIZE; }
      if (y + 1 < SIZE && !seen[u + SIZE] && data[(u + SIZE) * 4 + 3] >= 24) { seen[u + SIZE] = 1; queue[t++] = u + SIZE; }
    }
    if (t < MIN_ISLAND_PX) {
      for (let k = 0; k < t; k++) {
        const o = queue[k] * 4;
        data[o] = data[o + 1] = data[o + 2] = data[o + 3] = 0;
      }
    }
  }
}

/** Find best integer (dx, dy) aligning lower torso (y=360..465) of `src` onto `ref`. */
function findTorsoShift(src, ref) {
  let bestDx = 0, bestDy = 0, bestErr = Infinity;
  for (let dy = -12; dy <= 12; dy++) {
    for (let dx = -12; dx <= 12; dx++) {
      let err = 0, cnt = 0;
      for (let y = 360; y < 465; y += 3) {
        const sy = y - dy;
        if (sy < 0 || sy >= SIZE) continue;
        for (let x = 125; x < 375; x += 3) {
          const sx = x - dx;
          if (sx < 0 || sx >= SIZE) continue;
          const si = (sy * SIZE + sx) * 4;
          const ri = (y * SIZE + x) * 4;
          err += Math.abs(src[si] - ref[ri]) +
                 Math.abs(src[si + 1] - ref[ri + 1]) +
                 Math.abs(src[si + 2] - ref[ri + 2]) +
                 Math.abs(src[si + 3] - ref[ri + 3]) * 1.5;
          cnt++;
        }
      }
      const avg = err / Math.max(1, cnt);
      if (avg < bestErr) {
        bestErr = avg;
        bestDx = dx;
        bestDy = dy;
      }
    }
  }
  return { dx: bestDx, dy: bestDy, err: bestErr };
}

function shiftRGBA(src, dx, dy) {
  if (dx === 0 && dy === 0) return Buffer.from(src);
  const out = Buffer.alloc(SIZE * SIZE * 4);
  for (let y = 0; y < SIZE; y++) {
    const sy = y - dy;
    if (sy < 0 || sy >= SIZE) continue;
    for (let x = 0; x < SIZE; x++) {
      const sx = x - dx;
      if (sx < 0 || sx >= SIZE) continue;
      const si = (sy * SIZE + sx) * 4;
      const di = (y * SIZE + x) * 4;
      out[di] = src[si];
      out[di + 1] = src[si + 1];
      out[di + 2] = src[si + 2];
      out[di + 3] = src[si + 3];
    }
  }
  return out;
}

/**
 * Clean bottom crop edge cleanly so all vertical keyposes share the exact smooth bottom waist contour.
 */
function alignBottomMask(data, refBottom) {
  for (let y = 458; y < SIZE; y++) {
    for (let x = 0; x < SIZE; x++) {
      const i = (y * SIZE + x) * 4;
      const ra = refBottom[i + 3];
      if (ra < data[i + 3]) {
        data[i + 3] = ra;
        if (ra === 0) data[i] = data[i + 1] = data[i + 2] = 0;
      }
    }
  }
}

/**
 * Premultiplied edge color bleeding: dilate foreground RGB 28px outward into transparent
 * pixels so FFmpeg motion compensation NEVER blends with black or white background.
 */
function edgeBleedRGB(rgba, passes = 28) {
  const n = SIZE * SIZE;
  const rgb = Buffer.alloc(n * 3);
  const mask = new Uint8Array(n);
  for (let i = 0; i < n; i++) {
    if (rgba[i * 4 + 3] >= 180) {
      rgb[i * 3] = rgba[i * 4];
      rgb[i * 3 + 1] = rgba[i * 4 + 1];
      rgb[i * 3 + 2] = rgba[i * 4 + 2];
      mask[i] = 1;
    }
  }
  const nextRgb = Buffer.from(rgb);
  const nextMask = Uint8Array.from(mask);
  for (let p = 0; p < passes; p++) {
    for (let y = 0; y < SIZE; y++) {
      for (let x = 0; x < SIZE; x++) {
        const i = y * SIZE + x;
        if (mask[i]) continue;
        let r = 0, g = 0, b = 0, cnt = 0;
        for (let oy = -1; oy <= 1; oy++) {
          const ny = y + oy;
          if (ny < 0 || ny >= SIZE) continue;
          for (let ox = -1; ox <= 1; ox++) {
            const nx = x + ox;
            if (nx < 0 || nx >= SIZE) continue;
            const ni = ny * SIZE + nx;
            if (mask[ni]) {
              r += rgb[ni * 3];
              g += rgb[ni * 3 + 1];
              b += rgb[ni * 3 + 2];
              cnt++;
            }
          }
        }
        if (cnt > 0) {
          nextRgb[i * 3] = Math.round(r / cnt);
          nextRgb[i * 3 + 1] = Math.round(g / cnt);
          nextRgb[i * 3 + 2] = Math.round(b / cnt);
          nextMask[i] = 1;
        }
      }
    }
    rgb.set(nextRgb);
    mask.set(nextMask);
  }
  for (let i = 0; i < n; i++) {
    if (!mask[i]) {
      rgb[i * 3] = 72;
      rgb[i * 3 + 1] = 72;
      rgb[i * 3 + 2] = 72;
    }
  }
  return rgb;
}

function frameVisualDiff(a, b) {
  let sum = 0;
  let cnt = 0;
  // Measure difference mainly on head+neck region (y=25..345, x=90..410) for smooth perceptual speed
  for (let y = 25; y < 345; y += 2) {
    for (let x = 90; x < 410; x += 2) {
      const i = (y * SIZE + x) * 4;
      const aa = a[i + 3] / 255;
      const ba = b[i + 3] / 255;
      sum += Math.abs(a[i] * aa - b[i] * ba) +
             Math.abs(a[i + 1] * aa - b[i + 1] * ba) +
             Math.abs(a[i + 2] * aa - b[i + 2] * ba) +
             Math.abs(a[i + 3] - b[i + 3]) * 0.5;
      cnt++;
    }
  }
  return sum / Math.max(1, cnt);
}

/**
 * Lock stationary royal-blue hoodie/torso (below y=330, feathered over y=320..330)
 * for horizontal strip frames so sleeves & backpack straps never shimmer.
 */
function lockHorizontalTorso(frame, centreRef) {
  for (let y = 320; y < SIZE; y++) {
    const w = y >= 332 ? 1.0 : (y - 320) / 12;
    const inv = 1 - w;
    for (let x = 0; x < SIZE; x++) {
      const i = (y * SIZE + x) * 4;
      // Preserve chin/neck area near center top of collar (y < 340, x in 205..295)
      if (y < 342 && x > 200 && x < 300) continue;
      if (w >= 1.0) {
        frame[i] = centreRef[i];
        frame[i + 1] = centreRef[i + 1];
        frame[i + 2] = centreRef[i + 2];
        frame[i + 3] = centreRef[i + 3];
      } else {
        frame[i] = Math.round(frame[i] * inv + centreRef[i] * w);
        frame[i + 1] = Math.round(frame[i + 1] * inv + centreRef[i + 1] * w);
        frame[i + 2] = Math.round(frame[i + 2] * inv + centreRef[i + 2] * w);
        frame[i + 3] = Math.round(frame[i + 3] * inv + centreRef[i + 3] * w);
      }
    }
  }
}

/**
 * Expand a sequence of `K` RGBA keyposes into `targetCount` (e.g. 26) strictly unique,
 * arc-length-uniform RGBA frames using Edge-Bled RGB + Separate Alpha FFmpeg MCI.
 */
async function interpolateHalf(keyposes, targetCount, segWorkDir, fpsPerInterval = 14) {
  fs.rmSync(segWorkDir, { recursive: true, force: true });
  const rgbIn = path.join(segWorkDir, 'rgb_in');
  const alphaIn = path.join(segWorkDir, 'alpha_in');
  const rgbOut = path.join(segWorkDir, 'rgb_out');
  const alphaOut = path.join(segWorkDir, 'alpha_out');
  ensureDir(rgbIn);
  ensureDir(alphaIn);
  ensureDir(rgbOut);
  ensureDir(alphaOut);

  const K = keyposes.length;
  // Append 1 trailing copy of the last keypose so ffmpeg minterpolate flushes the last interval fully
  const padded = [...keyposes, keyposes[K - 1]];

  for (let i = 0; i < padded.length; i++) {
    const bled = edgeBleedRGB(padded[i], 28);
    await sharp(bled, { raw: { width: SIZE, height: SIZE, channels: 3 } })
      .png()
      .toFile(path.join(rgbIn, `k_${String(i).padStart(2, '0')}.png`));

    const alphaRgb = Buffer.alloc(SIZE * SIZE * 3);
    for (let p = 0; p < SIZE * SIZE; p++) {
      const a = padded[i][p * 4 + 3];
      alphaRgb[p * 3] = alphaRgb[p * 3 + 1] = alphaRgb[p * 3 + 2] = a;
    }
    await sharp(alphaRgb, { raw: { width: SIZE, height: SIZE, channels: 3 } })
      .png()
      .toFile(path.join(alphaIn, `k_${String(i).padStart(2, '0')}.png`));
  }

  for (const kind of ['rgb', 'alpha']) {
    const res = spawnSync(
      'ffmpeg',
      [
        '-y',
        '-hide_banner',
        '-loglevel',
        'error',
        '-framerate',
        '1',
        '-i',
        path.join(segWorkDir, `${kind}_in`, 'k_%02d.png'),
        '-vf',
        `minterpolate=fps=${fpsPerInterval}:mi_mode=mci:mc_mode=aobmc:me_mode=bidir:me=epzs:mb_size=8:search_param=64:vsbmc=1:scd=none`,
        '-start_number',
        '0',
        path.join(segWorkDir, `${kind}_out`, 'f_%04d.png')
      ],
      { encoding: 'utf8', maxBuffer: 20 * 1024 * 1024 }
    );
    if (res.status !== 0) {
      throw new Error(`ffmpeg ${kind} failed: ${res.stderr || res.stdout}`);
    }
  }

  const rgbFiles = fs.readdirSync(rgbOut).sort();
  const alphaFiles = fs.readdirSync(alphaOut).sort();
  const expectedLastIdx = (K - 1) * fpsPerInterval;
  const usableCount = Math.min(expectedLastIdx + 1, rgbFiles.length, alphaFiles.length);

  // Load dense candidate sequence (0 .. usableCount-1)
  const dense = [];
  for (let i = 0; i < usableCount; i++) {
    // Exact keypose on integer intervals (i % fpsPerInterval === 0)
    if (i % fpsPerInterval === 0 && i / fpsPerInterval < K) {
      dense.push(Buffer.from(keyposes[i / fpsPerInterval]));
      continue;
    }
    const rBuf = await sharp(path.join(rgbOut, rgbFiles[i])).removeAlpha().raw().toBuffer();
    const aBuf = await sharp(path.join(alphaOut, alphaFiles[i])).removeAlpha().raw().toBuffer();
    const rgba = Buffer.alloc(SIZE * SIZE * 4);
    for (let p = 0; p < SIZE * SIZE; p++) {
      let a = aBuf[p * 3];
      // Crisp anti-aliased smoothstep removes faint semi-transparent hair-tip wisps
      if (a <= 55) {
        a = 0;
      } else if (a >= 200) {
        a = 255;
      } else {
        const u = (a - 55) / (200 - 55);
        a = Math.round((u * u * (3 - 2 * u)) * 255);
      }
      rgba[p * 4] = a === 0 ? 0 : rBuf[p * 3];
      rgba[p * 4 + 1] = a === 0 ? 0 : rBuf[p * 3 + 1];
      rgba[p * 4 + 2] = a === 0 ? 0 : rBuf[p * 3 + 2];
      rgba[p * 4 + 3] = a;
    }
    dense.push(rgba);
  }
  // Force final dense frame to exact last keypose
  dense[dense.length - 1] = Buffer.from(keyposes[K - 1]);

  // Compute cumulative perceptual arc-length across dense sequence for uniform angular velocity
  const cum = [0];
  for (let i = 1; i < dense.length; i++) {
    const d = frameVisualDiff(dense[i - 1], dense[i]);
    cum.push(cum[i - 1] + Math.max(0.05, d));
  }
  const totalArc = cum[cum.length - 1] || 1;

  // Pick strictly increasing indices matching evenly-spaced arc-length targets
  const pickedIdx = [0];
  for (let k = 1; k < targetCount - 1; k++) {
    const targetArc = (k / (targetCount - 1)) * totalArc;
    let best = pickedIdx[k - 1] + 1;
    let bestDist = Infinity;
    const maxAllowed = dense.length - (targetCount - k);
    for (let j = pickedIdx[k - 1] + 1; j <= maxAllowed; j++) {
      const dist = Math.abs(cum[j] - targetArc);
      if (dist < bestDist) {
        bestDist = dist;
        best = j;
      }
    }
    pickedIdx.push(best);
  }
  pickedIdx.push(dense.length - 1);

  return pickedIdx.map((idx) => dense[idx]);
}

async function writeWebpSafe(rgba, dest) {
  const buf = await sharp(rgba, { raw: { width: SIZE, height: SIZE, channels: 4 } })
    .webp({ quality: 95, alphaQuality: 100, effort: 4 })
    .toBuffer();
  const tmp = dest + '.tmp.webp';
  fs.writeFileSync(tmp, buf);
  for (let attempt = 0; attempt < 10; attempt++) {
    try {
      if (fs.existsSync(dest)) fs.unlinkSync(dest);
      fs.copyFileSync(tmp, dest);
      fs.unlinkSync(tmp);
      return;
    } catch {
      await new Promise((r) => setTimeout(r, 80 * (attempt + 1)));
    }
  }
  throw new Error(`Could not write ${dest}`);
}

async function renderContactSheet(frames, bg, destPath) {
  const cell = 160;
  const cols = 9;
  const rows = Math.ceil(frames.length / cols);
  const composites = [];
  for (let i = 0; i < frames.length; i++) {
    const png = await sharp(frames[i], { raw: { width: SIZE, height: SIZE, channels: 4 } })
      .resize(cell, cell)
      .png()
      .toBuffer();
    composites.push({ input: png, left: (i % cols) * cell, top: Math.floor(i / cols) * cell });
  }
  await sharp({
    create: { width: cols * cell, height: rows * cell, channels: 4, background: bg }
  })
    .composite(composites)
    .png()
    .toFile(destPath);
}

async function main() {
  ensureDir(workRoot);
  ensureDir(hOutDir);
  ensureDir(vOutDir);

  // =========================================================================
  // 1. HORIZONTAL STRIP (51 frames: h_00 .. h_50, centre = h_25)
  // =========================================================================
  console.log('=== Loading 11 clean horizontal keyposes ===');
  const hKeys = [];
  for (let i = 0; i <= 10; i++) {
    hKeys.push(await loadRGBA(path.join(headHDir, `h_${String(i).padStart(2, '0')}.webp`)));
  }
  const exactLeft = await loadRGBA(path.join(gazeDir, 'left.webp'));
  const exactCentre = await loadRGBA(path.join(gazeDir, 'centre.webp'));
  const exactRight = await loadRGBA(path.join(gazeDir, 'right.webp'));
  hKeys[0] = exactLeft;
  hKeys[5] = exactCentre;
  hKeys[10] = exactRight;

  console.log('=== Interpolating horizontal left half (0..25) ===');
  const hLeft = await interpolateHalf(hKeys.slice(0, 6), HALF_STEPS + 1, path.join(workRoot, 'h_left'), 14);
  console.log('=== Interpolating horizontal right half (25..50) ===');
  const hRight = await interpolateHalf(hKeys.slice(5, 11), HALF_STEPS + 1, path.join(workRoot, 'h_right'), 14);

  const hAll = [...hLeft, ...hRight.slice(1)]; // 51 frames
  for (let i = 1; i < hAll.length - 1; i++) {
    if (i === HALF_STEPS) continue;
    lockHorizontalTorso(hAll[i], exactCentre);
  }
  hAll[0] = exactLeft;
  hAll[HALF_STEPS] = exactCentre;
  hAll[50] = exactRight;

  for (let i = 0; i < hAll.length; i++) {
    await writeWebpSafe(hAll[i], path.join(hOutDir, `h_${String(i).padStart(2, '0')}.webp`));
  }
  fs.writeFileSync(
    path.join(hOutDir, 'manifest.json'),
    JSON.stringify(
      {
        count: 51,
        centerIndex: 25,
        pattern: 'h_XX.webp',
        method: '11-keypose edge-bled RGB + separate alpha MCI + locked torso',
        anchors: ['left.webp', 'centre.webp', 'right.webp']
      },
      null,
      2
    )
  );
  console.log('Wrote 51 clean horizontal frames!');

  // =========================================================================
  // 2. VERTICAL STRIP (51 frames: v_00 .. v_50, centre = v_25)
  // =========================================================================
  console.log('=== Loading & matting 10 vertical keyposes ===');
  const upClean = await loadRGBA(path.join(artDir, 'scratch/v_refs/up_clean.webp'));
  const downRef = await loadRGBA(path.join(gazeDir, 'down.webp'));

  // Also update up.webp so the trapped teal hair patch is permanently gone
  await writeWebpSafe(upClean, path.join(gazeDir, 'up.webp'));

  const vGenSpecs = [
    { name: 'v_up_82', file: 'v_up_82_1796034202088.jpg', alignRef: upClean, bottomRef: upClean },
    { name: 'v_up_75', file: 'v_up_75_1796034048728.jpg', alignRef: upClean, bottomRef: exactCentre },
    { name: 'v_up_50', file: 'v_up_50_1796034021306.jpg', alignRef: exactCentre, bottomRef: exactCentre },
    { name: 'v_up_25', file: 'v_up_25_1796034018502.jpg', alignRef: exactCentre, bottomRef: exactCentre },
    { name: 'v_down_25', file: 'v_down_50_1796034024846.jpg', alignRef: exactCentre, bottomRef: exactCentre },
    { name: 'v_down_50', file: 'v_down_75_v2_1796034043926.jpg', alignRef: exactCentre, bottomRef: downRef },
    { name: 'v_down_75', file: 'v_down_75_v3_1796034066425.jpg', alignRef: downRef, bottomRef: downRef }
  ];

  const vClean = {};
  for (const spec of vGenSpecs) {
    const raw = await loadRGBA(path.join(artDir, spec.file));
    matteWhiteBackground(raw);
    const shift = findTorsoShift(raw, spec.alignRef);
    const aligned = shiftRGBA(raw, shift.dx, shift.dy);
    alignBottomMask(aligned, spec.bottomRef);
    vClean[spec.name] = aligned;
    console.log(`  matted ${spec.name}: shift=(${shift.dx},${shift.dy}) err=${shift.err.toFixed(1)}`);
  }

  const vUpKeys = [upClean, vClean.v_up_82, vClean.v_up_75, vClean.v_up_50, vClean.v_up_25, exactCentre];
  const vDownKeys = [exactCentre, vClean.v_down_25, vClean.v_down_50, vClean.v_down_75, downRef];

  // Save matted vertical keyposes contact sheet on dark blue to inspect matting quality!
  await renderContactSheet(
    [...vUpKeys, ...vDownKeys.slice(1)],
    { r: 24, g: 48, b: 96, alpha: 1 },
    path.join(workRoot, 'v_keyposes_matted_dark.png')
  );

  console.log('=== Interpolating vertical up half (0..25) ===');
  const vUp = await interpolateHalf(vUpKeys, HALF_STEPS + 1, path.join(workRoot, 'v_up'), 14);
  console.log('=== Interpolating vertical down half (25..50) ===');
  const vDown = await interpolateHalf(vDownKeys, HALF_STEPS + 1, path.join(workRoot, 'v_down'), 16);

  const vAll = [...vUp, ...vDown.slice(1)]; // 51 frames
  vAll[0] = upClean;
  vAll[HALF_STEPS] = exactCentre;
  vAll[50] = downRef;

  for (let i = 0; i < vAll.length; i++) {
    await writeWebpSafe(vAll[i], path.join(vOutDir, `v_${String(i).padStart(2, '0')}.webp`));
  }
  fs.writeFileSync(
    path.join(vOutDir, 'manifest.json'),
    JSON.stringify(
      {
        count: 51,
        centerIndex: 25,
        pattern: 'v_XX.webp',
        method: '10-keypose edge-bled RGB + separate alpha MCI (white-bg unmixed matte)',
        anchors: ['up.webp', 'centre.webp', 'down.webp']
      },
      null,
      2
    )
  );
  console.log('Wrote 51 clean vertical frames!');

  // =========================================================================
  // 3. QA CONTACT SHEETS & METRICS
  // =========================================================================
  await renderContactSheet(hAll, { r: 24, g: 48, b: 96, alpha: 1 }, path.join(workRoot, 'h_all51_dark.png'));
  await renderContactSheet(vAll, { r: 24, g: 48, b: 96, alpha: 1 }, path.join(workRoot, 'v_all51_dark.png'));

  for (const [label, arr] of [
    ['H', hAll],
    ['V', vAll]
  ]) {
    let minDiff = Infinity, maxDiff = 0, zeroDupes = 0;
    for (let i = 1; i < arr.length; i++) {
      const d = frameVisualDiff(arr[i - 1], arr[i]);
      if (d < 0.25) zeroDupes++;
      if (d < minDiff) minDiff = d;
      if (d > maxDiff) maxDiff = d;
    }
    console.log(`[QA ${label}] 51 frames | minStepDiff=${minDiff.toFixed(2)} maxStepDiff=${maxDiff.toFixed(2)} dupes=${zeroDupes}`);
  }
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
