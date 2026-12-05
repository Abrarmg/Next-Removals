/**
 * Copies the self-hosted WOFF2 fonts (latin subset) from the @fontsource
 * packages into assets/fonts. The @font-face rules are in
 * assets/css/src/tailwind.css. Same weights the old Google Fonts URLs loaded
 * (style.css @import + functions.php enqueue).
 */
import { copyFileSync, mkdirSync, statSync } from 'node:fs';
import { join, dirname } from 'node:path';
import { fileURLToPath } from 'node:url';

const root = join(dirname(fileURLToPath(import.meta.url)), '..');
const nm = join(root, 'node_modules');
const out = join(root, 'assets', 'fonts');
mkdirSync(out, { recursive: true });

const map = {
  'poppins-300.woff2': '@fontsource/poppins/files/poppins-latin-300-normal.woff2',
  'poppins-400.woff2': '@fontsource/poppins/files/poppins-latin-400-normal.woff2',
  'poppins-400-italic.woff2': '@fontsource/poppins/files/poppins-latin-400-italic.woff2',
  'poppins-500.woff2': '@fontsource/poppins/files/poppins-latin-500-normal.woff2',
  'poppins-600.woff2': '@fontsource/poppins/files/poppins-latin-600-normal.woff2',
  'poppins-700.woff2': '@fontsource/poppins/files/poppins-latin-700-normal.woff2',
  'poppins-800.woff2': '@fontsource/poppins/files/poppins-latin-800-normal.woff2',
  'poppins-900.woff2': '@fontsource/poppins/files/poppins-latin-900-normal.woff2',
  'montserrat-variable.woff2': '@fontsource-variable/montserrat/files/montserrat-latin-wght-normal.woff2',
  'jetbrains-mono-variable.woff2': '@fontsource-variable/jetbrains-mono/files/jetbrains-mono-latin-wght-normal.woff2',
  // The theme's mono labels are all bold: a static 700 file is about half the size of the variable one.
  'jetbrains-mono-700.woff2': '@fontsource/jetbrains-mono/files/jetbrains-mono-latin-700-normal.woff2',
};
for (const [dest, src] of Object.entries(map)) {
  copyFileSync(join(nm, src), join(out, dest));
  console.log(`assets/fonts/${dest}  ${(statSync(join(out, dest)).size / 1024).toFixed(1)} KB`);
}
