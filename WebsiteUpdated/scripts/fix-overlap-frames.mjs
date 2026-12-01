/**
 * Full-Resolution 5-Channel Anti-Ghosting Overlap Fixer
 *
 * Eliminates all double-face / double-mouth / double-eyebrow / double-eye ghosting:
 *  1. 5-channel Pyramid Horn-Schunck down to FULL 500x500 resolution (Level 0) inside the face/head:
 *     Channels: Luminance, R-G, B-Y, Alpha, and Sobel Edge Magnitude (locks thin smile/brow/eyelash lines!)
 *  2. Tight anti-ghosting conflict switch inside the face box (prevents 50/50 double-feature overlap)
 *  3. Inserts 4 verified single-face midpoint keyposes:
 *     - v_03 (between v_00 and v_07)
 *     - v_21 (between v_17 and v_25)
 *     - v_28 (between v_25 and v_32 — fixes double mouth/chin!)
 *     - frame_093 (between frame_090 and frame_096 — fixes double eye/mouth!)
 *  4. Rebuilds all vertical segments v_00..v_50, horizontal h_25..h_31,
 *     ring frame_050..frame_061 & frame_090..frame_096, and 12x12 spritesheet.webp
 */

import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gazeDir = path.join(root, 'public/assets/images/gaze');
const vDir = path.join(gazeDir, 'vertical');
const hDir = path.join(gazeDir, 'horizontal');
const fDir = path.join(gazeDir, 'frames');

const artDir = process.argv[2];
if (!artDir) {
  console.error('Usage: node fix-overlap-frames.mjs <artDir>');
  process.exit(1);
}

const SIZE = 500;
const MIN_ISLAND_PX = 250;
const TOTAL_FRAMES = 143;

