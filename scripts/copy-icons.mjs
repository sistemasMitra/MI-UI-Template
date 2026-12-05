// Copies the Tabler Icons webfont into dist/icons/: the CSS plus only the font files it references.
import { cpSync, mkdirSync, readFileSync, rmSync } from "node:fs";
import { dirname, join } from "node:path";
import { createRequire } from "node:module";

const require = createRequire(import.meta.url);
const src = join(dirname(require.resolve("@tabler/icons-webfont/package.json")), "dist");
const out = "dist/icons";
// Light weight (300 ≈ 1.5px stroke) to match the kit's inline SVG icons. Output keeps the stable name.
const css = "tabler-icons-300.min.css";
const outCss = "tabler-icons.min.css";

rmSync(out, { recursive: true, force: true });
mkdirSync(join(out, "fonts"), { recursive: true });
cpSync(join(src, css), join(out, outCss));

const fonts = new Set(
  [...readFileSync(join(src, css), "utf8").matchAll(/url\("\.\/(fonts\/[^"?#]+)/g)].map((m) => m[1])
);
for (const file of fonts) cpSync(join(src, file), join(out, file));

console.log(`icons: ${css} → ${outCss} + ${fonts.size} font files → ${out}/`);
