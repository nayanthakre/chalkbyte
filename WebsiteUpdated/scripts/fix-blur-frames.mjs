/**
 * Replace blurry blend frames h_01, h_05, h_07, h_11 with sharp generated images + transparent bg.
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const outDir = path.resolve(__dirname, '../public/assets/images/gaze/horizontal');
const assets = path.resolve(
  'C:/Users/Scalar Techhub/.cursor/projects/c-Users-Scalar-Techhub-Downloads-chalkbyte/assets'
);

const SIZE = 500;
const DARK = 28;

const map = {
  'h_01.webp': 'fix_h_01.jpg',
  'h_05.webp': 'fix_h_05.jpg',
  'h_07.webp': 'fix_h_07.jpg',
  'h_11.webp': 'fix_h_11.jpg'
};

function removeEdgeBlack(data, width, height) {
  const n = width * height;
  const visited = new Uint8Array(n);
  const queue = new Int32Array(n);
  let qh = 0;
  let qt = 0;

  const isDark = (i) => {
    const o = i * 4;
    return data[o] <= DARK && data[o + 1] <= DARK && data[o + 2] <= DARK && data[o + 3] > 0;
  };

  const push = (i) => {
    if (i < 0 || i >= n || visited[i]) return;
    if (!isDark(i)) return;
    visited[i] = 1;
    queue[qt++] = i;
  };

  for (let x = 0; x < width; x++) {
    push(x);
    push((height - 1) * width + x);
  }
  for (let y = 0; y < height; y++) {
    push(y * width);
    push(y * width + (width - 1));
  }

  while (qh < qt) {
    const i = queue[qh++];
    const x = i % width;
    const y = (i / width) | 0;
    if (x > 0) push(i - 1);
    if (x + 1 < width) push(i + 1);
    if (y > 0) push(i - width);
    if (y + 1 < height) push(i + width);
  }

  for (let i = 0; i < n; i++) {
    if (!visited[i]) continue;
    data[i * 4 + 3] = 0;
  }

  for (let y = 1; y < height - 1; y++) {
    for (let x = 1; x < width - 1; x++) {
      const i = y * width + x;
      const o = i * 4;
      if (data[o + 3] === 0) continue;
      const mx = Math.max(data[o], data[o + 1], data[o + 2]);
      if (mx > 55) continue;
      let nearClear = false;
      for (const d of [-1, 1, -width, width]) {
        if (data[(i + d) * 4 + 3] === 0) {
          nearClear = true;
          break;
        }
      }
      if (!nearClear) continue;
      const t = mx / 55;
      data[o + 3] = Math.round(data[o + 3] * t * t);
    }
  }
}

async function processOne(outName, srcName) {
  const src = path.join(assets, srcName);
  const { data, info } = await sharp(src)
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });

  removeEdgeBlack(data, info.width, info.height);

  const webp = await sharp(data, {
    raw: { width: info.width, height: info.height, channels: 4 }
  })
    .webp({ quality: 95, alphaQuality: 100 })
    .toBuffer();

  const dest = path.join(outDir, outName);
  const tmp = path.join(outDir, outName.replace('.webp', '.new.webp'));
  fs.writeFileSync(tmp, webp);
  try {
    fs.copyFileSync(tmp, dest);
    fs.unlinkSync(tmp);
  } catch {
    // keep .new.webp if locked; caller can rename
    console.warn('direct replace locked, kept', path.basename(tmp));
    return;
  }
  console.log('fixed', outName, webp.length);
}

async function main() {
  for (const [outName, srcName] of Object.entries(map)) {
    await processOne(outName, srcName);
  }
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
