/**
 * Compile languages/*.po → .mo (no dependencies).
 *
 * Usage: npm run build:mo
 */
import { readFileSync, writeFileSync, readdirSync } from 'node:fs';
import { fileURLToPath } from 'node:url';
import path from 'node:path';

const root = path.resolve(path.dirname(fileURLToPath(import.meta.url)), '..');
const dir = path.join(root, 'languages');

/** Parse a .po file into [msgid, msgstr] pairs (header included). */
function parsePo(source) {
	const entries = [];
	let current = null;
	let field = null;
	const unquote = (s) => JSON.parse(s);

	const flush = () => {
		if (current && current.msgstr !== '') {
			entries.push([current.msgid, current.msgstr]);
		}
		current = null;
	};

	for (const raw of source.split(/\r?\n/)) {
		const line = raw.trim();
		if (line.startsWith('msgid ')) {
			flush();
			current = { msgid: unquote(line.slice(6)), msgstr: '' };
			field = 'msgid';
		} else if (line.startsWith('msgstr ')) {
			current.msgstr = unquote(line.slice(7));
			field = 'msgstr';
		} else if (line.startsWith('"') && current && field) {
			current[field] += unquote(line);
		} else if (line === '') {
			field = null;
		}
	}
	flush();
	return entries;
}

/** Serialise pairs into a GNU .mo buffer (little-endian, sorted, no hash table). */
function toMo(entries) {
	entries.sort((a, b) => Buffer.compare(Buffer.from(a[0], 'utf8'), Buffer.from(b[0], 'utf8')));
	const ids = entries.map(([id]) => Buffer.from(id, 'utf8'));
	const strs = entries.map(([, str]) => Buffer.from(str, 'utf8'));
	const n = entries.length;
	const headerSize = 28;
	const idTable = headerSize;
	const strTable = idTable + n * 8;
	let offset = strTable + n * 8;

	const tables = Buffer.alloc(n * 16);
	const blobs = [];
	ids.forEach((b, i) => {
		tables.writeUInt32LE(b.length, i * 8);
		tables.writeUInt32LE(offset, i * 8 + 4);
		blobs.push(b, Buffer.from([0]));
		offset += b.length + 1;
	});
	strs.forEach((b, i) => {
		tables.writeUInt32LE(b.length, n * 8 + i * 8);
		tables.writeUInt32LE(offset, n * 8 + i * 8 + 4);
		blobs.push(b, Buffer.from([0]));
		offset += b.length + 1;
	});

	const header = Buffer.alloc(headerSize);
	header.writeUInt32LE(0x950412de, 0);
	header.writeUInt32LE(0, 4);
	header.writeUInt32LE(n, 8);
	header.writeUInt32LE(idTable, 12);
	header.writeUInt32LE(strTable, 16);
	header.writeUInt32LE(0, 20);
	header.writeUInt32LE(offset, 24);

	return Buffer.concat([header, tables, ...blobs]);
}

for (const file of readdirSync(dir).filter((f) => f.endsWith('.po'))) {
	const entries = parsePo(readFileSync(path.join(dir, file), 'utf8'));
	const out = path.join(dir, file.replace(/\.po$/, '.mo'));
	writeFileSync(out, toMo(entries));
	console.log(`${file} → ${path.basename(out)} (${entries.length - 1} strings)`);
}
