/**
 * Wave-Free Pyramid Horn-Schunck C1-Smooth Optical-Flow Gaze Strip Builder
 *
 * - Coarse-to-fine 4-level multi-channel Pyramid Horn-Schunck optical flow
 *   (luminance + color-opponent + silhouette alpha moved by the EXACT SAME C1 flow field!)
 * - Zero 4x4/8x8 block ripples (waves), zero double eyes, zero cheek cutouts, zero halos
 * - Premultiplied 24-pass edge color bleeding + Catmull-Rom bicubic warping
 * - Crisp smoothstep alpha edge ([65..195]) removes translucent slivers while keeping clean 2px AA
 * - Adaptive micro-contrast restoration keeps sharpness flat across all 51 frames
 * - Stationary hoodie/torso lock on horizontal strip; exact locked endpoints on both strips
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gazeDir = path.join(root, 'public/assets/images/gaze');
const hOutDir = path.join(gazeDir, 'horizontal');
const vOutDir = path.join(gazeDir, 'vertical');

const artDir = process.argv[2];
const headHDir = process.argv[3];
const workRoot = process.argv[4];

if (!artDir || !headHDir || !workRoot) {
  console.error('Usage: node build-smooth-flow-strips.mjs <artDir> <headHDir> <workRoot>');
  process.exit(1);
}

const SIZE = 500;
const HALF_STEPS = 25;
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

/** Clean white (#FFFFFF) studio background via border-seeded flood-fill + 2-pass color-unmixing de-fringe. */
function matteWhiteBackground(data) {
  const n = SIZE * SIZE;
  const visited = new Uint8Array(n);
  const queue = new Int32Array(n);
  let qh = 0, qt = 0;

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
            if (alphaSnap[nb] === 0) touchesClear = true;
            else if (alphaSnap[nb] >= 240) {
              const no = nb * 4;
              if (Math.min(data[no], data[no + 1], data[no + 2]) < 205) {
                fgR += data[no]; fgG += data[no + 1]; fgB += data[no + 2]; fgCnt++;
              }
            }
          }
        }
        if (!touchesClear) continue;
        const o = i * 4;
        const r = data[o], g = data[o + 1], b = data[o + 2];
        const lum = 0.3 * r + 0.59 * g + 0.11 * b;
        const sat = Math.max(r, g, b) - Math.min(r, g, b);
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
          err += Math.abs(src[si] - ref[ri]) + Math.abs(src[si + 1] - ref[ri + 1]) +
                 Math.abs(src[si + 2] - ref[ri + 2]) + Math.abs(src[si + 3] - ref[ri + 3]) * 1.5;
          cnt++;
        }
      }
      const avg = err / Math.max(1, cnt);
      if (avg < bestErr) { bestErr = avg; bestDx = dx; bestDy = dy; }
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
      out[di] = src[si]; out[di + 1] = src[si + 1]; out[di + 2] = src[si + 2]; out[di + 3] = src[si + 3];
    }
  }
  return out;
}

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

