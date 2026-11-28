/**
 * Build an 11-frame razor-sharp, torso-aligned, zero-halo horizontal gaze strip
 * (h_00.webp .. h_10.webp, centre = h_05.webp) anchored to the reference poses
 * with matching fluffy chestnut hair and 100% locked royal-blue hoodie/torso pixels.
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

function defringeWhiteEdges(data, w, h) {
  const n = w * h;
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
              if (Math.min(data[no], data[no + 1], data[no + 2]) < 200) {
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

function matchHairColorRGB(data, w, targetRGB) {
  let sR = 0, sG = 0, sB = 0, cnt = 0;
  for (let y = 0; y < 150; y++) {
    for (let x = 0; x < w; x++) {
      const o = (y * w + x) * 4;
      if (data[o + 3] > 220) {
        sR += data[o]; sG += data[o + 1]; sB += data[o + 2]; cnt++;
      }
    }
  }
  if (!cnt) return;
  const gR = Math.max(0.86, Math.min(1.16, targetRGB[0] / (sR / cnt)));
  const gG = Math.max(0.86, Math.min(1.16, targetRGB[1] / (sG / cnt)));
  const gB = Math.max(0.86, Math.min(1.16, targetRGB[2] / (sB / cnt)));

  for (let y = 0; y < 275; y++) {
    for (let x = 0; x < w; x++) {
      if (y > 230 && x >= 205 && x <= 295) continue; // Never tint chin/neck shadow skin
      const o = (y * w + x) * 4;
      if (data[o + 3] === 0) continue;
      const r = data[o], g = data[o + 1], b = data[o + 2];
      if (r < 165 && b <= r + 5) {
        const isHair = y < 145 || (r < 125 && g < 90 && b < 75);
        if (isHair) {
          data[o] = Math.min(255, Math.round(r * gR));
          data[o + 1] = Math.min(255, Math.round(g * gG));
          data[o + 2] = Math.min(255, Math.round(b * gB));
        }
      }
    }
  }
}

function lockOriginalTorsoAndHoodie(aligned, refTorso) {
  // 1. Measure exact upper-hoodie blue in refTorso vs aligned (y = 258..322) and color-match ONLY blue hood pixels
  let rR = 0, rG = 0, rB = 0, rN = 0;
  let bR = 0, bG = 0, bB = 0, bN = 0;
  for (let y = 258; y < 322; y++) {
    for (let x = 120; x < 380; x++) {
      const o = (y * SIZE + x) * 4;
      if (refTorso[o + 3] > 220 && refTorso[o + 2] > 125 && refTorso[o + 2] > refTorso[o] * 1.8) {
        rR += refTorso[o]; rG += refTorso[o + 1]; rB += refTorso[o + 2]; rN++;
      }
      if (aligned[o + 3] > 220 && aligned[o + 2] > 125 && aligned[o + 2] > aligned[o] * 1.8) {
        bR += aligned[o]; bG += aligned[o + 1]; bB += aligned[o + 2]; bN++;
      }
    }
  }
  if (rN > 50 && bN > 50) {
    const kR = Math.max(0.75, Math.min(1.25, (rR / rN) / Math.max(1, bR / bN)));
    const kG = Math.max(0.82, Math.min(1.22, (rG / rN) / Math.max(1, bG / bN)));
    const kB = Math.max(0.85, Math.min(1.20, (rB / rN) / Math.max(1, bB / bN)));
    for (let y = 248; y < 332; y++) {
      for (let x = 100; x < 400; x++) {
        const o = (y * SIZE + x) * 4;
        if (aligned[o + 3] > 30 && aligned[o + 2] > 95 && aligned[o + 2] > aligned[o] * 1.65) {
          aligned[o] = Math.min(255, Math.round(aligned[o] * kR));
          aligned[o + 1] = Math.min(255, Math.round(aligned[o + 1] * kG));
          aligned[o + 2] = Math.min(255, Math.round(aligned[o + 2] * kB));
        }
      }
    }
  }

  // 2. Lock exact original torso/hoodie/backpack/drawstrings strictly BELOW the neck & white t-shirt collar
  // Neck skin ends by y=302 and white t-shirt collar ends by y=308; feather cleanly over y=312..326 (100% hoodie/straps)
  for (let y = 312; y < SIZE; y++) {
    const baseBlend = y >= 326 ? 1.0 : (y - 312) / 14;
    for (let x = 0; x < SIZE; x++) {
      const o = (y * SIZE + x) * 4;
      if (baseBlend >= 0.999) {
        aligned[o] = refTorso[o];
        aligned[o + 1] = refTorso[o + 1];
        aligned[o + 2] = refTorso[o + 2];
        aligned[o + 3] = refTorso[o + 3];
      } else {
        const inv = 1 - baseBlend;
        aligned[o] = Math.round(aligned[o] * inv + refTorso[o] * baseBlend);
        aligned[o + 1] = Math.round(aligned[o + 1] * inv + refTorso[o + 1] * baseBlend);
        aligned[o + 2] = Math.round(aligned[o + 2] * inv + refTorso[o + 2] * baseBlend);
        aligned[o + 3] = Math.round(aligned[o + 3] * inv + refTorso[o + 3] * baseBlend);
      }
    }
  }
}

function measureHeadTopY(data, w) {
  for (let y = 0; y < 200; y++) {
    for (let x = 100; x < 400; x++) {
      if (data[(y * w + x) * 4 + 3] > 128) return y;
    }
  }
  return 36;
}

async function processSource(entry, refRaw, refTorso, targetHoodieRGB) {
  const rawBuf = fs.readFileSync(entry.src);
  const { data } = await sharp(rawBuf)
    .resize(SIZE, SIZE, { fit: 'cover', kernel: 'lanczos3' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });

  if (entry.whiteBg) {
    removeWhiteBackground(data, SIZE, SIZE);
  }
  defringeWhiteEdges(data, SIZE, SIZE);
  removeSmallIslands(data, SIZE, SIZE);

  if (entry.targetHairRGB) {
    matchHairColorRGB(data, SIZE, entry.targetHairRGB);
  }

  const shift = entry.exactRef ? { dx: 0, dy: 0 } : findBestTorsoShift(data, refRaw);
  if (!entry.exactRef) {
    const topAfter = measureHeadTopY(data, SIZE) + shift.dy;
    if (topAfter < 30) shift.dy += (32 - topAfter);
  }
  const aligned = shiftAndLockBottom(data, shift.dx, shift.dy, refRaw);

  if (!entry.isCentreRef) {
    lockOriginalTorsoAndHoodie(aligned, refTorso);
  }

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

  const uploadDir = path.join(artDir, '.user_uploaded');
  const refCentrePath = path.join(uploadDir, 'media_1795869512142_2674bb2b.webp');
  const refLeftPath   = path.join(uploadDir, 'media_1795869517370_8f15bbda.png');
  const refRightPath  = path.join(uploadDir, 'media_1795869522218_39020e9f.png');

  const refRaw = await sharp(fs.readFileSync(refCentrePath))
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer();
  const refTorso = Buffer.from(refRaw);
  defringeWhiteEdges(refTorso, SIZE, SIZE);
  const targetHoodieRGB = [14, 91, 197];

  // Smooth hair RGB interpolation across user's 3 uploaded references:
  // left=(76,45,30), centre=(80,51,38), right=(64,38,25)
  const lerpRGB = (a, b, t) => [
    Math.round(a[0] + (b[0] - a[0]) * t),
    Math.round(a[1] + (b[1] - a[1]) * t),
    Math.round(a[2] + (b[2] - a[2]) * t)
  ];
  const leftHair = [76, 45, 30];
  const centreHair = [78, 48, 34];
  const rightHair = [66, 40, 27];

  // 11-frame symmetric sequence anchored directly to the user's 3 uploaded references
  // with identical fluffy wavy hair style & 100% locked original hoodie/torso color
  const sequence = [
    { src: refLeftPath,  whiteBg: false, exactRef: true,  isCentreRef: false, targetHairRGB: leftHair, label: 'L5 full-left (ref)' },
    { src: path.join(artDir, 'boy_75pct_left_turn_v3_1795869749512.jpg'),         whiteBg: true, exactRef: false, isCentreRef: false, targetHairRGB: lerpRGB(leftHair, centreHair, 0.2),  label: 'L4 80%-left' },
    { src: path.join(artDir, 'boy_half_left_50pct_v3_1795869717409.jpg'),         whiteBg: true, exactRef: false, isCentreRef: false, targetHairRGB: lerpRGB(leftHair, centreHair, 0.42), label: 'L3 60%-left' },
    { src: path.join(artDir, 'left_mid_v3_1795858603722.jpg'),                    whiteBg: true, exactRef: false, isCentreRef: false, targetHairRGB: lerpRGB(leftHair, centreHair, 0.65), label: 'L2 40%-left' },
    { src: path.join(artDir, 'boy_half_left_50pct_v2_1795869689515.jpg'),         whiteBg: true, exactRef: false, isCentreRef: false, targetHairRGB: lerpRGB(leftHair, centreHair, 0.85), label: 'L1 22%-left' },
    { src: refCentrePath, whiteBg: false, exactRef: true, isCentreRef: true,  targetHairRGB: centreHair, label: 'C0 centre (ref)' },
    { src: path.join(artDir, 'boy_head_turn_right_25pct_v2_1795869694962.jpg'),   whiteBg: true, exactRef: false, isCentreRef: false, targetHairRGB: lerpRGB(centreHair, rightHair, 0.2),  label: 'R1 20%-right' },
    { src: path.join(artDir, 'boy_head_turn_50_right_v3_1795869732248.jpg'),      whiteBg: true, exactRef: false, isCentreRef: false, targetHairRGB: lerpRGB(centreHair, rightHair, 0.42), label: 'R2 42%-right' },
    { src: path.join(artDir, 'boy_head_turn_right_25pct_1795869672272.jpg'),      whiteBg: true, exactRef: false, isCentreRef: false, targetHairRGB: lerpRGB(centreHair, rightHair, 0.65), label: 'R3 62%-right' },
    { src: path.join(artDir, 'boy_head_turn_50_right_v2_1795869698517.jpg'),      whiteBg: true, exactRef: false, isCentreRef: false, targetHairRGB: lerpRGB(centreHair, rightHair, 0.85), label: 'R4 82%-right' },
    { src: refRightPath, whiteBg: false, exactRef: true,  isCentreRef: false, targetHairRGB: rightHair, label: 'R5 full-right (ref)' }
  ];

  // Clear old h_*.webp
  for (const f of fs.readdirSync(horizDir)) {
    if (/^h_\d+\.webp$/i.test(f)) fs.unlinkSync(path.join(horizDir, f));
  }

  let prev = null;
  const diffs = [];
  for (let i = 0; i < sequence.length; i++) {
    const { webp, aligned, shift } = await processSource(sequence[i], refRaw, refTorso, targetHoodieRGB);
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
        note: '11-frame reference-matched horizontal strip with locked original hoodie/torso and matched chestnut hair.'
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
