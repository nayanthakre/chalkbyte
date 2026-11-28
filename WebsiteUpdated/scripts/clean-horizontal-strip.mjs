/**
 * Clean & align horizontal gaze strip frames:
 * - Remove detached stray pixel islands (hair/edge specks)
 * - Zero RGB on transparent pixels to avoid fringe bleed
 * - Align each frame's torso (dx, dy) to the center pose so the body doesn't jitter
 * - Lock bottom edge at y=477 to match the 360-degree frames
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const gazeDir = path.resolve(__dirname, '../public/assets/images/gaze');
const horizDir = path.join(gazeDir, 'horizontal');

const SIZE = 500;
const MIN_COMPONENT_PIXELS = 250;
const MAX_TORSO_Y = 477;

function removeSmallIslands(data, width, height) {
  const n = width * height;
  const visited = new Uint8Array(n);
  const queue = new Int32Array(n);

  for (let i = 0; i < n; i++) {
    if (visited[i] || data[i * 4 + 3] < 24) continue;
    let qh = 0;
    let qt = 0;
    visited[i] = 1;
    queue[qt++] = i;

    while (qh < qt) {
      const u = queue[qh++];
      const x = u % width;
      const y = (u / width) | 0;
      if (x > 0) {
        const nb = u - 1;
        if (!visited[nb] && data[nb * 4 + 3] >= 24) {
          visited[nb] = 1;
          queue[qt++] = nb;
        }
      }
      if (x + 1 < width) {
        const nb = u + 1;
        if (!visited[nb] && data[nb * 4 + 3] >= 24) {
          visited[nb] = 1;
          queue[qt++] = nb;
        }
      }
      if (y > 0) {
        const nb = u - width;
        if (!visited[nb] && data[nb * 4 + 3] >= 24) {
          visited[nb] = 1;
          queue[qt++] = nb;
        }
      }
      if (y + 1 < height) {
        const nb = u + width;
        if (!visited[nb] && data[nb * 4 + 3] >= 24) {
          visited[nb] = 1;
          queue[qt++] = nb;
        }
      }
    }

    if (qt < MIN_COMPONENT_PIXELS) {
      for (let k = 0; k < qt; k++) {
        const idx = queue[k] * 4;
        data[idx] = 0;
        data[idx + 1] = 0;
        data[idx + 2] = 0;
        data[idx + 3] = 0;
      }
    }
  }

  for (let i = 0; i < n; i++) {
    const o = i * 4;
    if (data[o + 3] === 0) {
      data[o] = 0;
      data[o + 1] = 0;
      data[o + 2] = 0;
    }
  }
}

function findBestTorsoShift(data, ref) {
  let best = { mad: Infinity, dx: 0, dy: 0 };
  for (let dy = -12; dy <= 12; dy++) {
    for (let dx = -12; dx <= 12; dx++) {
      let err = 0;
      let n = 0;
      for (let y = 340; y < 470; y += 2) {
        const sy = y - dy;
        if (sy < 0 || sy >= SIZE) continue;
        for (let x = 150; x < 350; x += 2) {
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
      if (mad < best.mad) {
        best = { mad, dx, dy };
      }
    }
  }
  return best;
}

function shiftAndClipBottom(data, dx, dy, refData) {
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

      // Match bottom cuff edge at MAX_TORSO_Y so height never bobs up/down
      if (y >= MAX_TORSO_Y - 2) {
        out[dst + 3] = Math.min(out[dst + 3], refData[dst + 3]);
        if (out[dst + 3] === 0) {
          out[dst] = 0;
          out[dst + 1] = 0;
          out[dst + 2] = 0;
        }
      }
    }
  }
  return out;
}

async function main() {
  const files = fs
    .readdirSync(horizDir)
    .filter((f) => /^h_\d+\.webp$/i.test(f))
    .sort();

  const refRaw = await sharp(fs.readFileSync(path.join(gazeDir, 'centre.webp')))
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer();

  for (const file of files) {
    const p = path.join(horizDir, file);
    const { data } = await sharp(fs.readFileSync(p))
      .resize(SIZE, SIZE, { fit: 'cover' })
      .ensureAlpha()
      .raw()
      .toBuffer({ resolveWithObject: true });

    removeSmallIslands(data, SIZE, SIZE);
    const shift = findBestTorsoShift(data, refRaw);
    const aligned = shiftAndClipBottom(data, shift.dx, shift.dy, refRaw);

    const webp = await sharp(aligned, {
      raw: { width: SIZE, height: SIZE, channels: 4 }
    })
      .webp({ quality: 94, alphaQuality: 100 })
      .toBuffer();

    fs.writeFileSync(p, webp);
    console.log(file, 'shift:', shift.dx, shift.dy, 'bytes:', webp.length);
  }

  const centerIdx = Math.floor(files.length / 2);
  fs.writeFileSync(
    path.join(horizDir, 'manifest.json'),
    JSON.stringify(
      {
        count: files.length,
        centerIndex: centerIdx,
        pattern: 'h_XX.webp',
        note: 'Cleaned & torso-aligned horizontal strip (left <-> centre <-> right).'
      },
      null,
      2
    )
  );
  console.log('Done cleaning', files.length, 'horizontal frames.');
}

main().catch((err) => {
  console.error(err);
  process.exit(1);
});