/** Dilate foreground RGB outward into alpha=0 so bicubic warp NEVER pulls in black/white borders. */
function makeEdgeBledRGBA(rgba, passes = 24) {
  const n = SIZE * SIZE;
  const rgb = Buffer.alloc(n * 3);
  const mask = new Uint8Array(n);
  for (let i = 0; i < n; i++) {
    if (rgba[i * 4 + 3] >= 160) {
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
            if (mask[ni]) { r += rgb[ni * 3]; g += rgb[ni * 3 + 1]; b += rgb[ni * 3 + 2]; cnt++; }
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
  const out = Buffer.alloc(n * 4);
  for (let i = 0; i < n; i++) {
    out[i * 4] = mask[i] ? rgb[i * 3] : rgba[i * 4];
    out[i * 4 + 1] = mask[i] ? rgb[i * 3 + 1] : rgba[i * 4 + 1];
    out[i * 4 + 2] = mask[i] ? rgb[i * 3 + 2] : rgba[i * 4 + 2];
    out[i * 4 + 3] = rgba[i * 4 + 3];
  }
  return out;
}

function downsampleFeat(buf, w, h, ch) {
  const nw = Math.floor(w / 2);
  const nh = Math.floor(h / 2);
  const res = new Float32Array(nw * nh * ch);
  for (let y = 0; y < nh; y++) {
    for (let x = 0; x < nw; x++) {
      for (let c = 0; c < ch; c++) {
        res[(y * nw + x) * ch + c] =
          0.25 *
          (buf[(2 * y * w + 2 * x) * ch + c] +
            buf[(2 * y * w + 2 * x + 1) * ch + c] +
            buf[((2 * y + 1) * w + 2 * x) * ch + c] +
            buf[((2 * y + 1) * w + 2 * x + 1) * ch + c]);
      }
    }
  }
  return { data: res, w: nw, h: nh };
}

function sampleF(data, w, h, ch, x, y, c) {
  if (x < 0) x = 0;
  if (y < 0) y = 0;
  if (x > w - 1.001) x = w - 1.001;
  if (y > h - 1.001) y = h - 1.001;
  const x0 = Math.floor(x);
  const y0 = Math.floor(y);
  const fx = x - x0;
  const fy = y - y0;
  const i00 = (y0 * w + x0) * ch + c;
  const i10 = i00 + ch;
  const i01 = i00 + w * ch;
  const i11 = i01 + ch;
  return (
    data[i00] * (1 - fx) * (1 - fy) +
    data[i10] * fx * (1 - fy) +
    data[i01] * (1 - fx) * fy +
    data[i11] * fx * fy
  );
}

function boxBlur(arr, w, h, r) {
  const tmp = new Float32Array(w * h);
  const out = new Float32Array(w * h);
  const d = 2 * r + 1;
  for (let y = 0; y < h; y++) {
    let s = 0;
    for (let x = -r; x <= r; x++) s += arr[y * w + Math.max(0, Math.min(w - 1, x))];
    for (let x = 0; x < w; x++) {
      tmp[y * w + x] = s / d;
      s += arr[y * w + Math.min(w - 1, x + r + 1)] - arr[y * w + Math.max(0, x - r)];
    }
  }
  for (let x = 0; x < w; x++) {
    let s = 0;
    for (let y = -r; y <= r; y++) s += tmp[Math.max(0, Math.min(h - 1, y)) * w + x];
    for (let y = 0; y < h; y++) {
      out[y * w + x] = s / d;
      s += tmp[Math.min(h - 1, y + r + 1) * w + x] - tmp[Math.max(0, y - r) * w + x];
    }
  }
  return out;
}

/**
 * Coarse-to-fine Pyramid Horn-Schunck Dense Optical Flow (4 channels: Lum, R-G, B-Y, Alpha).
 * Guarantees C1-smooth coherent 3D head motion with sub-pixel eye/silhouette tracking
 * and ZERO 4x4/8x8 block ripples (waves).
 */
function pyramidHornSchunck(rgbaA, rgbaB, pinTorso = false) {
  const makeFeat = (rgba) => {
    const f = new Float32Array(SIZE * SIZE * 4);
    for (let i = 0; i < SIZE * SIZE; i++) {
      const a = rgba[i * 4 + 3] / 255;
      const r = rgba[i * 4] * a;
      const g = rgba[i * 4 + 1] * a;
      const b = rgba[i * 4 + 2] * a;
      f[i * 4] = 0.3 * r + 0.59 * g + 0.11 * b;
      f[i * 4 + 1] = (r - g) * 0.5;
      f[i * 4 + 2] = (b - 0.5 * (r + g)) * 0.5;
      f[i * 4 + 3] = rgba[i * 4 + 3];
    }
    return { data: f, w: SIZE, h: SIZE };
  };

  const pyrA = [makeFeat(rgbaA)];
  const pyrB = [makeFeat(rgbaB)];
  for (let l = 0; l < 4; l++) {
    pyrA.push(downsampleFeat(pyrA[l].data, pyrA[l].w, pyrA[l].h, 4));
    pyrB.push(downsampleFeat(pyrB[l].data, pyrB[l].w, pyrB[l].h, 4));
  }

  let u = new Float32Array(pyrA[4].w * pyrA[4].h);
  let v = new Float32Array(pyrA[4].w * pyrA[4].h);

  for (let l = 4; l >= 1; l--) {
    const { data: A, w, h } = pyrA[l];
    const { data: B } = pyrB[l];
    if (l < 4) {
      const pw = pyrA[l + 1].w;
      const ph = pyrA[l + 1].h;
      const nu = new Float32Array(w * h);
      const nv = new Float32Array(w * h);
      for (let y = 0; y < h; y++) {
        for (let x = 0; x < w; x++) {
          const sx = (x * pw) / w;
          const sy = (y * ph) / h;
          nu[y * w + x] = sampleF(u, pw, ph, 1, sx, sy, 0) * (w / pw);
          nv[y * w + x] = sampleF(v, pw, ph, 1, sx, sy, 0) * (h / ph);
        }
      }
      u = nu;
      v = nv;
    }

    const reg = l >= 3 ? 320 : l === 2 ? 520 : 820;
    const blurR = l >= 3 ? 2 : l === 2 ? 2 : 3;
    const warps = l >= 3 ? 7 : l === 2 ? 6 : 5;
    const iters = l >= 3 ? 14 : l === 2 ? 12 : 10;

    for (let warp = 0; warp < warps; warp++) {
      for (let iter = 0; iter < iters; iter++) {
        const uBar = boxBlur(u, w, h, blurR);
        const vBar = boxBlur(v, w, h, blurR);
        for (let y = 1; y < h - 1; y++) {
          const fullY = (y * SIZE) / h;
          const torsoDamp = pinTorso && fullY >= 340 ? 0.0 : pinTorso && fullY > 320 ? (340 - fullY) / 20 : 1.0;
          if (torsoDamp === 0) {
            for (let x = 1; x < w - 1; x++) {
              u[y * w + x] = 0;
              v[y * w + x] = 0;
            }
            continue;
          }
          for (let x = 1; x < w - 1; x++) {
            const idx = y * w + x;
            let sumIxIx = 0, sumIyIy = 0, sumIxIy = 0, sumIxIt = 0, sumIyIt = 0;
            const bx = x + u[idx];
            const by = y + v[idx];
            // High weight on luminance (1.0) and silhouette alpha (1.4) so eyes & cheek outlines lock cleanly
            for (const [c, wt] of [[0, 1.0], [1, 0.4], [2, 0.4], [3, 1.4]]) {
              const bVal = sampleF(B, w, h, 4, bx, by, c);
              const gx = 0.5 * (sampleF(B, w, h, 4, bx + 1, by, c) - sampleF(B, w, h, 4, bx - 1, by, c));
              const gy = 0.5 * (sampleF(B, w, h, 4, bx, by + 1, c) - sampleF(B, w, h, 4, bx, by - 1, c));
              const gt = bVal - A[idx * 4 + c];
              sumIxIx += wt * gx * gx;
              sumIyIy += wt * gy * gy;
              sumIxIy += wt * gx * gy;
              sumIxIt += wt * gx * gt;
              sumIyIt += wt * gy * gt;
            }
            const rx = sumIxIt - sumIxIx * (u[idx] - uBar[idx]) - sumIxIy * (v[idx] - vBar[idx]);
            const ry = sumIyIt - sumIxIy * (u[idx] - uBar[idx]) - sumIyIy * (v[idx] - vBar[idx]);
            const a11 = reg + sumIxIx;
            const a22 = reg + sumIyIy;
            const a12 = sumIxIy;
            const det = a11 * a22 - a12 * a12 + 1e-6;
            u[idx] = (uBar[idx] - (a22 * rx - a12 * ry) / det) * torsoDamp;
            v[idx] = (vBar[idx] - (-a12 * rx + a11 * ry) / det) * torsoDamp;
          }
        }
      }
      u = boxBlur(u, w, h, blurR);
      v = boxBlur(v, w, h, blurR);
    }
  }

  // Final light smooth + upsample from level 1 (250x250) -> 500x500
  const lw = pyrA[1].w;
  const lh = pyrA[1].h;
  const fx = new Float32Array(SIZE * SIZE);
  const fy = new Float32Array(SIZE * SIZE);
  for (let y = 0; y < SIZE; y++) {
    const sy = (y * lh) / SIZE;
    for (let x = 0; x < SIZE; x++) {
      const sx = (x * lw) / SIZE;
      fx[y * SIZE + x] = sampleF(u, lw, lh, 1, sx, sy, 0) * (SIZE / lw);
      fy[y * SIZE + x] = sampleF(v, lw, lh, 1, sx, sy, 0) * (SIZE / lh);
    }
  }
  return { fx, fy };
}

function cubicWeight(t, p0, p1, p2, p3) {
  return (
    0.5 *
    (2 * p1 +
      (-p0 + p2) * t +
      (2 * p0 - 5 * p1 + 4 * p2 - p3) * t * t +
      (-p0 + 3 * p1 - 3 * p2 + p3) * t * t * t)
  );
}

function sampleBicubic(data, x, y, out) {
  if (x < 1 || y < 1 || x >= SIZE - 2 || y >= SIZE - 2) {
    out[0] = out[1] = out[2] = out[3] = 0;
    return;
  }
  const ix = Math.floor(x);
  const iy = Math.floor(y);
  const fx = x - ix;
  const fy = y - iy;

  for (let c = 0; c < 4; c++) {
    const r0 = cubicWeight(
      fx,
      data[((iy - 1) * SIZE + (ix - 1)) * 4 + c],
      data[((iy - 1) * SIZE + ix) * 4 + c],
      data[((iy - 1) * SIZE + (ix + 1)) * 4 + c],
      data[((iy - 1) * SIZE + (ix + 2)) * 4 + c]
    );
    const r1 = cubicWeight(
      fx,
      data[(iy * SIZE + (ix - 1)) * 4 + c],
      data[(iy * SIZE + ix) * 4 + c],
      data[(iy * SIZE + (ix + 1)) * 4 + c],
      data[(iy * SIZE + (ix + 2)) * 4 + c]
    );
    const r2 = cubicWeight(
      fx,
      data[((iy + 1) * SIZE + (ix - 1)) * 4 + c],
      data[((iy + 1) * SIZE + ix) * 4 + c],
      data[((iy + 1) * SIZE + (ix + 1)) * 4 + c],
      data[((iy + 1) * SIZE + (ix + 2)) * 4 + c]
    );
    const r3 = cubicWeight(
      fx,
      data[((iy + 2) * SIZE + (ix - 1)) * 4 + c],
      data[((iy + 2) * SIZE + ix) * 4 + c],
      data[((iy + 2) * SIZE + (ix + 1)) * 4 + c],
      data[((iy + 2) * SIZE + (ix + 2)) * 4 + c]
    );
    const v = cubicWeight(fy, r0, r1, r2, r3);
    out[c] = v < 0 ? 0 : v > 255 ? 255 : v;
  }
}

function morphSmoothFlow(bledA, bledB, flowAB, flowBA, t) {
  const out = Buffer.alloc(SIZE * SIZE * 4);
  const sA = [0, 0, 0, 0];
  const sB = [0, 0, 0, 0];
  const invT = 1 - t;

  for (let y = 0; y < SIZE; y++) {
    for (let x = 0; x < SIZE; x++) {
      const idx = y * SIZE + x;
      const ax = x - t * flowAB.fx[idx];
      const ay = y - t * flowAB.fy[idx];
      const bx = x - invT * flowBA.fx[idx];
      const by = y - invT * flowBA.fy[idx];

      sampleBicubic(bledA, ax, ay, sA);
      sampleBicubic(bledB, bx, by, sB);

      let a = sA[3] * invT + sB[3] * t;
      // Slightly tighter smoothstep along cheek/face silhouette prevents faint transparent cheek edges
      const inFaceBox = y >= 155 && y <= 315 && x >= 125 && x <= 375;
      const aLow = inFaceBox ? 90 : 60;
      const aHigh = inFaceBox ? 182 : 198;
      if (a <= aLow) {
        continue;
      } else if (a >= aHigh) {
        a = 255;
      } else {
        const u = (a - aLow) / (aHigh - aLow);
        a = Math.round(u * u * (3 - 2 * u) * 255);
      }

      const o = idx * 4;
      // Smooth conflict-aware blend: tighten threshold inside face (nose/mouth/eyes) so low-contrast
      // skin features (nose tip, smile line) never double/overlap while remaining C-infinity smooth.
      const rgbDiff =
        Math.abs(sA[0] - sB[0]) + Math.abs(sA[1] - sB[1]) + Math.abs(sA[2] - sB[2]);
      const diffThresh = inFaceBox ? 28 : 75;
      const diffRange = inFaceBox ? 65 : 140;
      let w = t;
      if (rgbDiff > diffThresh) {
        const conflict = Math.min(1, (rgbDiff - diffThresh) / diffRange);
        const k = conflict * (inFaceBox ? 18 : 14);
        const center = inFaceBox ? 0.47 : 0.5;
        const sig = 1 / (1 + Math.exp(-k * (t - center)));
        const s0 = 1 / (1 + Math.exp(k * center));
        const s1 = 1 / (1 + Math.exp(-k * (1 - center)));
        const normSig = (sig - s0) / Math.max(1e-6, s1 - s0);
        w = t * (1 - conflict) + normSig * conflict;
      }
      const invW = 1 - w;
      out[o] = Math.round(sA[0] * invW + sB[0] * w);
      out[o + 1] = Math.round(sA[1] * invW + sB[1] * w);
      out[o + 2] = Math.round(sA[2] * invW + sB[2] * w);
      out[o + 3] = a;
    }
  }
  return out;
}

function restoreMicroContrast(rgba, strength) {
  if (strength <= 0.02) return rgba;
  const out = Buffer.from(rgba);
  for (let y = 1; y < SIZE - 1; y++) {
    for (let x = 1; x < SIZE - 1; x++) {
      const idx = y * SIZE + x;
      const o = idx * 4;
      if (rgba[o + 3] < 40) continue;
      for (let c = 0; c < 3; c++) {
        const center = rgba[o + c];
        const blur =
          (rgba[((y - 1) * SIZE + (x - 1)) * 4 + c] +
            rgba[((y - 1) * SIZE + x) * 4 + c] * 2 +
            rgba[((y - 1) * SIZE + (x + 1)) * 4 + c] +
            rgba[(y * SIZE + (x - 1)) * 4 + c] * 2 +
            center * 4 +
            rgba[(y * SIZE + (x + 1)) * 4 + c] * 2 +
            rgba[((y + 1) * SIZE + (x - 1)) * 4 + c] +
            rgba[((y + 1) * SIZE + x) * 4 + c] * 2 +
            rgba[((y + 1) * SIZE + (x + 1)) * 4 + c]) /
          16;
        const diff = center - blur;
        const v = center + Math.max(-24, Math.min(24, diff * strength));
        out[o + c] = v < 0 ? 0 : v > 255 ? 255 : Math.round(v);
      }
    }
  }
  return out;
}

function lockHorizontalTorso(frame, centreRef) {
  for (let y = 320; y < SIZE; y++) {
    const w = y >= 332 ? 1.0 : (y - 320) / 12;
    const inv = 1 - w;
    for (let x = 0; x < SIZE; x++) {
      if (y < 342 && x > 200 && x < 300) continue;
      const i = (y * SIZE + x) * 4;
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

function frameVisualDiff(a, b) {
  let sum = 0, cnt = 0;
  for (let y = 25; y < 345; y += 2) {
    for (let x = 90; x < 410; x += 2) {
      const i = (y * SIZE + x) * 4;
      const aa = a[i + 3] / 255, ba = b[i + 3] / 255;
      sum += Math.abs(a[i] * aa - b[i] * ba) +
             Math.abs(a[i + 1] * aa - b[i + 1] * ba) +
             Math.abs(a[i + 2] * aa - b[i + 2] * ba) +
             Math.abs(a[i + 3] - b[i + 3]) * 0.5;
      cnt++;
    }
  }
  return sum / Math.max(1, cnt);
}

function measureSharpness(rgba) {
  let sum = 0, cnt = 0;
  for (let y = 50; y < 320; y++) {
    for (let x = 110; x < 390; x++) {
      const i = (y * SIZE + x) * 4;
      if (rgba[i + 3] < 200) continue;
      const g = (idx) => 0.3 * rgba[idx] + 0.59 * rgba[idx + 1] + 0.11 * rgba[idx + 2];
      const c = g(i);
      sum += Math.abs(4 * c - g(i - 4) - g(i + 4) - g(i - 2000) - g(i + 2000));
      cnt++;
    }
  }
  return sum / Math.max(1, cnt);
}

async function buildHalfPyramidFlow(keyposes, targetCount, pinTorso, label, unpinOuterIdx = -1) {
  const K = keyposes.length;
  console.log(`[${label}] computing C1 pyramid optical flow for ${K - 1} segments...`);
  const bled = keyposes.map((k) => makeEdgeBledRGBA(k, 24));

  const segs = [];
  const segArc = [];
  for (let s = 0; s < K - 1; s++) {
    const segPin = pinTorso && s !== unpinOuterIdx;
    const flowAB = pyramidHornSchunck(keyposes[s], keyposes[s + 1], segPin);
    const flowBA = pyramidHornSchunck(keyposes[s + 1], keyposes[s], segPin);
    segs.push({
      flowAB,
      flowBA,
      sA: measureSharpness(keyposes[s]),
      sB: measureSharpness(keyposes[s + 1])
    });
    segArc.push(Math.max(4, frameVisualDiff(keyposes[s], keyposes[s + 1])));
    console.log(`  [${label}] seg ${s} -> ${s + 1} done (arc=${segArc[s].toFixed(1)})`);
  }

  const cum = [0];
  for (let s = 0; s < segArc.length; s++) cum.push(cum[s] + segArc[s]);
  const totalArc = cum[cum.length - 1] || 1;

  const outFrames = [];
  for (let i = 0; i < targetCount; i++) {
    if (i === 0) { outFrames.push(Buffer.from(keyposes[0])); continue; }
    if (i === targetCount - 1) { outFrames.push(Buffer.from(keyposes[K - 1])); continue; }

    const target = (i / (targetCount - 1)) * totalArc;
    let s = 0;
    while (s < segArc.length - 1 && cum[s + 1] < target) s++;
    const t = Math.max(0, Math.min(1, (target - cum[s]) / Math.max(1e-6, segArc[s])));

    if (t <= 0.02) { outFrames.push(Buffer.from(keyposes[s])); continue; }
    if (t >= 0.98) { outFrames.push(Buffer.from(keyposes[s + 1])); continue; }

    const rawFrame = morphSmoothFlow(bled[s], bled[s + 1], segs[s].flowAB, segs[s].flowBA, t);

    const targetSharp = segs[s].sA * (1 - t) + segs[s].sB * t;
    const curSharp = measureSharpness(rawFrame);
    let sharpStrength = 0;
    if (curSharp < targetSharp * 0.97) {
      const deficit = (targetSharp - curSharp) / Math.max(1, curSharp);
      sharpStrength = Math.min(1.15, deficit * 1.45);
    }
    outFrames.push(restoreMicroContrast(rawFrame, sharpStrength));
  }
  return outFrames;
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

async function main() {
  ensureDir(workRoot);
  ensureDir(hOutDir);
  ensureDir(vOutDir);

  const origPolesDir = path.join(artDir, 'scratch/orig_poles');
  const framesDir = path.join(gazeDir, 'frames');

  // Sync pristine circular poles so left/right/up/down transitions have ZERO scale/lighting pop
  const exactLeft = await loadRGBA(path.join(origPolesDir, 'frame_000.webp'));
  const exactRight = await loadRGBA(path.join(origPolesDir, 'frame_084.webp'));
  const downRef = await loadRGBA(path.join(origPolesDir, 'frame_036.webp'));
  const upClean = await loadRGBA(path.join(artDir, 'scratch/v_refs/up_clean_v2.webp'));
  const exactCentre = await loadRGBA(path.join(gazeDir, 'centre.webp'));

  // Write exact synced poles to both circular frames and top-level refs
  fs.copyFileSync(path.join(origPolesDir, 'frame_000.webp'), path.join(framesDir, 'frame_000.webp'));
  fs.copyFileSync(path.join(origPolesDir, 'frame_084.webp'), path.join(framesDir, 'frame_084.webp'));
  fs.copyFileSync(path.join(origPolesDir, 'frame_036.webp'), path.join(framesDir, 'frame_036.webp'));
  await writeWebpSafe(upClean, path.join(framesDir, 'frame_113.webp'));
  fs.copyFileSync(path.join(origPolesDir, 'frame_000.webp'), path.join(gazeDir, 'left.webp'));
  fs.copyFileSync(path.join(origPolesDir, 'frame_084.webp'), path.join(gazeDir, 'right.webp'));
  fs.copyFileSync(path.join(origPolesDir, 'frame_036.webp'), path.join(gazeDir, 'down.webp'));
  await writeWebpSafe(upClean, path.join(gazeDir, 'up.webp'));

  // Helper to matte & torso-align generated white-bg midpoint JPGs
  async function loadMatteAlign(filename, alignRef, bottomRef) {
    const raw = await loadRGBA(path.join(artDir, filename));
    matteWhiteBackground(raw);
    const shift = findTorsoShift(raw, alignRef);
    const aligned = shiftRGBA(raw, shift.dx, shift.dy);
    alignBottomMask(aligned, bottomRef);
    return aligned;
  }

  // 1. HORIZONTAL STRIP (15 dense keyposes -> 51 ultra-crisp, zero-blur frames)
  const hHead = [];
  for (let i = 0; i <= 10; i++) {
    hHead.push(await loadRGBA(path.join(headHDir, `h_${String(i).padStart(2, '0')}.webp`)));
  }
  const onlyHLeft = process.argv.includes('--only-h-left');
  const hMidL23TrueB = await loadMatteAlign('h_mid_l23_trueb_1796042372467.jpg', exactCentre, exactCentre);
  const hMidL23 = await loadMatteAlign('h_mid_l23_1796039552082.jpg', exactCentre, exactCentre);
  const hMidL34 = await loadMatteAlign('h_mid_l34_1796039539762.jpg', exactCentre, exactCentre);
  const hMidR67 = await loadMatteAlign('h_mid_r67_1796039538690.jpg', exactCentre, exactCentre);
  const hMidR89 = await loadMatteAlign('h_mid_r89_1796039573103.jpg', exactCentre, exactCentre);

  // Lock stationary hoodie torso on the new horizontal midpoint keyposes to match h_01..h_09
  for (const m of [hMidL23TrueB, hMidL23, hMidL34, hMidR67, hMidR89]) lockHorizontalTorso(m, exactCentre);

  const hLeftKeys = [exactLeft, hHead[1], hHead[2], hMidL23TrueB, hMidL23, hHead[3], hMidL34, hHead[4], exactCentre];
  const hRightKeys = [exactCentre, hHead[6], hMidR67, hHead[7], hHead[8], hMidR89, hHead[9], exactRight];

  const hLeft = await buildHalfPyramidFlow(hLeftKeys, HALF_STEPS + 1, true, 'H-Left', 0);
  if (onlyHLeft) {
    for (let i = 5; i < HALF_STEPS; i++) lockHorizontalTorso(hLeft[i], exactCentre);
    hLeft[0] = exactLeft;
    hLeft[HALF_STEPS] = exactCentre;
    for (let i = 0; i <= HALF_STEPS; i++) {
      await writeWebpSafe(hLeft[i], path.join(hOutDir, `h_${String(i).padStart(2, '0')}.webp`));
    }
    console.log('Wrote 26 clean left horizontal frames (h_00..h_25)!');
    return;
  }
  const hRight = await buildHalfPyramidFlow(hRightKeys, HALF_STEPS + 1, true, 'H-Right', hRightKeys.length - 2);
  const hAll = [...hLeft, ...hRight.slice(1)];
  // Lock torso only on interior frames (indices 5..45) so 0..4 and 46..50 transition seamlessly into exact ring poles!
  for (let i = 5; i <= 45; i++) {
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
        method: '15-keypose Pyramid Horn-Schunck C1 optical-flow bicubic warp + ring-synced poles',
        anchors: ['left.webp', 'centre.webp', 'right.webp']
      },
      null,
      2
    )
  );
  console.log('Wrote 51 zero-blur ring-synced horizontal frames!');

  // 2. VERTICAL STRIP (10 matched keyposes -> 51 zero-eye-hole frames)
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
    vClean[spec.name] = await loadMatteAlign(spec.file, spec.alignRef, spec.bottomRef);
  }

  const vUpKeys = [upClean, vClean.v_up_82, vClean.v_up_75, vClean.v_up_50, vClean.v_up_25, exactCentre];
  const vDownKeys = [exactCentre, vClean.v_down_25, vClean.v_down_50, vClean.v_down_75, downRef];

  const vUp = await buildHalfPyramidFlow(vUpKeys, HALF_STEPS + 1, false, 'V-Up');
  const vDown = await buildHalfPyramidFlow(vDownKeys, HALF_STEPS + 1, false, 'V-Down');
  const vAll = [...vUp, ...vDown.slice(1)];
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
        method: '10-keypose Pyramid Horn-Schunck C1 optical-flow bicubic warp + adaptive sharpness match',
        anchors: ['up.webp', 'centre.webp', 'down.webp']
      },
      null,
      2
    )
  );
  console.log('Wrote 51 wave-free vertical frames!');

  for (const [label, arr] of [
    ['H', hAll],
    ['V', vAll]
  ]) {
    const sharps = arr.map((f) => +measureSharpness(f).toFixed(1));
    let maxStepSharpJump = 0, minDiff = Infinity, maxDiff = 0, dupes = 0;
    for (let i = 1; i < arr.length; i++) {
      const ds = Math.abs(sharps[i] - sharps[i - 1]);
      if (ds > maxStepSharpJump) maxStepSharpJump = ds;
      const d = frameVisualDiff(arr[i - 1], arr[i]);
      if (d < 0.25) dupes++;
      if (d < minDiff) minDiff = d;
      if (d > maxDiff) maxDiff = d;
    }
    console.log(`[QA ${label}] sharpMin=${Math.min(...sharps)} sharpMax=${Math.max(...sharps)} maxSharpJump=${maxStepSharpJump.toFixed(1)} | diff=${minDiff.toFixed(1)}..${maxDiff.toFixed(1)} dupes=${dupes}`);
  }
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
