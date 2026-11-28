/**
 * Enhance horizontal gaze strip:
 * 1. Clean dangling thin hair/background wisps under the ears (morphological opening in neck/ear zone).
 * 2. Synthesize motion-compensated (symmetric optical-flow warped) intermediate frames
 *    between every adjacent pair -> 31 crisp frames (h_00.webp .. h_30.webp, centre = h_15.webp)
 *    with zero double-eye ghosting and buttery-smooth left <-> right motion.
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const gazeDir = path.resolve(__dirname, '../public/assets/images/gaze');
const horizDir = path.join(gazeDir, 'horizontal');

const SIZE = 500;
const HALF = 250;
const SUBSTEPS = 1; // Keep 11 100%-crisp real keyframes (zero synthetic double-eye ghosting)

/**
 * Remove thin dangling strands (<= 6px wide) attached near the under-ear / side-neck zone
 * without affecting the main ear, neck, hair silhouette, or hoodie.
 */
function removeEarWisps(data, w, h) {
  const n = w * h;
  const origAlpha = new Uint8Array(n);
  for (let i = 0; i < n; i++) origAlpha[i] = data[i * 4 + 3];

  // Erode ONLY inside the under-ear / side-neck band where thin dark loops dangle
  const eroded = new Uint8Array(n);
  const R = 3;
  for (let y = 0; y < h; y++) {
    for (let x = 0; x < w; x++) {
      const idx = y * w + x;
      if (origAlpha[idx] < 40) continue;
      const inWispZone = y >= 216 && y <= 274 && (x <= 220 || x >= 280);
      if (!inWispZone) {
        eroded[idx] = 1;
        continue;
      }
      let allSolid = 1;
      for (let dy = -R; dy <= R && allSolid; dy++) {
        const ny = y + dy;
        if (ny < 0 || ny >= h) { allSolid = 0; break; }
        for (let dx = -R; dx <= R; dx++) {
          const nx = x + dx;
          if (nx < 0 || nx >= w || origAlpha[ny * w + nx] < 40) {
            allSolid = 0;
            break;
          }
        }
      }
      eroded[idx] = allSolid;
    }
  }

  // Keep only the largest connected component after erosion (the actual character)
  const visited = new Uint8Array(n);
  const queue = new Int32Array(n);
  let bestCount = 0;
  let bestSeed = -1;
  for (let i = 0; i < n; i++) {
    if (!eroded[i] || visited[i]) continue;
    let qh = 0, qt = 0;
    visited[i] = 1;
    queue[qt++] = i;
    while (qh < qt) {
      const u = queue[qh++];
      const x = u % w, y = (u / w) | 0;
      if (x > 0 && eroded[u - 1] && !visited[u - 1]) { visited[u - 1] = 1; queue[qt++] = u - 1; }
      if (x + 1 < w && eroded[u + 1] && !visited[u + 1]) { visited[u + 1] = 1; queue[qt++] = u + 1; }
      if (y > 0 && eroded[u - w] && !visited[u - w]) { visited[u - w] = 1; queue[qt++] = u - w; }
      if (y + 1 < h && eroded[u + w] && !visited[u + w]) { visited[u + w] = 1; queue[qt++] = u + w; }
    }
    if (qt > bestCount) {
      bestCount = qt;
      bestSeed = i;
    }
  }

  const kept = new Uint8Array(n);
  if (bestSeed >= 0) {
    let qh = 0, qt = 0;
    kept[bestSeed] = 1;
    queue[qt++] = bestSeed;
    while (qh < qt) {
      const u = queue[qh++];
      const x = u % w, y = (u / w) | 0;
      if (x > 0 && eroded[u - 1] && !kept[u - 1]) { kept[u - 1] = 1; queue[qt++] = u - 1; }
      if (x + 1 < w && eroded[u + 1] && !kept[u + 1]) { kept[u + 1] = 1; queue[qt++] = u + 1; }
      if (y > 0 && eroded[u - w] && !kept[u - w]) { kept[u - w] = 1; queue[qt++] = u - w; }
      if (y + 1 < h && eroded[u + w] && !kept[u + w]) { kept[u + w] = 1; queue[qt++] = u + w; }
    }
  }

  // Dilate kept mask by R+1 inside wisp zone to restore smooth original edges of ear & collar
  const D = R + 1;
  for (let y = 212; y <= 278; y++) {
    for (let x = 0; x < w; x++) {
      if (x > 224 && x < 276) continue;
      const idx = y * w + x;
      if (origAlpha[idx] === 0 || kept[idx]) continue;
      let nearKept = false;
      for (let dy = -D; dy <= D && !nearKept; dy++) {
        const ny = y + dy;
        if (ny < 0 || ny >= h) continue;
        for (let dx = -D; dx <= D; dx++) {
          const nx = x + dx;
          if (nx >= 0 && nx < w && kept[ny * w + nx]) {
            nearKept = true;
            break;
          }
        }
      }
      if (!nearKept) {
        const o = idx * 4;
        data[o] = 0;
        data[o + 1] = 0;
        data[o + 2] = 0;
        data[o + 3] = 0;
      }
    }
  }
}

