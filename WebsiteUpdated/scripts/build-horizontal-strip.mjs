/**
 * Build Option B horizontal gaze strip (left ↔ centre ↔ right), no UP frames.
 * Output: public/assets/images/gaze/horizontal/h_00.webp … h_12.webp
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const gaze = path.join(root, 'public/assets/images/gaze');
const outDir = path.join(gaze, 'horizontal');
const assets = path.resolve(
  'C:/Users/Scalar Techhub/.cursor/projects/c-Users-Scalar-Techhub-Downloads-chalkbyte/assets'
);

const SIZE = 500;

async function loadRaw(p) {
  return sharp(p)
    .resize(SIZE, SIZE, { fit: 'cover' })
    .ensureAlpha()
    .raw()
    .toBuffer({ resolveWithObject: true });
}

async function lerpToWebp(rawA, rawB, t) {
  const out = Buffer.alloc(rawA.data.length);
  const u = t;
  const v = 1 - t;
  for (let i = 0; i < rawA.data.length; i += 4) {
    out[i] = Math.round(rawA.data[i] * v + rawB.data[i] * u);
    out[i + 1] = Math.round(rawA.data[i + 1] * v + rawB.data[i + 1] * u);
    out[i + 2] = Math.round(rawA.data[i + 2] * v + rawB.data[i + 2] * u);
    out[i + 3] = Math.round(rawA.data[i + 3] * v + rawB.data[i + 3] * u);
  }
  return sharp(out, { raw: { width: SIZE, height: SIZE, channels: 4 } })
    .webp({ quality: 92 })
    .toBuffer();
}

async function rawToWebp(raw) {
  return sharp(raw.data, { raw: { width: SIZE, height: SIZE, channels: 4 } })
    .webp({ quality: 92 })
    .toBuffer();
}

async function main() {
  fs.mkdirSync(outDir, { recursive: true });

  const left = await loadRaw(path.join(gaze, 'left.webp'));
  const centre = await loadRaw(path.join(gaze, 'centre.webp'));
  const right = await loadRaw(path.join(gaze, 'right.webp'));
  const L1 = await loadRaw(path.join(assets, 'h_left_1.jpg'));
  const L2 = await loadRaw(path.join(assets, 'h_left_2.jpg'));
  const L3 = await loadRaw(path.join(assets, 'h_left_3.jpg'));
  const R1 = await loadRaw(path.join(assets, 'h_right_1.jpg'));
  const R2 = await loadRaw(path.join(assets, 'h_right_2.jpg'));
  const R3 = await loadRaw(path.join(assets, 'h_right_3.jpg'));

  // 13-frame strip: 0 full left → 6 centre → 12 full right
  const frames = [
    await rawToWebp(left),
    await lerpToWebp(left, L3, 0.45),
    await rawToWebp(L3),
    await rawToWebp(L2),
    await rawToWebp(L1),
    await lerpToWebp(L1, centre, 0.5),
    await rawToWebp(centre),
    await lerpToWebp(centre, R1, 0.5),
    await rawToWebp(R1),
    await rawToWebp(R2),
    await rawToWebp(R3),
    await lerpToWebp(R3, right, 0.45),
    await rawToWebp(right)
  ];

  for (let i = 0; i < frames.length; i++) {
    const name = `h_${String(i).padStart(2, '0')}.webp`;
    fs.writeFileSync(path.join(outDir, name), frames[i]);
    console.log('wrote', name, frames[i].length);
  }

  fs.writeFileSync(
    path.join(outDir, 'manifest.json'),
    JSON.stringify(
      {
        count: frames.length,
        centerIndex: 6,
        pattern: 'h_XX.webp',
        note: 'Horizontal-only strip: index 0=left, 6=centre, 12=right. No UP poses.'
      },
      null,
      2
    )
  );
  console.log('Done. Frames:', frames.length);
}

main().catch((e) => {
  console.error(e);
  process.exit(1);
});
