/**
 * Score dense H/V strip frames for ghosting, white fringe, silhouette jumps.
 */
import sharp from 'sharp';
import fs from 'fs';
import path from 'path';
import { fileURLToPath } from 'url';

const __dirname = path.dirname(fileURLToPath(import.meta.url));
const root = path.resolve(__dirname, '..');
const auditDir = path.join(root, 'storage/app/gaze-review/strip-audit');
fs.mkdirSync(auditDir, { recursive: true });

async function score(buf) {
  const { data, info } = await sharp(buf).ensureAlpha().raw().toBuffer({ resolveWithObject: true });
  const w = info.width;
  const h = info.height;
  let soft = 0;
  let opaque = 0;
  let edgeWhite = 0;
  let minX = w;
  let maxX = 0;
  let minY = h;
  let maxY = 0;
  for (let y = 0; y < h; y++) {
    for (let x = 0; x < w; x++) {
      const i = (y * w + x) * 4;
      const a = data[i + 3];
      if (a > 20 && a < 200) soft++;
      if (a >= 200) opaque++;
      if (a > 20 && data[i] > 210 && data[i + 1] > 210 && data[i + 2] > 210) edgeWhite++;
      if (a > 30) {
        if (x < minX) minX = x;
        if (x > maxX) maxX = x;
        if (y < minY) minY = y;
        if (y > maxY) maxY = y;
      }
    }
  }
  return {
    soft,
    opaque,
    edgeWhite,
    bw: maxX - minX + 1,
    bh: maxY - minY + 1,
    cx: (minX + maxX) / 2,
    cy: (minY + maxY) / 2
  };
}

const dirs = [
  [path.join(root, 'public/assets/images/gaze/horizontal'), 'h', 51],
  [path.join(root, 'public/assets/images/gaze/vertical'), 'v', 51]
];

const report = [];
for (const [dir, prefix, count] of dirs) {
  let prev = null;
  for (let i = 0; i < count; i++) {
    const name = `${prefix}_${String(i).padStart(2, '0')}.webp`;
    const p = path.join(dir, name);
    const buf = fs.readFileSync(p);
    const s = await score(buf);
    const jump = prev
      ? {
          dw: s.bw - prev.bw,
          dh: s.bh - prev.bh,
          dcx: s.cx - prev.cx,
          dcy: s.cy - prev.cy,
          dsoft: s.soft - prev.soft
        }
      : null;
    report.push({ id: `${prefix}_${String(i).padStart(2, '0')}`, ...s, jump });
    prev = s;
    if (i % 5 === 0 || i === count - 1) {
      await sharp(buf).png().toFile(path.join(auditDir, `${prefix}_${String(i).padStart(2, '0')}.png`));
    }
  }
}

const flags = report.filter((r) => {
  if (!r.jump) return r.edgeWhite > 800 || r.soft > 25000;
  return (
    Math.abs(r.jump.dw) > 18 ||
    Math.abs(r.jump.dh) > 18 ||
    Math.abs(r.jump.dcx) > 12 ||
    Math.abs(r.jump.dcy) > 12 ||
    r.edgeWhite > 800 ||
    r.soft > 28000 ||
    Math.abs(r.jump.dsoft) > 6000
  );
});

fs.writeFileSync(
  path.join(root, 'storage/app/gaze-review/strip-audit-report.json'),
  JSON.stringify({ flags, all: report }, null, 2)
);

console.log('flagged', flags.length);
for (const f of flags) {
  console.log(f.id, 'soft', f.soft, 'white', f.edgeWhite, 'jump', JSON.stringify(f.jump));
}