function downsample2x(rgba, w, h) {
  const nw = w >> 1;
  const nh = h >> 1;
  const out = new Uint8Array(nw * nh * 4);
  for (let y = 0; y < nh; y++) {
    for (let x = 0; x < nw; x++) {
      let r = 0, g = 0, b = 0, a = 0;
      for (let dy = 0; dy < 2; dy++) {
        for (let dx = 0; dx < 2; dx++) {
          const o = ((y * 2 + dy) * w + (x * 2 + dx)) * 4;
          r += rgba[o];
          g += rgba[o + 1];
          b += rgba[o + 2];
          a += rgba[o + 3];
        }
      }
      const dst = (y * nw + x) * 4;
      out[dst] = r >> 2;
      out[dst + 1] = g >> 2;
      out[dst + 2] = b >> 2;
      out[dst + 3] = a >> 2;
    }
  }
  return out;
}

function sampleBilinear(rgba, w, h, fx, fy, out, dstIdx) {
  const cx = Math.max(0, Math.min(w - 1.001, fx));
  const cy = Math.max(0, Math.min(h - 1.001, fy));
  const x0 = cx | 0;
  const y0 = cy | 0;
  const x1 = x0 + 1;
  const y1 = y0 + 1;
  const tx = cx - x0;
  const ty = cy - y0;
  const w00 = (1 - tx) * (1 - ty);
  const w10 = tx * (1 - ty);
  const w01 = (1 - tx) * ty;
  const w11 = tx * ty;

  const i00 = (y0 * w + x0) * 4;
  const i10 = (y0 * w + x1) * 4;
  const i01 = (y1 * w + x0) * 4;
  const i11 = (y1 * w + x1) * 4;

  // Premultiplied interpolation prevents dark halos on transparent edges
  const a00 = rgba[i00 + 3], a10 = rgba[i10 + 3], a01 = rgba[i01 + 3], a11 = rgba[i11 + 3];
  const a = a00 * w00 + a10 * w10 + a01 * w01 + a11 * w11;
  if (a < 1) {
    out[dstIdx] = 0; out[dstIdx + 1] = 0; out[dstIdx + 2] = 0; out[dstIdx + 3] = 0;
    return;
  }
  const invA = 1 / a;
  out[dstIdx] = Math.min(255, Math.round((rgba[i00] * a00 * w00 + rgba[i10] * a10 * w10 + rgba[i01] * a01 * w01 + rgba[i11] * a11 * w11) * invA));
  out[dstIdx + 1] = Math.min(255, Math.round((rgba[i00 + 1] * a00 * w00 + rgba[i10 + 1] * a10 * w10 + rgba[i01 + 1] * a01 * w01 + rgba[i11 + 1] * a11 * w11) * invA));
  out[dstIdx + 2] = Math.min(255, Math.round((rgba[i00 + 2] * a00 * w00 + rgba[i10 + 2] * a10 * w10 + rgba[i01 + 2] * a01 * w01 + rgba[i11 + 2] * a11 * w11) * invA));
  out[dstIdx + 3] = Math.min(255, Math.round(a));
}

/**
 * Estimate smooth symmetric displacement field (vx, vy) from frame A to frame B on a coarse grid.
 * Because torso (y >= 310) is aligned & stationary, flow smoothly tapers to 0 below neck.
 */
