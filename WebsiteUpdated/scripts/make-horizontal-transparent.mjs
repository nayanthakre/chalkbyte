/**
 * Make black backdrop transparent on horizontal strip frames.
 * Edge-connected dark pixels only — keeps black backpack straps.
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const dir = path.resolve(__dirname, '../public/assets/images/gaze/horizontal');
const outDir = path.resolve(__dirname, '../public/assets/images/gaze/horizontal_out');

const DARK = 28; // RGB below this counts as background candidate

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

  // Seed from image border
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

  // Soft fringe: near-dark pixels next to removed bg also fade
  for (let i = 0; i < n; i++) {
    if (!visited[i]) continue;
    const o = i * 4;
    data[o + 3] = 0;
  }

  // Feather edge: reduce alpha on near-black fringe around subject
  for (let y = 1; y < height - 1; y++) {
    for (let x = 1; x < width - 1; x++) {
      const i = y * width + x;
      const o = i * 4;
      if (data[o + 3] === 0) continue;
      const r = data[o];
      const g = data[o + 1];
      const b = data[o + 2];
      const mx = Math.max(r, g, b);
      if (mx > 55) continue;

      let nearClear = false;
      for (const d of [-1, 1, -width, width]) {
        if (data[(i + d) * 4 + 3] === 0) {
          nearClear = true;
          break;
        }
      }
      if (!nearClear) continue;

      // Soften dark fringe into transparency
      const t = mx / 55;
      data[o + 3] = Math.round(data[o + 3] * t * t);
    }
  }
}

async function processFile(file) {
  const input = path.join(dir, file);
  const { data, info } = await sharp(input)
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });

  removeEdgeBlack(data, info.width, info.height);

  const webp = await sharp(data, {
    raw: { width: info.width, height: info.height, channels: 4 }
  })
    .webp({ quality: 92, alphaQuality: 100 })
    .toBuffer();

  fs.mkdirSync(outDir, { recursive: true });
  fs.writeFileSync(path.join(outDir, file), webp);
  console.log('transparent:', file, webp.length);
}

async function main() {
  const files = fs
    .readdirSync(dir)
    .filter((f) => /^h_\d+\.webp$/i.test(f))
    .sort();
  for (const f of files) {
    await processFile(f);
  }

  // Copy manifest if present
  const manifest = path.join(dir, 'manifest.json');
  if (fs.existsSync(manifest)) {
    fs.copyFileSync(manifest, path.join(outDir, 'manifest.json'));
  }

  // Swap folders: horizontal → horizontal_bak, horizontal_out → horizontal
  const bak = dir + '_bak';
  if (fs.existsSync(bak)) fs.rmSync(bak, { recursive: true, force: true });
  try {
    fs.renameSync(dir, bak);
    fs.renameSync(outDir, dir);
    fs.rmSync(bak, { recursive: true, force: true });
    console.log('Swapped into', dir);
  } catch (e) {
    console.warn('Folder locked — files ready in horizontal_out. Copy manually if needed.', e.message);
  }
  console.log('Done', files.length, 'files');
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
