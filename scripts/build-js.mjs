/**
 * Comic Theme — JS build script.
 *
 * Bundles the modular theme JS (entry: assets/src/js/main.js) into a
 * single production bundle at assets/dist/js/theme.min.js using esbuild.
 */
import { build } from 'esbuild';
import { mkdirSync } from 'node:fs';
import { dirname } from 'node:path';

const outfile = 'assets/dist/js/theme.min.js';

mkdirSync(dirname(outfile), { recursive: true });

await build({
  entryPoints: ['assets/src/js/main.js'],
  bundle: true,
  minify: true,
  sourcemap: false,
  target: ['es2019'],
  outfile,
  logLevel: 'info',
});

console.log(`Built ${outfile}`);