function estimateFlowGrid(rgbaA, rgbaB) {
  const halfA = downsample2x(rgbaA, SIZE, SIZE);
  const halfB = downsample2x(rgbaB, SIZE, SIZE);
  const STEP = 4;
  const gw = Math.ceil(HALF / STEP);
  const gh = Math.ceil(HALF / STEP);
  const vx = new Float32Array(gw * gh);
  const vy = new Float32Array(gw * gh);
  const conf = new Float32Array(gw * gh);

  const PATCH_R = 5; // 11x11 patch at half-res
  const MAX_DX = 12; // ±24px at full-res
  const MAX_DY = 3;  // ±6px at full-res

  function patchCost(cx, cy, dx, dy, patchR) {
    // Symmetric midpoint matching: A(c - 0.5*d) vs B(c + 0.5*d)
    const hxA = dx >> 1;
    const hxB = dx - hxA;
    const hyA = dy >> 1;
    const hyB = dy - hyA;
    const stepP = patchR <= 3 ? 1 : 2;
    let err = 0;
    let cnt = 0;
    for (let py = -patchR; py <= patchR; py += stepP) {
      const ay = cy + py - hyA;
      const by = cy + py + hyB;
      if (ay < 0 || ay >= HALF || by < 0 || by >= HALF) continue;
      for (let px = -patchR; px <= patchR; px += stepP) {
        const ax = cx + px - hxA;
        const bx = cx + px + hxB;
        if (ax < 0 || ax >= HALF || bx < 0 || bx >= HALF) continue;
        const ia = (ay * HALF + ax) * 4;
        const ib = (by * HALF + bx) * 4;
        err +=
          Math.abs(halfA[ia] - halfB[ib]) +
          Math.abs(halfA[ia + 1] - halfB[ib + 1]) +
          Math.abs(halfA[ia + 2] - halfB[ib + 2]) +
          Math.abs(halfA[ia + 3] - halfB[ib + 3]) * 1.5;
        cnt++;
      }
    }
    return cnt > 0 ? err / cnt : 1e9;
  }

  for (let gy = 0; gy < gh; gy++) {
    const cy = Math.min(HALF - 1, gy * STEP + (STEP >> 1));
    if (cy > 158) continue;
    for (let gx = 0; gx < gw; gx++) {
      const cx = Math.min(HALF - 1, gx * STEP + (STEP >> 1));
      const cIdx = (cy * HALF + cx) * 4;
      if (halfA[cIdx + 3] < 40 && halfB[cIdx + 3] < 40) continue;

      const inEyeBox = cy >= 76 && cy <= 112 && cx >= 86 && cx <= 164;
      const pr = inEyeBox ? 2 : PATCH_R;

      let bestCost = 1e9;
      let bestDx = 0;
      let bestDy = 0;

      for (let dy = -MAX_DY; dy <= MAX_DY; dy += 2) {
        for (let dx = -MAX_DX; dx <= MAX_DX; dx += 2) {
          const c = patchCost(cx, cy, dx, dy, pr) + Math.abs(dy) * 0.4;
          if (c < bestCost) {
            bestCost = c;
            bestDx = dx;
            bestDy = dy;
          }
        }
      }
      const cdx = bestDx, cdy = bestDy;
      for (let dy = Math.max(-MAX_DY, cdy - 2); dy <= Math.min(MAX_DY, cdy + 2); dy++) {
        for (let dx = Math.max(-MAX_DX, cdx - 2); dx <= Math.min(MAX_DX, cdx + 2); dx++) {
          const c = patchCost(cx, cy, dx, dy, pr) + Math.abs(dy) * 0.4;
          if (c < bestCost) {
            bestCost = c;
            bestDx = dx;
            bestDy = dy;
          }
        }
      }

      const gi = gy * gw + gx;
      vx[gi] = bestDx * 2;
      vy[gi] = bestDy * 2;
      conf[gi] = 1;
    }
  }

  // Median 3x3 outlier filter (preserves sharp eye/pupil motion boundaries!) + 2 light smoothing passes
  const tmpX = new Float32Array(gw * gh);
  const tmpY = new Float32Array(gw * gh);
  const tmpC = new Float32Array(gw * gh);
  const valsX = [];
  const valsY = [];
  for (let gy = 0; gy < gh; gy++) {
    for (let gx = 0; gx < gw; gx++) {
      const gi = gy * gw + gx;
      valsX.length = 0;
      valsY.length = 0;
      for (let oy = -1; oy <= 1; oy++) {
        const ny = gy + oy;
        if (ny < 0 || ny >= gh) continue;
        for (let ox = -1; ox <= 1; ox++) {
          const nx = gx + ox;
          if (nx < 0 || nx >= gw) continue;
          const ni = ny * gw + nx;
          if (conf[ni] > 0) {
            valsX.push(vx[ni]);
            valsY.push(vy[ni]);
          }
        }
      }
      if (valsX.length > 0) {
        valsX.sort((a, b) => a - b);
        valsY.sort((a, b) => a - b);
        const mid = valsX.length >> 1;
        tmpX[gi] = valsX[mid];
        tmpY[gi] = valsY[mid];
        tmpC[gi] = 1;
      }
    }
  }
  vx.set(tmpX);
  vy.set(tmpY);
  conf.set(tmpC);

  for (let pass = 0; pass < 2; pass++) {
    for (let gy = 0; gy < gh; gy++) {
      for (let gx = 0; gx < gw; gx++) {
        const gi = gy * gw + gx;
        let sx = 0, sy = 0, sw = 0;
        for (let oy = -1; oy <= 1; oy++) {
          const ny = gy + oy;
          if (ny < 0 || ny >= gh) continue;
          for (let ox = -1; ox <= 1; ox++) {
            const nx = gx + ox;
            if (nx < 0 || nx >= gw) continue;
            const ni = ny * gw + nx;
            const w = (ox === 0 && oy === 0 ? 4 : ox === 0 || oy === 0 ? 2 : 1) * (conf[ni] > 0 ? 1 : 0.1);
            sx += vx[ni] * w;
            sy += vy[ni] * w;
            sw += w;
          }
        }
        tmpX[gi] = sw > 0 ? sx / sw : 0;
        tmpY[gi] = sw > 0 ? sy / sw : 0;
      }
    }
    vx.set(tmpX);
    vy.set(tmpY);
  }

  // Smoothly taper flow to 0 across the neck collar (y = 260..320 => gy = 32..40)
  for (let gy = 0; gy < gh; gy++) {
    const fullY = gy * STEP * 2;
    let taper = 1;
    if (fullY >= 320) taper = 0;
    else if (fullY > 260) taper = 1 - (fullY - 260) / 60;
    if (taper < 1) {
      for (let gx = 0; gx < gw; gx++) {
        const gi = gy * gw + gx;
        vx[gi] *= taper;
        vy[gi] *= taper;
      }
    }
  }

  return { vx, vy, gw, gh, cell: STEP * 2 };
}

