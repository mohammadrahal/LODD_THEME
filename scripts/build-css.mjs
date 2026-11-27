import { spawnSync } from 'node:child_process';
import { existsSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const input = path.join(root, 'src', 'input.css');
const output = path.join(root, 'assets', 'css', 'tailwind.css');
const cli = path.join(root, 'node_modules', '@tailwindcss', 'cli', 'dist', 'index.mjs');
const watch = process.argv.includes('--watch');

if (!existsSync(input)) {
	console.error(`Missing input file: ${input}`);
	process.exit(1);
}

if (!existsSync(cli)) {
	console.error('Tailwind CLI not found. Run: npm install');
	process.exit(1);
}

const args = [cli, '--input', input, '--output', output, '--minify'];
if (watch) {
	args.push('--watch');
}

const result = spawnSync(process.execPath, args, {
	cwd: root,
	stdio: 'inherit',
	shell: false,
	env: process.env,
});

process.exit(result.status ?? 1);
