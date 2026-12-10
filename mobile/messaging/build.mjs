import { copyFile, mkdir, readFile, writeFile } from 'node:fs/promises';
import { dirname, resolve } from 'node:path';
import { fileURLToPath } from 'node:url';
import { build } from 'esbuild';

const project = dirname(fileURLToPath(import.meta.url));
const repo = resolve(project, '../..');
const webDir = resolve(project, 'www');
const sharedFiles = [
    'common/assets/components.css',
    'common/assets/theme.css',
    'common/assets/theme-style-mono.css',
    'common/assets/theme-style-turquoise.css',
    'common/assets/theme-style-ocean-blue.css',
    'common/notifications/notifications.css',
    'common/notifications/notifications.js',
    'omo/icons/icon-192.png',
];

await mkdir(webDir, { recursive: true });
await Promise.all(sharedFiles.map(async path => {
    const destination = resolve(webDir, path);
    await mkdir(dirname(destination), { recursive: true });
    await copyFile(resolve(repo, path), destination);
}));
const template = await readFile(resolve(repo, 'omo/messages/index.html'), 'utf8');
await writeFile(resolve(webDir, 'index.html'), template.replace('src="./web.js"', 'src="./native.js"'));
await copyFile(resolve(repo, 'omo/messages/app.css'), resolve(webDir, 'app.css'));
await build({
    entryPoints: [resolve(project, 'native.js')],
    outfile: resolve(webDir, 'native.js'),
    platform: 'browser',
    format: 'esm',
    target: ['chrome90', 'safari15'],
    bundle: true,
    legalComments: 'eof',
});