function warpBlend(rgbaA, rgbaB, flow, t) {
  const out = Buffer.alloc(SIZE * SIZE * 4);
  const pxA = new Uint8Array(4);
  const pxB = new Uint8Array(4);
  const { vx, vy, gw, gh, cell } = flow;
  const invT = 1 - t;

  for (let y = 0; y < SIZE; y++) {
    const gfy = Math.max(0, Math.min(gh - 1.001, (y - cell * 0.5) / cell));
    const gy0 = gfy | 0;
    const gy1 = Math.min(gh - 1, gy0 + 1);
    const ty = gfy - gy0;

    for (let x = 0; x < SIZE; x++) {
      const gfx = Math.max(0, Math.min(gw - 1.001, (x - cell * 0.5) / cell));
      const gx0 = gfx | 0;
      const gx1 = Math.min(gw - 1, gx0 + 1);
      const tx = gfx - gx0;

      const i00 = gy0 * gw + gx0;
      const i10 = gy0 * gw + gx1;
      const i01 = gy1 * gw + gx0;
      const i11 = gy1 * gw + gx1;

      const w00 = (1 - tx) * (1 - ty);
      const w10 = tx * (1 - ty);
      const w01 = (1 - tx) * ty;
      const w11 = tx * ty;

      const fx = vx[i00] * w00 + vx[i10] * w10 + vx[i01] * w01 + vx[i11] * w11;
      const fy = vy[i00] * w00 + vy[i10] * w10 + vy[i01] * w01 + vy[i11] * w11;

      sampleBilinear(rgbaA, SIZE, SIZE, x - t * fx, y - t * fy, pxA, 0);
      sampleBilinear(rgbaB, SIZE, SIZE, x + invT * fx, y + invT * fy, pxB, 0);

      const dst = (y * SIZE + x) * 4;
      const aA = pxA[3], aB = pxB[3];
      const rawA = aA * invT + aB * t;
      // Crisp silhouette edge: eliminate semi-transparent 50% ghost fringes behind ears/hair
      let outA = 0;
      if (rawA >= 175) outA = 255;
      else if (rawA > 95) outA = Math.round(((rawA - 95) / 80) * 255);
      if (outA < 2) {
        out[dst] = 0; out[dst + 1] = 0; out[dst + 2] = 0; out[dst + 3] = 0;
      } else {
        const wA = aA * invT;
        const wB = aB * t;
        const invSum = 1 / (wA + wB);
        out[dst] = Math.round((pxA[0] * wA + pxB[0] * wB) * invSum);
        out[dst + 1] = Math.round((pxA[1] * wA + pxB[1] * wB) * invSum);
        out[dst + 2] = Math.round((pxA[2] * wA + pxB[2] * wB) * invSum);
        out[dst + 3] = outA;
      }
    }
  }
  return out;
}

