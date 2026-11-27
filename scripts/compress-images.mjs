/**
 * Losslessly optimize theme SVGs; recompress PNG/JPEG/WebP under assets/ and screenshot.png.
 * Does not touch WordPress uploads (CMS media).
 */
import { readdirSync, readFileSync, statSync, writeFileSync } from 'node:fs';
import { dirname, extname, join, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { Jimp, JimpMime } from 'jimp';
import { optimize } from 'svgo';

const __dirname = dirname(fileURLToPath(import.meta.url));
const themeRoot = resolve(__dirname, '..');

const rasterExt = new Set(['.png', '.jpg', '.jpeg', '.webp']);
const svgExt = new Set(['.svg']);

function walkFiles(dir, out = []) {
	for (const name of readdirSync(dir)) {
		const full = join(dir, name);
		const stat = statSync(full);
		if (stat.isDirectory()) {
			walkFiles(full, out);
		} else {
			out.push(full);
		}
	}
	return out;
}

function formatBytes(n) {
	if (n < 1024) {
		return `${n} B`;
	}
	return `${(n / 1024).toFixed(1)} KiB`;
}

const roots = [join(themeRoot, 'assets'), join(themeRoot, 'screenshot.png')].filter((p) => {
	try {
		return statSync(p).isDirectory() || statSync(p).isFile();
	} catch {
		return false;
	}
});

const files = [];
for (const root of roots) {
	if (statSync(root).isFile()) {
		files.push(root);
	} else {
		walkFiles(root, files);
	}
}

let savedTotal = 0;

for (const file of files) {
	const ext = extname(file).toLowerCase();
	const before = statSync(file).size;

	if (svgExt.has(ext)) {
		const input = readFileSync(file, 'utf8');
		const result = optimize(input, {
			path: file,
			multipass: true,
			plugins: ['preset-default'],
		});
		if (result.data !== input) {
			writeFileSync(file, result.data);
		}
	} else if (rasterExt.has(ext)) {
		const image = await Jimp.read(file);
		let mime = JimpMime.png;
		let quality = 90;

		if (ext === '.jpg' || ext === '.jpeg') {
			mime = JimpMime.jpeg;
			quality = 82;
		} else if (ext === '.webp') {
			mime = JimpMime.webp;
			quality = 82;
		}

		const buf = await image.getBuffer(mime, { quality });
		if (buf.length < before) {
			writeFileSync(file, buf);
		}
	} else {
		continue;
	}

	const after = statSync(file).size;
	const saved = before - after;
	if (saved > 0) {
		savedTotal += saved;
		console.log(`${file.replace(themeRoot + '/', '')}: ${formatBytes(before)} → ${formatBytes(after)} (−${formatBytes(saved)})`);
	}
}

console.log(savedTotal > 0 ? `Total saved: ${formatBytes(savedTotal)}` : 'No further savings (already optimal).');