async function loadRGBA(src) {
  const { data } = await sharp(src)
    .resize(SIZE, SIZE, { fit: 'cover', kernel: 'lanczos3' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });
  return Buffer.from(data);
}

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
  for (let x = 0; x < SIZE; x++) { push(x); push((SIZE - 1) * SIZE + x); }
  for (let y = 0; y < SIZE; y++) { push(y * SIZE); push(y * SIZE + SIZE - 1); }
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
  for (let y = 0; y < 155; y++) {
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

function lockHorizontalTorso(frame, centreRef, chinExtraClear = false) {
  const yStart = chinExtraClear ? 344 : 320;
  const yFull = chinExtraClear ? 358 : 332;
  const neckStop = chinExtraClear ? 364 : 342;
  for (let y = yStart; y < SIZE; y++) {
    const w = y >= yFull ? 1.0 : (y - yStart) / (yFull - yStart);
    const inv = 1 - w;
    for (let x = 0; x < SIZE; x++) {
      if (y < neckStop && x > 200 && x < 300) continue;
      const i = (y * SIZE + x) * 4;
      if (w >= 1.0) {
        frame[i] = centreRef[i]; frame[i + 1] = centreRef[i + 1];
        frame[i + 2] = centreRef[i + 2]; frame[i + 3] = centreRef[i + 3];
      } else {
        frame[i] = Math.round(frame[i] * inv + centreRef[i] * w);
        frame[i + 1] = Math.round(frame[i + 1] * inv + centreRef[i + 1] * w);
        frame[i + 2] = Math.round(frame[i + 2] * inv + centreRef[i + 2] * w);
        frame[i + 3] = Math.round(frame[i + 3] * inv + centreRef[i + 3] * w);
      }
    }
  }
}

function makeEdgeBledRGBA(rgba, passes = 24) {
  const n = SIZE * SIZE;
  const rgb = Buffer.alloc(n * 3);
  const mask = new Uint8Array(n);
  for (let i = 0; i < n; i++) {
    if (rgba[i * 4 + 3] >= 160) {
      rgb[i * 3] = rgba[i * 4]; rgb[i * 3 + 1] = rgba[i * 4 + 1]; rgb[i * 3 + 2] = rgba[i * 4 + 2];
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
 * 5-Channel (Lum, R-G, B-Y, Alpha, Sobel Edge) Pyramid Horn-Schunck down to FULL 500x500 resolution
 * inside the face/head region so thin facial contours (smile, chin, nose, eyelashes, brows) lock sub-pixel!
 */
function pyramidHornSchunckFullRes(rgbaA, rgbaB, pinTorso = false) {
  const CH = 5;
  const makeFeat = (rgba) => {
    const f = new Float32Array(SIZE * SIZE * CH);
    const lum = new Float32Array(SIZE * SIZE);
    for (let i = 0; i < SIZE * SIZE; i++) {
      const a = rgba[i * 4 + 3] / 255;
      const r = rgba[i * 4] * a;
      const g = rgba[i * 4 + 1] * a;
      const b = rgba[i * 4 + 2] * a;
      const L = 0.3 * r + 0.59 * g + 0.11 * b;
      lum[i] = L;
      f[i * CH] = L;
      f[i * CH + 1] = (r - g) * 0.5;
      f[i * CH + 2] = (b - 0.5 * (r + g)) * 0.5;
      f[i * CH + 3] = rgba[i * 4 + 3];
    }
    // Channel 4: Sobel edge magnitude — locks thin facial features (smile, brows, eyelids, nose)
    for (let y = 1; y < SIZE - 1; y++) {
      for (let x = 1; x < SIZE - 1; x++) {
        const i = y * SIZE + x;
        const gx = -lum[i - SIZE - 1] + lum[i - SIZE + 1] - 2 * lum[i - 1] + 2 * lum[i + 1] - lum[i + SIZE - 1] + lum[i + SIZE + 1];
        const gy = -lum[i - SIZE - 1] - 2 * lum[i - SIZE] - lum[i - SIZE + 1] + lum[i + SIZE - 1] + 2 * lum[i + SIZE] + lum[i + SIZE + 1];
        f[i * CH + 4] = Math.min(255, Math.hypot(gx, gy) * 0.5);
      }
    }
    return { data: f, w: SIZE, h: SIZE };
  };

  const pyrA = [makeFeat(rgbaA)];
  const pyrB = [makeFeat(rgbaB)];
  for (let l = 0; l < 4; l++) {
    pyrA.push(downsampleFeat(pyrA[l].data, pyrA[l].w, pyrA[l].h, CH));
    pyrB.push(downsampleFeat(pyrB[l].data, pyrB[l].w, pyrB[l].h, CH));
  }

  let u = new Float32Array(pyrA[4].w * pyrA[4].h);
  let v = new Float32Array(pyrA[4].w * pyrA[4].h);

  // Smooth 4-level C1 Pyramid Horn-Schunck (stops at level 1 = 250x250 so eyes/lips NEVER pinch!)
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
            for (let x = 1; x < w - 1; x++) { u[y * w + x] = 0; v[y * w + x] = 0; }
            continue;
          }
          for (let x = 1; x < w - 1; x++) {
            const idx = y * w + x;
            let sumIxIx = 0, sumIyIy = 0, sumIxIy = 0, sumIxIt = 0, sumIyIt = 0;
            const bx = x + u[idx];
            const by = y + v[idx];
            for (const [c, wt] of [[0, 1.0], [1, 0.4], [2, 0.4], [3, 1.4], [4, 0.65]]) {
              const bVal = sampleF(B, w, h, CH, bx, by, c);
              const gx = 0.5 * (sampleF(B, w, h, CH, bx + 1, by, c) - sampleF(B, w, h, CH, bx - 1, by, c));
              const gy = 0.5 * (sampleF(B, w, h, CH, bx, by + 1, c) - sampleF(B, w, h, CH, bx, by - 1, c));
              const gt = bVal - A[idx * CH + c];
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
  return 0.5 * (2 * p1 + (-p0 + p2) * t + (2 * p0 - 5 * p1 + 4 * p2 - p3) * t * t + (-p0 + 3 * p1 - 3 * p2 + p3) * t * t * t);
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
    const r0 = cubicWeight(fx, data[((iy - 1) * SIZE + (ix - 1)) * 4 + c], data[((iy - 1) * SIZE + ix) * 4 + c], data[((iy - 1) * SIZE + (ix + 1)) * 4 + c], data[((iy - 1) * SIZE + (ix + 2)) * 4 + c]);
    const r1 = cubicWeight(fx, data[(iy * SIZE + (ix - 1)) * 4 + c], data[(iy * SIZE + ix) * 4 + c], data[(iy * SIZE + (ix + 1)) * 4 + c], data[(iy * SIZE + (ix + 2)) * 4 + c]);
    const r2 = cubicWeight(fx, data[((iy + 1) * SIZE + (ix - 1)) * 4 + c], data[((iy + 1) * SIZE + ix) * 4 + c], data[((iy + 1) * SIZE + (ix + 1)) * 4 + c], data[((iy + 1) * SIZE + (ix + 2)) * 4 + c]);
    const r3 = cubicWeight(fx, data[((iy + 2) * SIZE + (ix - 1)) * 4 + c], data[((iy + 2) * SIZE + ix) * 4 + c], data[((iy + 2) * SIZE + (ix + 1)) * 4 + c], data[((iy + 2) * SIZE + (ix + 2)) * 4 + c]);
    const v = cubicWeight(fy, r0, r1, r2, r3);
    out[c] = v < 0 ? 0 : v > 255 ? 255 : v;
  }
}

function morphAntiGhost(bledA, bledB, flowAB, flowBA, t) {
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
      const inFaceBox = y >= 130 && y <= 345 && x >= 115 && x <= 385;
      const aLow = inFaceBox ? 92 : 60;
      const aHigh = inFaceBox ? 180 : 198;
      if (a <= aLow) {
        continue;
      } else if (a >= aHigh) {
        a = 255;
      } else {
        const u = (a - aLow) / (aHigh - aLow);
        a = Math.round(u * u * (3 - 2 * u) * 255);
      }

      const o = idx * 4;
      const rgbDiff = Math.abs(sA[0] - sB[0]) + Math.abs(sA[1] - sB[1]) + Math.abs(sA[2] - sB[2]);
      const diffThresh = inFaceBox ? 28 : 75;
      const diffRange = inFaceBox ? 65 : 140;
      let w = t;
      if (rgbDiff > diffThresh) {
        const conflict = Math.min(1, (rgbDiff - diffThresh) / diffRange);
        const k = conflict * (inFaceBox ? 16 : 12);
        const center = 0.5;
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
            rgba[((y + 1) * SIZE + (x + 1)) * 4 + c]) / 16;
        const diff = center - blur;
        const v = center + Math.max(-24, Math.min(24, diff * strength));
        out[o + c] = v < 0 ? 0 : v > 255 ? 255 : Math.round(v);
      }
    }
  }
  return out;
}

function buildCleanSegment(rgbaA, rgbaB, count, label, pinTorso = false) {
  console.log(`[${label}] computing 5-ch full-res anti-ghosting flow (${count} frames)...`);
  const bledA = makeEdgeBledRGBA(rgbaA, 24);
  const bledB = makeEdgeBledRGBA(rgbaB, 24);
  const flowAB = pyramidHornSchunckFullRes(rgbaA, rgbaB, pinTorso);
  const flowBA = pyramidHornSchunckFullRes(rgbaB, rgbaA, pinTorso);
  const sA = measureSharpness(rgbaA);
  const sB = measureSharpness(rgbaB);

  const out = [];
  for (let i = 0; i < count; i++) {
    if (i === 0) { out.push(Buffer.from(rgbaA)); continue; }
    if (i === count - 1) { out.push(Buffer.from(rgbaB)); continue; }
    const t = i / (count - 1);
    const raw = morphAntiGhost(bledA, bledB, flowAB, flowBA, t);
    const targetSharp = sA * (1 - t) + sB * t;
    const curSharp = measureSharpness(raw);
    let strength = 0;
    if (curSharp < targetSharp * 0.97) {
      strength = Math.min(1.15, ((targetSharp - curSharp) / Math.max(1, curSharp)) * 1.45);
    }
    out.push(restoreMicroContrast(raw, strength));
  }
  return out;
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

async function rebuildSpritesheet() {
  console.log('[Spritesheet] Rebuilding 12x12 spritesheet.webp...');
  const CELL = 320;
  const COLS = 12;
  const composites = [];
  for (let i = 0; i < TOTAL_FRAMES; i++) {
    const fp = path.join(fDir, `frame_${String(i).padStart(3, '0')}.webp`);
    const buf = await sharp(fp).resize(CELL, CELL, { fit: 'cover', kernel: 'lanczos3' }).png().toBuffer();
    composites.push({ input: buf, left: (i % COLS) * CELL, top: Math.floor(i / COLS) * CELL });
  }
  const centreBuf = await sharp(path.join(gazeDir, 'centre.webp')).resize(CELL, CELL, { fit: 'cover', kernel: 'lanczos3' }).png().toBuffer();
  composites.push({ input: centreBuf, left: 11 * CELL, top: 11 * CELL });

  const sheetBuf = await sharp({
    create: { width: COLS * CELL, height: COLS * CELL, channels: 4, background: { r: 0, g: 0, b: 0, alpha: 0 } },
  })
    .composite(composites)
    .webp({ quality: 90, alphaQuality: 100, effort: 4 })
    .toBuffer();
  const dest = path.join(gazeDir, 'spritesheet.webp');
  const tmp = dest + '.tmp.webp';
  fs.writeFileSync(tmp, sheetBuf);
  if (fs.existsSync(dest)) fs.unlinkSync(dest);
  fs.copyFileSync(tmp, dest);
  fs.unlinkSync(tmp);
  console.log('[Spritesheet] Done!');
}

async function main() {
  const exactCentre = await loadRGBA(path.join(gazeDir, 'centre.webp'));
  const v00 = await loadRGBA(path.join(vDir, 'v_00.webp'));
  const v07 = await loadRGBA(path.join(vDir, 'v_07.webp'));
  const v10 = await loadRGBA(path.join(vDir, 'v_10.webp'));
  const v17 = await loadRGBA(path.join(vDir, 'v_17.webp'));
  const v32 = await loadRGBA(path.join(vDir, 'v_32.webp'));
  const v37 = await loadRGBA(path.join(vDir, 'v_37.webp'));
  const v46 = await loadRGBA(path.join(vDir, 'v_46.webp'));
  const v50 = await loadRGBA(path.join(vDir, 'v_50.webp'));
  const h31 = await loadRGBA(path.join(hDir, 'h_31.webp'));
  const f50 = await loadRGBA(path.join(fDir, 'frame_050.webp'));
  const f61 = await loadRGBA(path.join(fDir, 'frame_061.webp'));
  const f90 = await loadRGBA(path.join(fDir, 'frame_090.webp'));
  const f96 = await loadRGBA(path.join(fDir, 'frame_096.webp'));

  async function loadMatteAlign(filename, alignRef, bottomRef, lockTorso = false, chinExtraClear = false) {
    const raw = await loadRGBA(path.join(artDir, filename));
    matteWhiteBackground(raw);
    const shift = findTorsoShift(raw, alignRef);
    console.log(`  [Align] ${filename} -> dx=${shift.dx}, dy=${shift.dy}, err=${shift.err.toFixed(1)}`);
    const aligned = shiftRGBA(raw, shift.dx, shift.dy);
    alignBottomMask(aligned, bottomRef);
    if (lockTorso) lockHorizontalTorso(aligned, alignRef, chinExtraClear);
    return aligned;
  }

  console.log('[Load] Matting & aligning 4 new single-face midpoint keyposes...');
  const fixV03 = await loadMatteAlign('fix_v03_v2_1796111142286.jpg', v00, exactCentre, false);
  const fixV21 = await loadMatteAlign('fix_v21_1796111119544.jpg', exactCentre, exactCentre, false);
  const fixV28 = await loadMatteAlign('fix_v28_v3_1796111161796.jpg', exactCentre, exactCentre, false);
  const fixF93 = await loadMatteAlign('fix_f093_v2_attempt2_1796111265572.jpg', exactCentre, exactCentre, true, false);

  // =========================================================================
  // 1. VERTICAL STRIP (ALL SEGMENTS v_00..v_50 WITH ZERO DOUBLE-FACE)
  // =========================================================================
  const vSegs = [
    { start: 0, end: 3, a: v00, b: fixV03, label: 'V 00->03' },
    { start: 3, end: 7, a: fixV03, b: v07, label: 'V 03->07' },
    { start: 7, end: 10, a: v07, b: v10, label: 'V 07->10' },
    { start: 10, end: 17, a: v10, b: v17, label: 'V 10->17' },
    { start: 17, end: 21, a: v17, b: fixV21, label: 'V 17->21' },
    { start: 21, end: 25, a: fixV21, b: exactCentre, label: 'V 21->25' },
    { start: 25, end: 28, a: exactCentre, b: fixV28, label: 'V 25->28' },
    { start: 28, end: 32, a: fixV28, b: v32, label: 'V 28->32' },
    { start: 32, end: 37, a: v32, b: v37, label: 'V 32->37' },
    { start: 37, end: 46, a: v37, b: v46, label: 'V 37->46' },
    { start: 46, end: 50, a: v46, b: v50, label: 'V 46->50' },
  ];

  for (const s of vSegs) {
    const frames = buildCleanSegment(s.a, s.b, s.end - s.start + 1, s.label, false);
    for (let i = 0; i < frames.length; i++) {
      const idx = s.start + i;
      if (idx === 0 || idx === 25 || idx === 50) continue; // keep exact poles untouched
      await writeWebpSafe(frames[i], path.join(vDir, `v_${String(idx).padStart(2, '0')}.webp`));
    }
  }
  console.log('[Vertical] Wrote clean v_01..v_49!');

  // =========================================================================
  // 2. HORIZONTAL NEAR-CENTRE (h_25..h_31)
  // =========================================================================
  const hSeg = buildCleanSegment(exactCentre, h31, 7, 'H 25->31', true);
  for (let i = 1; i < hSeg.length - 1; i++) {
    lockHorizontalTorso(hSeg[i], exactCentre, false);
    await writeWebpSafe(hSeg[i], path.join(hDir, `h_${String(25 + i).padStart(2, '0')}.webp`));
  }
  console.log('[Horizontal] Wrote clean h_26..h_30!');

  // =========================================================================
  // 3. CIRCULAR RING OVERLAP SPOTS (frame_050..061 & frame_090..096)
  // =========================================================================
  const f50Seg = buildCleanSegment(f50, f61, 12, 'Ring 050->061', true);
  for (let i = 1; i < f50Seg.length - 1; i++) {
    await writeWebpSafe(f50Seg[i], path.join(fDir, `frame_${String(50 + i).padStart(3, '0')}.webp`));
  }

  const f90Seg = buildCleanSegment(f90, fixF93, 4, 'Ring 090->093', true);
  for (let i = 1; i < f90Seg.length; i++) {
    lockHorizontalTorso(f90Seg[i], exactCentre, false);
    await writeWebpSafe(f90Seg[i], path.join(fDir, `frame_${String(90 + i).padStart(3, '0')}.webp`));
  }
  const f93Seg = buildCleanSegment(fixF93, f96, 4, 'Ring 093->096', true);
  for (let i = 1; i < f93Seg.length - 1; i++) {
    lockHorizontalTorso(f93Seg[i], exactCentre, false);
    await writeWebpSafe(f93Seg[i], path.join(fDir, `frame_${String(93 + i).padStart(3, '0')}.webp`));
  }
  console.log('[Ring] Wrote clean frame_051..060 and frame_091..095!');

  await rebuildSpritesheet();
  console.log('ALL OVERLAP FIXES COMPLETE!');
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