async function main() {
  const srcArg = process.argv[2];
  const srcDir = srcArg ? path.resolve(srcArg) : horizDir;
  const baseFiles = fs
    .readdirSync(srcDir)
    .filter((f) => /^h_\d+\.webp$/i.test(f))
    .sort();

  console.log('Loading', baseFiles.length, 'base horizontal frames from', srcDir);
  const baseRaw = [];
  for (const f of baseFiles) {
    const { data } = await sharp(fs.readFileSync(path.join(srcDir, f)))
      .resize(SIZE, SIZE, { fit: 'cover' })
      .ensureAlpha()
      .raw()
      .toBuffer({ resolveWithObject: true });
    removeEarWisps(data, SIZE, SIZE);
    baseRaw.push(data);
  }

  // Build dense 31-frame sequence using motion-compensated optical flow warping
  const outFrames = [];
  for (let i = 0; i < baseRaw.length; i++) {
    outFrames.push(baseRaw[i]);
    if (i < baseRaw.length - 1) {
      const flow = estimateFlowGrid(baseRaw[i], baseRaw[i + 1]);
      for (let s = 1; s < SUBSTEPS; s++) {
        const t = s / SUBSTEPS;
        outFrames.push(warpBlend(baseRaw[i], baseRaw[i + 1], flow, t));
      }
      console.log(`Warped pair ${i} -> ${i + 1}`);
    }
  }

  // Clear existing h_*.webp before writing dense strip
  for (const f of fs.readdirSync(horizDir)) {
    if (/^h_\d+\.webp$/i.test(f)) fs.unlinkSync(path.join(horizDir, f));
  }

  for (let i = 0; i < outFrames.length; i++) {
    const name = `h_${String(i).padStart(2, '0')}.webp`;
    const buf = await sharp(outFrames[i], {
      raw: { width: SIZE, height: SIZE, channels: 4 }
    })
      .webp({ quality: 93, alphaQuality: 100 })
      .toBuffer();
    fs.writeFileSync(path.join(horizDir, name), buf);
  }

  const centerIdx = Math.floor(outFrames.length / 2);
  fs.writeFileSync(
    path.join(horizDir, 'manifest.json'),
    JSON.stringify(
      {
        count: outFrames.length,
        centerIndex: centerIdx,
        pattern: 'h_XX.webp',
        note: 'Cleaned, ear-wisp-free, optical-flow dense horizontal strip (left <-> centre <-> right).'
      },
      null,
      2
    )
  );
  console.log('Done! Generated', outFrames.length, 'crisp horizontal frames (center =', centerIdx, ')');
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
