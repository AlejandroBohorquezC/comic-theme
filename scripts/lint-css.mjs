/**
 * Comic Theme — CSS lint script.
 *
 * Cross-platform replacement for a shell `> /dev/null` redirect.
 * Compiles the Sass entry point with the same load paths as the build
 * and fails (non-zero exit) on any compile error, so CI/locals on any
 * OS can run `npm run lint`. Sass deprecation warnings are still shown.
 */
import { compile } from 'sass';
import { resolve } from 'node:path';

const entry = resolve('assets/src/scss/main.scss');
const loadPaths = [resolve('assets/src/scss'), resolve('node_modules')];

try {
  compile(entry, {
    loadPaths,
    style: 'compressed',
    sourceMap: false,
  });
  console.log('CSS lint: OK');
} catch (error) {
  console.error('CSS lint: FAILED');
  console.error(error.message);
  process.exit(1);
}
